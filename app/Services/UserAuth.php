<?php
declare(strict_types=1);
namespace Timpla\Services;
use Timpla\DB;
final class UserAuth {
    public static function current(): ?array {
        if (empty($_SESSION['user_id'])) return null;
        return DB::one('SELECT id,name,email,created_at FROM users WHERE id=?',[(int)$_SESSION['user_id']]);
    }
    public static function register(string $name,string $email,string $password): void {
        $name=trim($name);$email=strtolower(trim($email));
        if($name===''||mb_strlen($name)>100)throw new \InvalidArgumentException('Enter your name (1–100 characters).');
        if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>190)throw new \InvalidArgumentException('Enter a valid email address.');
        if(strlen($password)<12||strlen($password)>72)throw new \InvalidArgumentException('Your password must be 12–72 bytes long.');
        try { DB::query('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)',[$name,$email,password_hash($password,PASSWORD_DEFAULT)]); }
        catch(\PDOException $e){if($e->getCode()==='23000')throw new \InvalidArgumentException('An account with that email already exists.');throw $e;}
        $id=DB::id();session_regenerate_id(true);$_SESSION['user_id']=$id;$_SESSION['csrf']=bin2hex(random_bytes(32));
    }
    public static function attempt(string $email,string $password): bool {
        $key=hash('sha256','user:'.($_SERVER['REMOTE_ADDR']??'cli'));$path=ROOT.'/storage/rate/'.$key.'.json';
        $fp=fopen($path,'c+');if(!$fp||!flock($fp,LOCK_EX))throw new \RuntimeException('Rate limit storage is unavailable.');
        try {
            $raw=stream_get_contents($fp);$record=json_decode($raw?:'{}',true)?:[];$now=time();$attempts=array_values(array_filter($record['attempts']??[],fn($t)=>$t>$now-900));
            if(count($attempts)>=8)throw new \InvalidArgumentException('Too many sign-in attempts. Try again in 15 minutes.');
            $user=DB::one('SELECT * FROM users WHERE email=?',[strtolower(trim($email))]);
            $ok=password_verify($password,$user['password_hash']??'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.');
            $attempts[]=$now;ftruncate($fp,0);rewind($fp);fwrite($fp,json_encode(['attempts'=>$attempts]));
            if(!$ok||!$user)return false;
            session_regenerate_id(true);$_SESSION['user_id']=(int)$user['id'];$_SESSION['csrf']=bin2hex(random_bytes(32));
            if(password_needs_rehash($user['password_hash'],PASSWORD_DEFAULT))DB::query('UPDATE users SET password_hash=? WHERE id=?',[password_hash($password,PASSWORD_DEFAULT),$user['id']]);
            return true;
        } finally {flock($fp,LOCK_UN);fclose($fp);}
    }
    public static function logout(): void {unset($_SESSION['user_id']);session_regenerate_id(true);$_SESSION['csrf']=bin2hex(random_bytes(32));}
}
