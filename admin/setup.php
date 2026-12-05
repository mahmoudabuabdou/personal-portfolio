<?php
require __DIR__.'/_common.php';
$db=store();$config=require __DIR__.'/../database/config.php';
if(!$db){auth_header('Storage unavailable');echo '<p>Configure database/config.php and import database/portfolio.sql, or use local development mode on localhost.</p>';auth_footer();exit;}
if($db->admin())redirect_admin('login.php');
$local=$db->mode==='file';
$key=(string)($config['setup_key']??'');
if(!$local&&strlen($key)<24){http_response_code(403);auth_header('Setup locked');echo '<p>Set a private setup_key of at least 24 random characters in database/config.php first.</p>';auth_footer();exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){
 secure_post();$user=$_POST['username']??'';$pass=$_POST['password']??'';
 if(!$db->allow('setup',8,900))admin_flash('error','Too many attempts. Try later.');
 elseif(!$local&&(!is_string($_POST['setup_key']??null)||!hash_equals($key,$_POST['setup_key'])))admin_flash('error','Invalid setup key.');
 elseif(!valid_user($user)||!valid_password($pass)||$pass!==($_POST['confirm']??null))admin_flash('error','Use a 3-60 character username and matching passwords of 12-72 bytes.');
 elseif($db->createAdmin($user,password_hash($pass,PASSWORD_DEFAULT))){admin_flash('success','Account created. Sign in. If hosted, remove setup_key from config.');redirect_admin('login.php');}
 else redirect_admin('login.php');
}
auth_header('Create your administrator');?><p class="muted">One-time setup. There is no default password.</p><form method="post"><?php csrf_field();if(!$local)field('setup_key','Private setup key','','password',true,250);field('username','Username','','text',true,60);field('password','Password (at least 12 characters)','','password',true,72);field('confirm','Confirm password','','password',true,72);?><button class="primary">Create account</button></form><?php auth_footer();
