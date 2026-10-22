<?php
namespace Timpla\Services;
use Timpla\DB;
final class OwnerController {
    public static function dashboard(): void { Auth::requireOwner();\view('dashboard',['title'=>'Your kitchen • Timpla','private'=>true,'result'=>Recipes::catalog($_GET,true),'counts'=>DB::one("SELECT SUM(status='published') published,SUM(status='draft') drafts,SUM(featured=1) featured FROM recipes")]); }
    public static function login(): void {
        if(Auth::owner())\redirect('owner');$error='';
        if($_SERVER['REQUEST_METHOD']==='POST'){\require_csrf();try{if(Auth::attempt(mb_substr((string)($_POST['email']??''),0,190),substr((string)($_POST['password']??''),0,1024)))\redirect('owner');$error='The email or password is incorrect.';}catch(\InvalidArgumentException $e){$error=$e->getMessage();}}
    }
}
