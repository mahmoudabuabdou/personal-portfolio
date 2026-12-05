<?php
require __DIR__.'/_common.php';
$db=store();if(!$db){auth_header('Storage unavailable');echo '<p>Configure database/config.php or use localhost for local testing.</p>';auth_footer();exit;}
if(!$db->admin())redirect_admin('setup.php');
if(!empty($_SESSION['admin_id'])&&time()-(int)($_SESSION['admin_activity']??0)<7200)redirect_admin('dashboard.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
 secure_post();$u=$_POST['username']??'';$p=$_POST['password']??'';$a=$db->admin();
 if(!$db->allow('login',8,900))admin_flash('error','Too many attempts. Try again later.');
 elseif(is_string($u)&&is_string($p)&&strlen($p)<=72&&hash_equals($a['username'],$u)&&password_verify($p,$a['password_hash'])){session_regenerate_id(true);$_SESSION['admin_id']=1;$_SESSION['admin_activity']=time();unset($_SESSION['csrf']);redirect_admin('dashboard.php');}
 else admin_flash('error','Incorrect username or password.');
}
auth_header('Welcome back');?><p class="muted">Sign in to manage your portfolio.</p><form method="post"><?php csrf_field();field('username','Username','','text',true,60);field('password','Password','','password',true,72);?><button class="primary">Sign in</button></form><?php auth_footer();
