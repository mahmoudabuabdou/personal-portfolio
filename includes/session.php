<?php
function portfolio_session():void {
    if(session_status()===PHP_SESSION_ACTIVE)return;
    ini_set('session.use_strict_mode','1'); ini_set('session.use_only_cookies','1');
    session_name('portfolio_session');
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$secure,'httponly'=>true,'samesite'=>'Lax']);
    session_start();
}
function csrf():string {portfolio_session();if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function valid_csrf($value):bool {return is_string($value)&&hash_equals(csrf(),$value);}
function record_visit():void {
    if(!($db=store())||!empty($_SESSION['admin_id']))return;
    try { $day=gmdate('Y-m-d'); $new=($_SESSION['visit_day']??'')!==$day; $db->visit($day,$new);$_SESSION['visit_day']=$day; }catch(Throwable $e){error_log('Portfolio visit count failed');}
}
