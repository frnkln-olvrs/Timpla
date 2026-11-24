<?php

declare(strict_types=1);

namespace Timpla\Controllers;

use Timpla\DB;
use Timpla\Services\{Auth, Recipes, Images};

final class OwnerController
{
    public static function login(): void
    {
        if (Auth::authenticated()) \redirect('owner');
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            \require_csrf();
            try {
                if (Auth::attempt(mb_substr((string)($_POST['email'] ?? ''), 0, 190), substr((string)($_POST['password'] ?? ''), 0, 1024))) \redirect('owner');
                $error = 'The email or password is incorrect.';
            } catch (\InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }
        header('Cache-Control: no-store');
        \view('login', ['title' => 'Sign in • Timpla', 'error' => $error, 'private' => true]);
    }
    public static function dashboard(): void
    {
        Auth::requireAuthenticated();
        $contributorId = Auth::contributorId();
        $scope = $contributorId === null ? '' : ' WHERE created_by=' . $contributorId;
        $counts = DB::one("SELECT SUM(status='published') published,SUM(status='draft') drafts,SUM(featured=1) featured FROM recipes" . $scope);
        \view('dashboard', ['title' => 'Your kitchen • Timpla', 'private' => true, 'result' => Recipes::catalog($_GET, true, $contributorId), 'counts' => $counts]);
    }
    public static function edit(?int $id): void
    {
        Auth::requireAuthenticated();
        $contributorId = Auth::contributorId();
        $existing = $id ? Recipes::find($id, true) : null;
        if ($id && (!$existing || ($contributorId !== null && (int)($existing['created_by'] ?? 0) !== $contributorId))) \abort(404);
        if ($contributorId !== null && $existing && $existing['status'] === 'published') \abort(403, 'Published recipes can only be edited by the owner.');
        $r = $existing ?? Recipes::blank();
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            \require_csrf();
            try {
                $r = Recipes::input($_POST, $existing);
                $new = Images::upload($_FILES['cover'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
                if ($new) $r['cover_image_id'] = $new;
                foreach ($r['steps'] as &$step) {
                    $key = $step['upload_key'];
                    $uploaded = Images::upload($_FILES['step_' . $key] ?? ['error' => UPLOAD_ERR_NO_FILE]);
                    if ($uploaded) $step['image_id'] = $uploaded;
                }
                unset($step);
                $action = $_POST['intent'] ?? 'draft';
                if ($contributorId !== null) {
                    // Contributors can prepare drafts only; publication remains an owner decision.
                    $action = 'draft';
                    $r['featured'] = 0;
                    $r['is_sample'] = 0;
                }
                $r['status'] = $action === 'publish' ? 'published' : ($action === 'preview' ? ($existing['status'] ?? 'draft') : 'draft');
                if ($r['status'] === 'published') $errors = Recipes::publicationErrors($r);
                if (!$errors) {
                    $saved = Recipes::save($r, $id, (int)($_POST['version'] ?? 0), $contributorId);
                    \flash($action === 'preview' ? 'Saved for preview.' : 'Recipe saved.');
                    if ($action === 'preview') \redirect('recipes/' . $r['slug']);
                    \redirect('owner/recipes/' . $saved . '/edit');
                }
            } catch (\InvalidArgumentException | \JsonException $e) {
                $errors[] = $e->getMessage();
            }
            // Preserve raw user input, including fractional quantities, when validation fails.
            $raw = json_decode($_POST['recipe_data'] ?? '{}', true);
            foreach (['title', 'slug', 'description', 'story', 'category_id', 'difficulty', 'prep_minutes', 'cook_minutes', 'rest_minutes', 'servings', 'serving_label', 'cover_alt', 'focal_x', 'focal_y', 'tips', 'substitutions', 'storage_notes', 'source_name', 'source_url'] as $key) if (isset($_POST[$key])) $r[$key] = $_POST[$key];
            $r['tags'] = array_map('intval', is_array($_POST['tags'] ?? null) ? $_POST['tags'] : []);
            $r['featured'] = isset($_POST['featured']);
            $r['is_sample'] = isset($_POST['is_sample']);
            if (is_array($raw['groups'] ?? null)) $r['groups'] = $raw['groups'];
            if (is_array($raw['steps'] ?? null)) $r['steps'] = $raw['steps'];
            $r['version'] = (int)($_POST['version'] ?? 0);
            $errors[] = 'Your text is preserved. Re-select uploaded files after correcting the form.';
        }
        \view('editor', ['title' => ($id ? 'Edit recipe' : 'New recipe') . ' • Timpla', 'private' => true, 'recipe' => $r, 'errors' => $errors, 'categories' => DB::all('SELECT * FROM categories ORDER BY name'), 'tags' => DB::all('SELECT * FROM tags ORDER BY name')]);
    }
    public static function action(int $id, string $action): never
    {
        Auth::requireAuthenticated();
        \require_csrf();
        $contributorId = Auth::contributorId();
        $r = Recipes::find($id, true);
        if (!$r || ($contributorId !== null && (int)($r['created_by'] ?? 0) !== $contributorId)) \abort(404);
        if ($contributorId !== null && $r['status'] === 'published') \abort(403, 'Published recipes can only be managed by the owner.');
        if ($contributorId !== null && in_array($action, ['publish', 'unpublish'], true)) \abort(403, 'Only the owner can publish recipes.');
        try {
            if ($action === 'delete') {
                DB::query('DELETE FROM recipes WHERE id=? AND version=?', [$id, (int)($_POST['version'] ?? 0)]);
                \flash('Delete requested. A recipe changed in another tab is kept.');
            } elseif ($action === 'duplicate') {
                \redirect('owner/recipes/' . Recipes::duplicate($id, $contributorId) . '/edit');
            } elseif (in_array($action, ['publish', 'unpublish'], true)) {
                $r['status'] = $action === 'publish' ? 'published' : 'draft';
                $errors = $r['status'] === 'published' ? Recipes::publicationErrors($r) : [];
                if ($errors) throw new \InvalidArgumentException(implode(' ', $errors));
                Recipes::save($r, $id, (int)($_POST['version'] ?? 0));
                \flash('Publication status updated.');
            } else \abort();
        } catch (\InvalidArgumentException $e) {
            \flash($e->getMessage());
        }
        \redirect('owner');
    }
    public static function settings(): void
    {
        Auth::requireOwner();
        $error = '';
        $values = DB::settings();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            \require_csrf();
            foreach (['introduction', 'about', 'about_short'] as $k) $values[$k] = mb_substr(trim((string)($_POST[$k] ?? '')), 0, 20000);
            try {
                $image = Images::upload($_FILES['hero'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
                if ($image) $values['hero_image_id'] = (string)$image;
                if (isset($_POST['remove_hero'])) $values['hero_image_id'] = '';
                DB::connection()->beginTransaction();
                foreach ($values as $k => $v) DB::query('INSERT INTO site_settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=?', [$k, $v, $v]);
                DB::connection()->commit();
                \flash('Cookbook content updated.');
                \redirect('owner/settings');
            } catch (\InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }
        \view('settings', ['title' => 'Cookbook content • Timpla', 'private' => true, 'values' => $values, 'error' => $error]);
    }
    public static function taxonomy(): void
    {
        Auth::requireOwner();
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            \require_csrf();
            $table = ($_POST['kind'] ?? '') === 'tag' ? 'tags' : 'categories';
            try {
                if (($_POST['action'] ?? '') === 'delete') DB::query('DELETE FROM ' . $table . ' WHERE id=?', [(int)($_POST['id'] ?? 0)]);
                else {
                    $name = trim((string)($_POST['name'] ?? ''));
                    if ($name === '' || mb_strlen($name) > 100) throw new \InvalidArgumentException('Enter a name of 1–100 characters.');
                    if (!empty($_POST['id'])) DB::query('UPDATE ' . $table . ' SET name=?,slug=? WHERE id=?', [$name, \slugify($name), (int)$_POST['id']]);
                    else DB::query('INSERT INTO ' . $table . '(name,slug) VALUES(?,?)', [$name, \slugify($name)]);
                }
                \flash('Categories and tags updated.');
                \redirect('owner/categories');
            } catch (\PDOException $e) {
                if ($e->getCode() !== '23000') throw $e;
                $error = 'That name or slug is already used.';
            } catch (\InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }
        \view('taxonomy', ['title' => 'Categories & tags • Timpla', 'private' => true, 'error' => $error, 'categories' => DB::all('SELECT * FROM categories ORDER BY name'), 'tags' => DB::all('SELECT * FROM tags ORDER BY name')]);
    }

    public static function users(): void
    {
        Auth::requireOwner();
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            \require_csrf();
            $name = trim((string)($_POST['name'] ?? ''));
            $email = strtolower(trim((string)($_POST['email'] ?? '')));
            $password = (string)($_POST['password'] ?? '');
            if ($name === '' || mb_strlen($name) > 120) $error = 'Enter a name of 1–120 characters.';
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) $error = 'Enter a valid email address.';
            elseif (strlen($password) < 12 || strlen($password) > 72) $error = 'The temporary password must be 12–72 bytes.';
            elseif (DB::one('SELECT id FROM owners WHERE email=?', [$email]) || DB::one('SELECT id FROM contributors WHERE email=?', [$email])) $error = 'That email address is already in use.';
            else {
                DB::query('INSERT INTO contributors(display_name,email,password_hash) VALUES(?,?,?)', [$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
                \flash('Contributor account created. Share the login email and temporary password securely.');
                \redirect('owner/users');
            }
        }
        \view('users', [
            'title' => 'User management • Timpla',
            'private' => true,
            'error' => $error,
            'contributors' => DB::all('SELECT id,display_name,email,is_active,created_at FROM contributors ORDER BY created_at DESC,id DESC')
        ]);
    }
}
