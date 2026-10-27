<?php
declare(strict_types=1);
namespace Timpla;
use PDO;
final class DB {
    private static ?PDO $pdo = null;
    public static function connection(): PDO {
        if (!self::$pdo) {
            $c=\config('database');
            self::$pdo=new PDO($c['dsn'],$c['username'],$c['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
            self::$pdo->exec("SET time_zone = '+00:00'");
        }
        return self::$pdo;
    }
    public static function settings(): array { return array_column(self::all('SELECT * FROM site_settings'),'setting_value','setting_key'); }
}
