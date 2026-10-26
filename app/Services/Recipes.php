<?php

namespace Timpla\Services;

use Timpla\DB;

final class Recipes
{
    public static function blank(): array
    {
        return ['id' => 0, 'title' => '', 'slug' => '', 'description' => '', 'story' => '', 'category_id' => null, 'difficulty' => 'Easy', 'prep_minutes' => 0, 'cook_minutes' => 0, 'rest_minutes' => 0, 'servings' => 4, 'serving_label' => 'people', 'cover_image_id' => null, 'cover_alt' => '', 'focal_x' => 50, 'focal_y' => 50, 'tips' => '', 'substitutions' => '', 'storage_notes' => '', 'source_name' => '', 'source_url' => '', 'status' => 'draft', 'featured' => 0, 'is_sample' => 0, 'version' => 0, 'groups' => [['name' => 'Main ingredients', 'items' => [['name' => '', 'quantity' => '', 'unit' => '', 'note' => '', 'amount_text' => '']]]], 'steps' => [['title' => '', 'body' => '', 'image_id' => null, 'image_alt' => '', 'timer_seconds' => 0]], 'tags' => []];
    }
    public static function related(array $r): array
    {
        return DB::all("SELECT r.*,c.name category FROM recipes r LEFT JOIN categories c ON c.id=r.category_id WHERE r.status='published' AND r.id<>? ORDER BY (r.category_id=?) DESC,r.published_at", [$r['id'], $r['category_id']]);
    }
    public function find(int|string $key, bool $owner = false): ?array
    {
        $field = is_int($key) ? 'r.id' : 'r.slug';
        $r = DB::one('SELECT r.*,c.name category FROM recipes r LEFT JOIN categories c ON c.id=r.category_id WHERE ' . $field . '=?' . ($owner ? '' : " AND r.status='published'"), [$key]);
        if (!$r) return null;
        $r['groups'] = DB::all('SELECT * FROM ingredient_groups WHERE recipe_id=? ORDER BY position,id', [$r['id']]);
        foreach ($r['groups'] as &$g) $g['items'] = DB::all('SELECT * FROM ingredients WHERE group_ud=? ORDER BY position,id', [$g['id']]);
        unset($g);
        $r['steps'] = DB::all('SELECT * FROM instruction_steps WHERE recipe_id=? ORDER BY position,id', [$r['id']]);
        $r['tags'] = array_column(DB::all('SELECT t.* FROM tags t JOIN recipe_tags rt ON rt.tag_id=t.id WHERE rt.recipe_id=? ORDER BY t.name', [$r['id']]), 'id');
        return $r;
    }
    public function duplicate(int $id): int
    {
        $r = self::find($id, true);
        if (!$r) throw new \InvalidArgumentException('Recipe no longer exists.');
        $r['title'] = mb_substr($r['title'] . ' (copy)', 0, 180);
        $r['slug'] = substr($r['slug'], 0, 160) . '-copy-' . bin2hex(random_bytes(4));
        $r['status'] = 'draft';
        $r['featured'] = 0;
        return self::save($r, null, 0);
    }
}
