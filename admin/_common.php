<?php
require_once __DIR__.'/../includes/bootstrap.php';
header('Cache-Control: no-store, private');header('X-Robots-Tag: noindex, nofollow');header('X-Frame-Options: DENY');
function admin_url($tab='overview'){return 'dashboard.php?tab='.rawurlencode($tab);}
function redirect_admin($url){header('Location: '.$url,true,303);exit;}
function admin_flash($type,$text){$_SESSION['admin_flash']=['type'=>$type,'text'=>$text];}
function show_flash(){if($f=$_SESSION['admin_flash']??null){unset($_SESSION['admin_flash']);echo '<p class="notice '.e($f['type']).'" role="status">'.e($f['text']).'</p>';}}
function admin_auth():void {
 if(empty($_SESSION['admin_id'])||time()-(int)($_SESSION['admin_activity']??0)>7200){unset($_SESSION['admin_id'],$_SESSION['admin_activity']);redirect_admin('login.php');}
 $_SESSION['admin_activity']=time();
}
function secure_post():void {if(($_SERVER['REQUEST_METHOD']??'GET')!=='POST'||!valid_csrf($_POST['csrf']??null)){http_response_code(403);exit('Invalid request. Refresh and try again.');}}
function text_value($v,$max=250,$required=false){if(!is_string($v))$v='';$v=trim($v);if(!preg_match('//u',$v)||preg_match_all('/./us',$v)>$max||($required&&$v===''))throw new InvalidArgumentException('Check required fields and text lengths.');return $v;}
function url_value($v){$v=text_value($v,1000);if($v!==''&&!external_url($v))throw new InvalidArgumentException('Use a valid http:// or https:// link.');return $v;}
function valid_user($name){return is_string($name)&&preg_match('/^[A-Za-z0-9_.-]{3,60}$/D',$name);}
function valid_password($p){return is_string($p)&&strlen($p)>=12&&strlen($p)<=72;}
function csrf_field(){echo '<input type="hidden" name="csrf" value="'.e(csrf()).'">';}
function auth_header($title){?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title><?= e($title) ?> | Portfolio Admin</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body class="auth-page"><main class="auth-card"><a class="logo" href="../index.php">Portfolio<span>.</span></a><p class="eyebrow">ADMIN WORKSPACE</p><h1><?= e($title) ?></h1><?php show_flash();}
function auth_footer(){echo '<a class="muted-link" href="../index.php">&larr; Back to website</a></main></body></html>';}
function field($name,$label,$value='',$type='text',$required=false,$max=250){echo '<label>'.e($label).'<input type="'.e($type).'" name="'.e($name).'" value="'.e($value).'" maxlength="'.(int)$max.'"'.($required?' required':'').'></label>';}
function area($name,$label,$value='',$max=3000){echo '<label>'.e($label).'<textarea name="'.e($name).'" maxlength="'.(int)$max.'" rows="3">'.e($value).'</textarea></label>';}
function lines($s){$out=[];foreach(preg_split('/\r\n|\r|\n|,/',text_value($s,2500)) as $line){$line=text_value($line,180);if($line!=='')$out[]=$line;}if(count($out)>30)throw new InvalidArgumentException('Maximum 30 items per list.');return array_values(array_unique($out));}
function row_values(){ $rows=$_POST['rows']??[];if(!is_array($rows)||count($rows)>30)throw new InvalidArgumentException('Maximum 30 entries per section.');return $rows; }
function uploaded_asset($file,$kind,$old=''){
 if(!$file||($file['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE)return $old;
 if(($file['error']??-1)!==UPLOAD_ERR_OK||!is_uploaded_file($file['tmp_name']))throw new InvalidArgumentException('Upload failed. Check PHP upload limits.');
 $max=$kind==='pdf'?5*1024*1024:2*1024*1024;if($file['size']<1||$file['size']>$max)throw new InvalidArgumentException('File too large: 2 MB for images, 5 MB for CV.');
 if($kind==='pdf'){if(file_get_contents($file['tmp_name'],false,null,0,5)!=='%PDF-')throw new InvalidArgumentException('Upload a PDF document.');$ext='pdf';}
 else{$info=@getimagesize($file['tmp_name']);$types=[IMAGETYPE_JPEG=>'jpg',IMAGETYPE_PNG=>'png',IMAGETYPE_WEBP=>'webp'];if(!$info||!isset($types[$info[2]])||$info[0]>5000||$info[1]>5000)throw new InvalidArgumentException('Upload a JPG, PNG or WebP image, up to 5000 px.');$ext=$types[$info[2]];}
 $name='assets/uploads/'.bin2hex(random_bytes(16)).'.'.$ext;
 if(!move_uploaded_file($file['tmp_name'],__DIR__.'/../'.$name))throw new RuntimeException('Upload storage unavailable.');return $name;
}
function nested_upload($field,$id){$f=$_FILES[$field]??null;if(!$f||!isset($f['error'][$id]))return null;$out=[];foreach(['name','type','tmp_name','error','size'] as $key)$out[$key]=$f[$key][$id]??null;return $out;}
