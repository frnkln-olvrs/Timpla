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
    public static function detail(string $slug): void
    {
        $owner = Auth::owner();
        $r = Recipes::find($slug, $owner);
        if (!$r) \abort();
        $private = $r['status'] !== 'published';
        if ($private) {
            header('Cache-Control: no-store');
            header('X-Robots-Tag: noindex, nofollow');
        }
        \view('recipe', ['title' => $r['title'] . ' • Timpla', 'description' => $r['description'], 'canonical' => \url('recipes/' . $r['slug']), 'recipe' => $r, 'related' => Recipes::related($r), 'private' => $private, 'og_image' => \image_url($r['cover_image_id'] ? (int)$r['cover_image_id'] : null)]);
    }
    public static function api(): never
    {
        $ids = explode(',', mb_substr((string)($_GET['ids'] ?? ''), 0, 2000));
        $items = Recipes::publishedIds($ids);
        $cards = array_map(fn($r) => ['id' => (int)$r['id'], 'title' => $r['title'], 'description' => $r['description'], 'category' => $r['category'], 'url' => \url('recipes/' . $r['slug']), 'image' => \image_url($r['cover_image_id'] ? (int)$r['cover_image_id'] : null, 480), 'alt' => $r['cover_alt'], 'minutes' => \total_time($r), 'servings' => (float)$r['servings']], $items);
        \json_response($cards);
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
