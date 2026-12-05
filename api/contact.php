<?php
require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../includes/session.php';
require_once __DIR__.'/../includes/storage.php';
portfolio_session();
$lang=($_POST['lang']??'')==='ar'?'ar':'en';
$messages=[
 'ok'=>['Your message has been received. Thank you!','تم استلام رسالتك. شكراً لك!'],
 'invalid'=>['Please check all fields: name, valid email, subject and message (10-3000 characters).','يرجى التحقق من الحقول وكتابة رسالة من 10 إلى 3000 حرف.'],
 'csrf'=>['Session expired. Refresh the page and try again.','انتهت الجلسة. حدث الصفحة وحاول مجدداً.'],
 'rate'=>['Please wait before sending another message.','يرجى الانتظار قبل إرسال رسالة أخرى.'],
 'unavailable'=>['Message not sent. The service is temporarily unavailable. Please try again later.','لم ترسل الرسالة. الخدمة غير متاحة مؤقتاً. حاول لاحقاً.'],
];
function contact_text($key) {global $messages,$lang; $r=$messages[$key];return $lang==='ar'?$r[1]:$r[0];}
function respond($key,$status,$values=[]):void {
    global $lang;
    $data=['ok'=>$key==='ok','message'=>contact_text($key)];
    header('Cache-Control: no-store');
    if(strpos($_SERVER['HTTP_ACCEPT']??'','application/json')!==false){http_response_code($status);header('Content-Type: application/json; charset=utf-8');echo json_encode($data,JSON_UNESCAPED_UNICODE);exit;}
    $_SESSION['contact_flash']=$data;$_SESSION['contact_old']=$key==='ok'?[]:$values;
    header('Location: ../index.php?lang='.$lang.'#contact',true,303);exit;
}
if(($_SERVER['REQUEST_METHOD']??'GET')!=='POST'){header('Allow: POST');http_response_code(405);exit;}
$v=[];foreach(['name','email','subject','message'] as $field)$v[$field]=is_string($_POST[$field]??null)?trim($_POST[$field]):'';
if(!valid_csrf($_POST['csrf']??null))respond('csrf',403,$v);
function valid_length($s,$min,$max){return preg_match('//u',$s)&&($n=preg_match_all('/./us',$s))>=$min&&$n<=$max;}
if(!valid_length($v['name'],2,100)||!valid_length($v['subject'],2,160)||!valid_length($v['message'],10,3000)||strlen($v['email'])>254||!filter_var($v['email'],FILTER_VALIDATE_EMAIL))respond('invalid',422,$v);
if(!empty($_POST['website']))respond('invalid',422,$v);
if(time()-(int)($_SESSION['last_message']??0)<20)respond('rate',429,$v);
try {if(!($db=store()))respond('unavailable',503,$v);if(!$db->allow('contact',6,600))respond('rate',429,$v);$db->message($v);$_SESSION['last_message']=time();respond('ok',200);}catch(Throwable $e){error_log('Contact submission failed');respond('unavailable',503,$v);}
