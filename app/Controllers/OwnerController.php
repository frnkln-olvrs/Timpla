<?php

namespace Timpla\Services;

use Timpla\DB;

final class OwnerController
{
    public static function dashboard(): void
    {
        Auth::requireOwner();
        \view('dashboard', ['title' => 'Your kitchen • Timpla', 'private' => true, 'result' => Recipes::catalog($_GET, true), 'counts' => DB::one("SELECT SUM(status='published') published,SUM(status='draft') drafts,SUM(featured=1) featured FROM recipes")]);
    }
    public static function login(): void
    {
        if (Auth::owner()) \redirect('owner');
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
    }
    public function settings(): void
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
    public function taxonomy(): void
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
}
