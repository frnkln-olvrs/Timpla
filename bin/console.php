<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/bootstrap.php';
use Timpla\DB;
use Timpla\Services\{Images,Recipes};
$command=$argv[1]??'help';
if($command==='users:migrate'){
    $exists=DB::one("SELECT COUNT(*) n FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name='users'");
    if((int)($exists['n']??0)>0){echo "Users table already exists; no changes made.\n";exit(0);}
    DB::connection()->exec("CREATE TABLE users (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,email VARCHAR(190) NOT NULL UNIQUE,password_hash VARCHAR(255) NOT NULL,created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP) ENGINE=InnoDB");
    echo "Users table created. Public registration is ready.\n";
}elseif($command==='migrate'){
    if(DB::one("SELECT COUNT(*) n FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name='recipes'")['n']>0){fwrite(STDERR,"Schema already exists; migration stopped without changing it.\n");exit(1);}
    DB::connection()->exec(file_get_contents(ROOT.'/database/schema.sql'));echo "Schema created.\n";
}elseif($command==='owner:create'||$command==='owner:password'){
    $email=strtolower(trim($argv[2]??''));if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>190){fwrite(STDERR,"Provide a valid owner email address.\n");exit(1);}
    $password=getenv('TIMPLA_OWNER_PASSWORD');
    if(in_array('--password-stdin',$argv,true))$password=rtrim(stream_get_contents(STDIN),"\r\n");
    if(!is_string($password)||strlen($password)<12||strlen($password)>72){fwrite(STDERR,"Supply a unique 12–72 byte password via TIMPLA_OWNER_PASSWORD or --password-stdin. Never pass a password as an argument. See README for a hidden prompt.\n");exit(1);}
    if($command==='owner:create'){
        if(DB::one('SELECT id FROM owners LIMIT 1')){fwrite(STDERR,"An owner already exists. Use owner:password to reset the existing account.\n");exit(1);}
        DB::query('INSERT INTO owners(email,password_hash) VALUES(?,?)',[$email,password_hash($password,PASSWORD_DEFAULT)]);echo "Owner created. Sign in at ".url('login').".\n";
    }else{
        $owner=DB::one('SELECT id FROM owners WHERE email=?',[$email]);if(!$owner){fwrite(STDERR,"Owner not found.\n");exit(1);}
        DB::query('UPDATE owners SET password_hash=? WHERE id=?',[password_hash($password,PASSWORD_DEFAULT),$owner['id']]);echo "Owner password updated. Existing browser sessions must be signed out separately.\n";
    }
    unset($password);putenv('TIMPLA_OWNER_PASSWORD');
}elseif($command==='seed'){
    $demo=in_array('--publish-demo',$argv,true);
    if($demo&&config('environment')!=='development'){fwrite(STDERR,"Demo publishing is allowed only when environment is development. Regular seeding creates drafts.\n");exit(1);}
    $samples=require ROOT.'/database/samples.php';$added=0;
    foreach($samples as $sample){
        if(DB::one('SELECT id FROM recipes WHERE slug=?',[$sample['slug']]))continue;
        DB::query('INSERT IGNORE INTO categories(name,slug) VALUES(?,?)',[$sample['category'],slugify($sample['category'])]);$category=DB::one('SELECT id FROM categories WHERE name=?',[$sample['category']]);
        DB::query('INSERT IGNORE INTO tags(name,slug) VALUES(?,?)',['Everyday cooking','everyday-cooking']);$tag=DB::one('SELECT id FROM tags WHERE slug=?',['everyday-cooking']);
        $r=array_merge(Recipes::blank(),$sample);$r['category_id']=(int)$category['id'];$r['tags']=[(int)$tag['id']];$r['is_sample']=1;$r['featured']=$added<3?1:0;$r['status']=$demo?'published':'draft';
        $r['cover_image_id']=Images::import(ROOT.'/public/assets/placeholder.jpg',filesize(ROOT.'/public/assets/placeholder.jpg'));$r['cover_alt']='Labeled starter placeholder — replace with a photograph of '.$r['title'];
        Recipes::save($r,null,0);$added++;
    }
    echo $added.' sample recipes added as '.($demo?'public development demos':'drafts').". Existing recipes were not changed.\n";
}elseif($command==='images:cleanup'){
    if(!in_array('--maintenance-confirmed',$argv,true)){fwrite(STDERR,"Stop web writes, back up storage, then add --maintenance-confirmed. Only unreferenced assets older than one day are removed.\n");exit(1);}
    echo Images::cleanup()." unreferenced image assets removed.\n";
}elseif($command==='doctor'){
    foreach(['pdo_mysql','gd','fileinfo','mbstring','iconv','session'] as $extension)echo $extension.': '.(extension_loaded($extension)?'OK':'MISSING')."\n";
    foreach(['originals','images','logs','rate'] as $directory)echo 'storage/'.$directory.': '.(is_writable(ROOT.'/storage/'.$directory)?'writable':'NOT WRITABLE')."\n";
    echo 'Database: '.(DB::one('SELECT 1 ok')['ok']?'connected':'unavailable')."\n";
}else{
    echo "Timpla commands:\n  php bin/console.php doctor\n  php bin/console.php migrate\n  php bin/console.php users:migrate\n  php bin/console.php owner:create you@example.com [--password-stdin]\n  php bin/console.php owner:password you@example.com [--password-stdin]\n  php bin/console.php seed [--publish-demo]\n  php bin/console.php images:cleanup --maintenance-confirmed\n";
}
