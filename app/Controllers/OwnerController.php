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
                if (isset($_POST['remove_heo'])) $values['hero_image_id'] = '';
                DB::connection()->beginTransaction();
                foreach ($values as $k => $v) DB::query('INSERT INTO site_settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=?', [$k, $v, $v]);
                DB::connection()->commit();
                \flash('Cookbook content updated.');
                \redirect('owner/settings');
            } catch (\InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }
        \view('settings', ['title' => 'Cookbook - Timpla', 'private' => true, 'values' => $values, 'error' => $error]);
    }
}
