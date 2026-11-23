<?php
declare(strict_types=1);
namespace Timpla\Controllers;
use Timpla\Services\UserAuth;
final class AccountController {
    public static function register(): void {
        if(UserAuth::current())\redirect('account');$error='';
        if($_SERVER['REQUEST_METHOD']==='POST'){
            \require_csrf();$name=(string)($_POST['name']??'');$email=(string)($_POST['email']??'');$password=(string)($_POST['password']??'');$confirm=(string)($_POST['password_confirm']??'');
            try {if(!hash_equals($password,$confirm))throw new \InvalidArgumentException('Your passwords do not match.');UserAuth::register($name,$email,$password);\flash('Your Timpla account is ready. Welcome!');\redirect('account');}
            catch(\InvalidArgumentException $e){$error=$e->getMessage();}
        }
        header('Cache-Control: no-store');\view('register',['title'=>'Create an account • Timpla','error'=>$error,'private'=>true]);
    }
    public static function login(): void {
        if(UserAuth::current())\redirect('account');$error='';
        if($_SERVER['REQUEST_METHOD']==='POST'){
            \require_csrf();try{if(UserAuth::attempt(mb_substr((string)($_POST['email']??''),0,190),substr((string)($_POST['password']??''),0,1024)))\redirect('account');$error='The email or password is incorrect.';}catch(\InvalidArgumentException $e){$error=$e->getMessage();}
        }
        header('Cache-Control: no-store');\view('user-login',['title'=>'Sign in • Timpla','error'=>$error,'private'=>true]);
    }
    public static function account(): void {
        $user=UserAuth::current();if(!$user)\redirect('user/login');
        header('Cache-Control: no-store');\view('account',['title'=>'Your account • Timpla','private'=>true,'user'=>$user]);
    }
}
