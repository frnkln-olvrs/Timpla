<?php

declare(strict_types=1);

namespace Timpla\Services;

use Timpla\DB;

final class Recipes
{
    public static function blank(): array
    {
        return ['id' => 0, 'title' => '', 'slug' => '', 'description' => '', 'story' => '', 'category_id' => null, 'difficulty' => 'Easy', 'prep_minutes' => 0, 'cook_minutes' => 0, 'rest_minutes' => 0, 'servings' => 4, 'serving_label' => 'people', 'cover_image_id' => null, 'cover_alt' => '', 'focal_x' => 50, 'focal_y' => 50, 'tips' => '', 'substitutions' => '', 'storage_notes' => '', 'source_name' => '', 'source_url' => '', 'status' => 'draft', 'featured' => 0, 'is_sample' => 0, 'version' => 0, 'groups' => [['name' => 'Main ingredients', 'items' => [['name' => '', 'quantity' => '', 'unit' => '', 'note' => '', 'amount_text' => '']]]], 'steps' => [['title' => '', 'body' => '', 'image_id' => null, 'image_alt' => '', 'timer_seconds' => 0]], 'tags' => []];
    }
    public static function find(int|string $key, bool $owner = false): ?array
    {
        $field = is_int($key) ? 'r.id' : 'r.slug';
        $r = DB::one('SELECT r.*,c.name category FROM recipes r LEFT JOIN categories c ON c.id=r.category_id WHERE ' . $field . '=?' . ($owner ? '' : " AND r.status='published'"), [$key]);
        if (!$r) return null;
        $r['groups'] = DB::all('SELECT * FROM ingredient_groups WHERE recipe_id=? ORDER BY position,id', [$r['id']]);
        foreach ($r['groups'] as &$g) $g['items'] = DB::all('SELECT * FROM ingredients WHERE group_id=? ORDER BY position,id', [$g['id']]);
        unset($g);
        $r['steps'] = DB::all('SELECT * FROM instruction_steps WHERE recipe_id=? ORDER BY position,id', [$r['id']]);
        $r['tags'] = array_column(DB::all('SELECT t.* FROM tags t JOIN recipe_tags rt ON rt.tag_id=t.id WHERE rt.recipe_id=? ORDER BY t.name', [$r['id']]), 'id');
        return $r;
    }
    public static function catalog(array $filters = [], bool $owner = false, ?int $createdBy = null): array
    {
        $where = [$owner ? '1=1' : "r.status='published'"];
        $args = [];
        if ($createdBy !== null) { $where[] = 'r.created_by=?'; $args[] = $createdBy; }
        if (trim((string)($filters['q'] ?? '')) !== '') {
            $where[] = '(r.title LIKE ? OR EXISTS(SELECT 1 FROM ingredients i JOIN ingredient_groups g ON i.group_id=g.id WHERE g.recipe_id=r.id AND i.name LIKE ?))';
            $q = '%' . mb_substr(trim($filters['q']), 0, 160) . '%';
            array_push($args, $q, $q);
        }
        if (!empty($filters['category'])) {
            $where[] = 'r.category_id=?';
            $args[] = (int)$filters['category'];
        }
        if (!empty($filters['tag'])) {
            $where[] = 'EXISTS(SELECT 1 FROM recipe_tags rt WHERE rt.recipe_id=r.id AND rt.tag_id=?)';
            $args[] = (int)$filters['tag'];
        }
        if (isset($filters['max_time']) && $filters['max_time'] !== '') {
            $where[] = '(r.prep_minutes+r.cook_minutes+r.rest_minutes)<=?';
            $args[] = max(0, (int)$filters['max_time']);
        }
        if (!empty($filters['featured'])) $where[] = 'r.featured=1';
        if ($owner && in_array($filters['status'] ?? '', ['draft', 'published'], true)) {
            $where[] = 'r.status=?';
            $args[] = $filters['status'];
        }
        $sql = ' FROM recipes r LEFT JOIN categories c ON c.id=r.category_id WHERE ' . implode(' AND ', $where);
        $count = (int)DB::one('SELECT COUNT(*) n' . $sql, $args)['n'];
        $pages = max(1, (int)ceil($count / 12));
        $page = min($pages, max(1, (int)($filters['page'] ?? 1)));
        $offset = ($page - 1) * 12;
        $sort = match ($filters['sort'] ?? 'newest') {
            'title' => 'r.title ASC,r.id DESC',
            'time' => '(r.prep_minutes+r.cook_minutes+r.rest_minutes) ASC,r.id DESC',
            default => $owner ? 'r.updated_at DESC,r.id DESC' : 'r.published_at DESC,r.id DESC'
        };
        return ['items' => DB::all('SELECT r.*,c.name category' . $sql . ' ORDER BY ' . $sort . ' LIMIT 12 OFFSET ' . $offset, $args), 'count' => $count, 'pages' => $pages, 'page' => $page];
    }
    public static function related(array $r): array
    {
        return DB::all("SELECT r.*,c.name category FROM recipes r LEFT JOIN categories c ON c.id=r.category_id WHERE r.status='published' AND r.id<>? ORDER BY (r.category_id=?) DESC,r.published_at DESC LIMIT 3", [$r['id'], $r['category_id']]);
    }
    public static function publishedIds(array $ids): array
    {
        $ids = array_slice(array_values(array_unique(array_filter(array_map('intval', $ids), fn($v) => $v > 0))), 0, 100);
        if (!$ids) return [];
        return DB::all("SELECT r.*,c.name category FROM recipes r LEFT JOIN categories c ON c.id=r.category_id WHERE r.status='published' AND r.id IN (" . implode(',', array_fill(0, count($ids), '?')) . ') ORDER BY r.title', $ids);
    }
    public static function publicationErrors(array $r): array
    {
        $errors = [];
        if (trim($r['title']) === '') $errors[] = 'A title is required to publish.';
        if (trim($r['description']) === '') $errors[] = 'A description is required to publish.';
        if (empty($r['cover_image_id'])) $errors[] = 'A cover photograph is required to publish.';
        if ((float)$r['servings'] <= 0) $errors[] = 'Servings must be greater than zero to publish.';
        $ingredients = 0;
        foreach ($r['groups'] as $g) foreach ($g['items'] as $i) if (trim($i['name']) !== '') $ingredients++;
        if (!$ingredients) $errors[] = 'Add at least one ingredient before publishing.';
        if (!count(array_filter($r['steps'], fn($s) => trim($s['body']) !== ''))) $errors[] = 'Add at least one instruction before publishing.';
        return $errors;
    }
    public static function input(array $p, ?array $existing): array
    {
        $r = array_merge(self::blank(), $existing ?? []);
        $limits = ['title' => 180, 'slug' => 190, 'description' => 2000, 'story' => 20000, 'serving_label' => 60, 'cover_alt' => 250, 'tips' => 10000, 'substitutions' => 10000, 'storage_notes' => 10000, 'source_name' => 250, 'source_url' => 2048];
        foreach ($limits as $k => $max) {
            $v = trim((string)($p[$k] ?? ''));
            if (mb_strlen($v) > $max) throw new \InvalidArgumentException(ucfirst(str_replace('_', ' ', $k)) . ' is too long.');
            $r[$k] = $v;
        }
        if ($r['slug'] === '') $r['slug'] = $existing['slug'] ?? \slugify($r['title'] ?: 'draft-' . bin2hex(random_bytes(4)));
        if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $r['slug'])) throw new \InvalidArgumentException('The URL slug must contain lowercase letters, numbers, and single hyphens.');
        if ($r['source_url'] !== '' && (!filter_var($r['source_url'], FILTER_VALIDATE_URL) || !in_array(strtolower((string)parse_url($r['source_url'], PHP_URL_SCHEME)), ['http', 'https'], true))) throw new \InvalidArgumentException('The source URL must begin with http:// or https://.');
        $r['difficulty'] = in_array($p['difficulty'] ?? '', ['Easy', 'Medium', 'Advanced'], true) ? $p['difficulty'] : 'Easy';
        foreach (['prep_minutes', 'cook_minutes', 'rest_minutes'] as $k) {
            $v = filter_var($p[$k] ?? 0, FILTER_VALIDATE_INT);
            if ($v === false || $v < 0 || $v > 100000) throw new \InvalidArgumentException('Recipe times must be whole minutes between 0 and 100000.');
            $r[$k] = $v;
        }
        $r['servings'] = Quantity::parse($p['servings'] ?? '') ?? 0;
        if ($r['servings'] > 9999999) throw new \InvalidArgumentException('The serving count is too large.');
        foreach (['focal_x', 'focal_y'] as $k) $r[$k] = max(0, min(100, (int)($p[$k] ?? 50)));
        $r['category_id'] = !empty($p['category_id']) ? (int)$p['category_id'] : null;
        if ($r['category_id'] && !DB::one('SELECT id FROM categories WHERE id=?', [$r['category_id']])) throw new \InvalidArgumentException('Choose an existing category.');
        $r['featured'] = isset($p['featured']) ? 1 : 0;
        $r['is_sample'] = isset($p['is_sample']) ? 1 : 0;
        $r['tags'] = array_values(array_unique(array_map('intval', is_array($p['tags'] ?? null) ? $p['tags'] : [])));
        foreach ($r['tags'] as $tag) if (!DB::one('SELECT id FROM tags WHERE id=?', [$tag])) throw new \InvalidArgumentException('Choose existing tags.');
        $data = json_decode($p['recipe_data'] ?? '{}', true, 64, JSON_THROW_ON_ERROR);
        if (!is_array($data) || !is_array($data['groups'] ?? null) || !is_array($data['steps'] ?? null)) throw new \InvalidArgumentException('The ingredient and step data could not be read.');
        if (count($data['groups']) > 30 || count($data['steps']) > 100) throw new \InvalidArgumentException('Limit recipes to 30 ingredient groups and 100 steps.');
        $r['groups'] = [];
        $rows = 0;
        foreach ($data['groups'] as $g) {
            $group = ['name' => mb_substr(trim((string)($g['name'] ?? '')), 0, 120), 'items' => []];
            foreach (($g['items'] ?? []) as $i) {
                if (++$rows > 250) throw new \InvalidArgumentException('Limit recipes to 250 ingredient rows.');
                if (trim((string)($i['name'] ?? '')) === '') continue;
                $item = [];
                foreach (['name' => 160, 'unit' => 60, 'note' => 250, 'amount_text' => 120] as $k => $max) $item[$k] = mb_substr(trim((string)($i[$k] ?? '')), 0, $max);
                $item['quantity'] = Quantity::parse($i['quantity'] ?? '');
                if ($item['quantity'] !== null && $item['amount_text'] !== '') throw new \InvalidArgumentException('Use either a numeric quantity or a text amount for each ingredient.');
                $group['items'][] = $item;
            }
            $r['groups'][] = $group;
        }
        $validImages = array_filter(array_column($existing['steps'] ?? [], 'image_id'));
        $r['steps'] = [];
        foreach ($data['steps'] as $s) {
            $image = !empty($s['image_id']) ? (int)$s['image_id'] : null;
            if ($image && !in_array($image, array_map('intval', $validImages), true)) throw new \InvalidArgumentException('Invalid step image reference.');
            $timer = filter_var($s['timer_seconds'] ?? 0, FILTER_VALIDATE_INT);
            if ($timer === false || $timer < 0 || $timer > 604800) throw new \InvalidArgumentException('Timers must be whole seconds between 0 and 604800.');
            $r['steps'][] = ['title' => mb_substr(trim((string)($s['title'] ?? '')), 0, 180), 'body' => mb_substr(trim((string)($s['body'] ?? '')), 0, 20000), 'image_id' => !empty($s['remove_image']) ? null : $image, 'image_alt' => mb_substr(trim((string)($s['image_alt'] ?? '')), 0, 250), 'timer_seconds' => $timer, 'upload_key' => preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($s['upload_key'] ?? ''))];
        }
        if (isset($p['remove_cover'])) $r['cover_image_id'] = null;
        return $r;
    }
    public static function save(array $r, ?int $id, int $expectedVersion, ?int $createdBy = null): int
    {
        $pdo = DB::connection();
        $pdo->beginTransaction();
        try {
            if ($id) {
                $current = DB::one('SELECT version FROM recipes WHERE id=? FOR UPDATE', [$id]);
                if (!$current || $expectedVersion !== (int)$current['version']) throw new \InvalidArgumentException('This recipe changed in another tab. Copy your edits, reload, and try again.');
            }
            if (DB::one('SELECT id FROM recipes WHERE slug=? AND id<>?', [$r['slug'], $id ?? 0])) throw new \InvalidArgumentException('That URL slug is already used. Choose a different one.');
            $fields = ['title', 'slug', 'description', 'story', 'category_id', 'difficulty', 'prep_minutes', 'cook_minutes', 'rest_minutes', 'servings', 'serving_label', 'cover_image_id', 'cover_alt', 'focal_x', 'focal_y', 'tips', 'substitutions', 'storage_notes', 'source_name', 'source_url', 'status', 'featured', 'is_sample'];
            $values = array_map(fn($f) => $r[$f], $fields);
            if ($id) {
                DB::query('UPDATE recipes SET ' . implode(',', array_map(fn($f) => $f . '=?', $fields)) . ",version=version+1,updated_at=UTC_TIMESTAMP(),published_at=IF(?='published',COALESCE(published_at,UTC_TIMESTAMP()),published_at) WHERE id=?", [...$values, $r['status'], $id]);
                DB::query('DELETE FROM ingredient_groups WHERE recipe_id=?', [$id]);
                DB::query('DELETE FROM instruction_steps WHERE recipe_id=?', [$id]);
                DB::query('DELETE FROM recipe_tags WHERE recipe_id=?', [$id]);
            } else {
                DB::query('INSERT INTO recipes (' . implode(',', $fields) . ',created_by,published_at) VALUES(' . implode(',', array_fill(0, count($fields) + 1, '?')) . ",IF(?='published',UTC_TIMESTAMP(),NULL))", [...$values, $createdBy, $r['status']]);
                $id = DB::id();
            }
            foreach ($r['groups'] as $pos => $g) {
                DB::query('INSERT INTO ingredient_groups(recipe_id,name,position) VALUES(?,?,?)', [$id, $g['name'], $pos]);
                $gid = DB::id();
                foreach ($g['items'] as $ip => $i) DB::query('INSERT INTO ingredients(group_id,name,quantity,unit,note,amount_text,position) VALUES(?,?,?,?,?,?,?)', [$gid, $i['name'], $i['quantity'], $i['unit'], $i['note'], $i['amount_text'], $ip]);
            }
            foreach ($r['steps'] as $pos => $s) DB::query('INSERT INTO instruction_steps(recipe_id,title,body,image_id,image_alt,timer_seconds,position) VALUES(?,?,?,?,?,?,?)', [$id, $s['title'], $s['body'], $s['image_id'] ?: null, $s['image_alt'], $s['timer_seconds'], $pos]);
            foreach ($r['tags'] as $tag) DB::query('INSERT INTO recipe_tags(recipe_id,tag_id) VALUES(?,?)', [$id, $tag]);
            $pdo->commit();
            return $id;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }
    public static function duplicate(int $id, ?int $createdBy = null): int
    {
        $r = self::find($id, true);
        if (!$r) throw new \InvalidArgumentException('Recipe no longer exists.');
        $r['title'] = mb_substr($r['title'] . ' (copy)', 0, 180);
        $r['slug'] = substr($r['slug'], 0, 160) . '-copy-' . bin2hex(random_bytes(4));
        $r['status'] = 'draft';
        $r['featured'] = 0;
        return self::save($r, null, 0, $createdBy);
    }
}
