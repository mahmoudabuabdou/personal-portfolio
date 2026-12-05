<?php
require_once __DIR__.'/functions.php';
require_once __DIR__.'/storage.php';
require_once __DIR__.'/session.php';
portfolio_session();
$lang = isset($_GET['lang']) && $_GET['lang'] === 'ar' ? 'ar' : 'en';
$translations = json_decode(file_get_contents(__DIR__.'/../data/ar.json'),true) ?: [];
$profile = require __DIR__.'/../data/profile.php';
$projects = require __DIR__.'/../data/projects.php';
$services = require __DIR__.'/../data/services.php';
$skills = require __DIR__.'/../data/skills.php';
$copy = [];
$default_content = compact('profile','projects','services','skills');
if ($db=store()) {
    try {$content=$db->content(); foreach(['profile','projects','services','skills','copy'] as $key)if(isset($content[$key])&&is_array($content[$key]))$$key=$content[$key];}
    catch(Throwable $e){error_log('Portfolio content unavailable');}
}
$profile += $default_content['profile'];
$profile += ['name_ar'=>'','photo'=>'assets/images/about/about.webp'];
$copy += ['en'=>[],'ar'=>[]];
$cv=local_asset($profile['cv']);
$photo=local_asset($profile['photo']) ?: 'assets/images/about/about.webp';
$whatsapp=preg_match('/^[1-9][0-9]{7,14}$/D',$profile['whatsapp'])?'https://wa.me/'.$profile['whatsapp']:'';
$email=filter_var($profile['email'],FILTER_VALIDATE_EMAIL)?$profile['email']:'';
$phone=preg_match('/^\+?[0-9 ()-]{7,24}$/D',$profile['phone'])?$profile['phone']:'';
$site_url=external_url($profile['site_url']);
