<?php

declare(strict_types=1);

namespace Timpla\Services;

use Timpla\DB;

final class Images
{
    public static function validate(string $path, int $size): array
    {
        if ($size < 1 || $size > \config('upload_max_bytes')) throw new \InvalidArgumentException('The image exceeds the configured file-size limit.');
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) throw new \InvalidArgumentException('Upload a JPEG, PNG, or WebP photograph. SVG is not accepted.');
        $info = @getimagesize($path);
        if (!$info || $info[0] < 1 || $info[1] < 1 || $info[0] > \config('upload_max_dimension') || $info[1] > \config('upload_max_dimension') || $info[0] * $info[1] > \config('upload_max_pixels')) throw new \InvalidArgumentException('Image dimensions exceed the configured limit or the image is malformed.');
        if (($info['mime'] ?? '') !== $mime) throw new \InvalidArgumentException('Image type does not match its decoded header.');
        return [$info[0], $info[1], $mime];
    }
    public static function upload(array $file): ?int
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) throw new \InvalidArgumentException('The image upload failed. Check server upload limits.');
        return self::import($file['tmp_name'], (int)$file['size']);
    }
    public static function import(string $path, int $size): int
    {
        [$w, $h, $mime] = self::validate($path, $size);
        $im = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => @imagecreatefromwebp($path)
        };
        if (!$im) throw new \InvalidArgumentException('The image cannot be decoded.');
        $name = bin2hex(random_bytes(16));
        $created = [];
        try {
            // Preserve original bytes privately only. Derivatives are flattened JPEGs without metadata.
            $original = ROOT . '/storage/originals/' . $name;
            if (!copy($path, $original)) throw new \RuntimeException('Cannot store original image.');
            $created[] = $original;
            foreach ([480, 1200] as $width) {
                $dw = min($width, $w);
                $dh = max(1, (int)round($h * $dw / $w));
                $dst = imagecreatetruecolor($dw, $dh);
                $white = imagecolorallocate($dst, 255, 255, 255);
                imagefill($dst, 0, 0, $white);
                imagecopyresampled($dst, $im, 0, 0, 0, 0, $dw, $dh, $w, $h);
                $out = ROOT . '/storage/images/' . $name . '-' . $width . '.jpg';
                if (!imagejpeg($dst, $out, 86)) throw new \RuntimeException('Cannot write image derivative.');
                $created[] = $out;
                unset($dst);
            }
            DB::query('INSERT INTO image_assets(filename,width,height) VALUES(?,?,?)', [$name, $w, $h]);
            return DB::id();
        } catch (\Throwable $e) {
            foreach ($created as $f) @unlink($f);
            throw $e;
        } finally {
            unset($im);
        }
    }
    public static function accessible(int $id, bool $owner): bool
    {
        if ($owner) return DB::one('SELECT id FROM image_assets WHERE id=?', [$id]) !== null;
        return DB::one("SELECT id FROM recipes WHERE status='published' AND cover_image_id=? UNION SELECT r.id FROM instruction_steps s JOIN recipes r ON r.id=s.recipe_id WHERE r.status='published' AND s.image_id=? UNION SELECT 0 AS id FROM site_settings WHERE setting_key='hero_image_id' AND setting_value=? LIMIT 1", [$id, $id, (string)$id]) !== null;
    }
    public static function serve(int $id, int $width): never
    {
        $owner = Auth::owner();
        if (!self::accessible($id, $owner)) \abort();
        $a = DB::one('SELECT * FROM image_assets WHERE id=?', [$id]);
        if (!$a) \abort();
        $path = ROOT . '/storage/images/' . $a['filename'] . '-' . ($width === 480 ? 480 : 1200) . '.jpg';
        if (!is_file($path)) \abort();
        header('Content-Type: image/jpeg');
        header('Cache-Control: private, no-store');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }
    public static function cleanup(): int
    {
        // CLI only, during maintenance: never race with a concurrent editor transaction.
        $assets = DB::all("SELECT a.* FROM image_assets a WHERE a.created_at < DATE_SUB(UTC_TIMESTAMP(), INTERVAL 1 DAY) AND NOT EXISTS(SELECT 1 FROM recipes r WHERE r.cover_image_id=a.id) AND NOT EXISTS(SELECT 1 FROM instruction_steps s WHERE s.image_id=a.id) AND NOT EXISTS(SELECT 1 FROM site_settings x WHERE x.setting_key='hero_image_id' AND x.setting_value=CAST(a.id AS CHAR))");
        foreach ($assets as $a) {
            DB::query('DELETE FROM image_assets WHERE id=?', [$a['id']]);
            foreach (['originals/' . $a['filename'], 'images/' . $a['filename'] . '-480.jpg', 'images/' . $a['filename'] . '-1200.jpg'] as $p) if (is_file(ROOT . '/storage/' . $p)) unlink(ROOT . '/storage/' . $p);
        }
        return count($assets);
    }
}
