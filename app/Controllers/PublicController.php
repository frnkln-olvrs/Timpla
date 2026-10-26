<?php

declare(strict_types=1);

namespace Timpla\Controllers;

use Timpla\DB;
use Timpla\Services\{Auth, Recipes};

final class PublicController
{
    public static function home(): void
    {
        \view('home', ['title' => 'Timpla — Recipes Worth Sharing', 'featured' => Recipes::catalog(['featured' => 1])['items'], 'recent' => array_slice(Recipes::catalog()['items'], 0, 6), 'categories' => DB::all("SELECT c.*,COUNT(r.id) recipe_count FROM categories c JOIN recipes r ON r.category_id=c.id AND r.status='published' GROUP BY c.id ORDER BY c.name")]);
    }
    public static function gallery(): void
    {
        \view('gallery', ['title' => 'Explore recipes • Timpla', 'result' => Recipes::catalog($_GET), 'categories' => DB::all('SELECT * FROM categories ORDER BY name'), 'tags' => DB::all('SELECT * FROM tags ORDER BY name')]);
    }
    public static function sitemap(): never
    {
        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach (['', 'recipes', 'about'] as $p) echo '<url><loc>' . \e(\url($p)) . '</loc></url>';
        foreach (DB::all("SELECT slug,updated_at FROM recipes WHERE status='published'") as $r) echo '<url><loc>' . \e(\url('recipes/' . $r['slug'])) . '</loc><lastmod>' . gmdate('c', strtotime($r['updated_at'])) . '</lastmod></url>';
        echo '</urlset>';
        exit;
    }
}
