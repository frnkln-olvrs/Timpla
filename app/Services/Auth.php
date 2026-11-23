<?php

declare(strict_types=1);

namespace Timpla\Services;

use Timpla\DB;

final class Auth
{
    public static function owner(): bool
    {
        return !empty($_SESSION['owner_id'])
            && DB::one('SELECT id FROM owners WHERE id=?', [$_SESSION['owner_id']]) !== null;
    }

    public static function contributor(): bool
    {
        return !empty($_SESSION['contributor_id'])
            && DB::one('SELECT id FROM contributors WHERE id=? AND is_active=1', [$_SESSION['contributor_id']]) !== null;
    }

    public static function authenticated(): bool
    {
        return self::owner() || self::contributor();
    }

    public static function contributorId(): ?int
    {
        return self::contributor() ? (int)$_SESSION['contributor_id'] : null;
    }

    public static function requireAuthenticated(): void
    {
        if (!self::authenticated()) \abort(403, 'Please sign in to access the recipe dashboard.');
        header('Cache-Control: no-store');
        header('X-Robots-Tag: noindex, nofollow');
    }

    public static function requireOwner(): void
    {
        if (!self::owner()) \abort(403, 'Owner access is required. Please sign in with the owner account.');
        header('Cache-Control: no-store');
        header('X-Robots-Tag: noindex, nofollow');
    }

    public static function attempt(string $email, string $password): bool
    {
        // REMOTE_ADDR only: do not trust arbitrary X-Forwarded-For headers.
        $key = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? 'cli');
        $path = ROOT . '/storage/rate/' . $key . '.json';
        $fp = fopen($path, 'c+');
        if (!$fp || !flock($fp, LOCK_EX)) throw new \RuntimeException('Rate limit storage is unavailable.');
        try {
            $raw = stream_get_contents($fp);
            $record = json_decode($raw ?: '{}', true) ?: [];
            $now = time();
            $attempts = array_values(array_filter($record['attempts'] ?? [], fn($t) => $t > $now - 900));
            if (count($attempts) >= 8) throw new \InvalidArgumentException('Too many sign-in attempts. Try again in 15 minutes.');

            $email = strtolower(trim($email));
            $user = DB::one('SELECT id,email,password_hash FROM owners WHERE email=?', [$email]);
            $type = 'owner';
            if (!$user) {
                $user = DB::one('SELECT id,email,password_hash FROM contributors WHERE email=? AND is_active=1', [$email]);
                $type = 'contributor';
            }
            $hash = $user['password_hash'] ?? '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';
            $ok = password_verify($password, $hash);

            $attempts[] = $now;
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, json_encode(['attempts' => $attempts]));
            if (!$ok || !$user) return false;

            session_regenerate_id(true);
            unset($_SESSION['owner_id'], $_SESSION['contributor_id']);
            if ($type === 'owner') $_SESSION['owner_id'] = (int)$user['id'];
            else $_SESSION['contributor_id'] = (int)$user['id'];
            $_SESSION['csrf'] = bin2hex(random_bytes(32));

            if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                $table = $type === 'owner' ? 'owners' : 'contributors';
                DB::query("UPDATE {$table} SET password_hash=? WHERE id=?", [password_hash($password, PASSWORD_DEFAULT), $user['id']]);
            }
            return true;
        } finally {
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }
}
