<?php

namespace Timpla\Controllers;

use Timpla\DB;
use Timpla\Services\{Auth, Recipes};

final class PublicController
{
    public function home(): void
    {
        \view('home', ['title' => 'Timpla — Recipes Worth Sharing', 'featured' => Recipes::catalog(['featured' => 1])['items'], 'recent' => array_slice(Recipes::catalog()['items'], 0, 6), 'categories' => DB::all("SELECT c.*,COUNT(r.id) recipe_count FROM categories c JOIN recipes r ON r.category_id=c.id AND r.status='published' GROUP BY c.id ORDER BY c.name")]);
    }
}
