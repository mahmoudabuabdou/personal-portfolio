<?php
function save_admin_tab($tab,$db){
 global $profile,$projects,$services,$skills,$copy,$translations;
 switch($tab){
 case 'profile':
   foreach(['name_en','name_ar','email','phone','whatsapp'] as $key)$profile[$key]=text_value($_POST[$key]??'',254,$key==='name_en');
   if($profile['email']&&!filter_var($profile['email'],FILTER_VALIDATE_EMAIL))throw new InvalidArgumentException('Invalid email address.');
   if($profile['whatsapp']&&!preg_match('/^[1-9][0-9]{7,14}$/D',$profile['whatsapp']))throw new InvalidArgumentException('WhatsApp must be international digits only.');
   if($profile['phone']&&!preg_match('/^\+?[0-9 ()-]{7,24}$/D',$profile['phone']))throw new InvalidArgumentException('Invalid phone number.');
   $profile['site_url']=url_value($_POST['site_url']??'');foreach(['GitHub','LinkedIn','Instagram'] as $key)$profile['social'][$key]=url_value($_POST['social'][$key]??'');
   $profile['photo']=uploaded_asset($_FILES['photo']??null,'image',$profile['photo']);
   $profile['cv']=uploaded_asset($_FILES['cv']??null,'pdf',!empty($_POST['remove_cv'])?'':$profile['cv']);
   $db->save('profile',$profile);break;
 case 'projects':
   $out=[];foreach(row_values() as $id=>$r){if(!is_array($r))throw new InvalidArgumentException('Invalid project.');$slug=text_value($r['slug']??'',80,true);if(!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug)||isset($out[$slug]))throw new InvalidArgumentException('Project slugs must be unique lowercase words separated by hyphens.');
    $old=$projects[$r['original']??'']??[];$theme=$r['theme']??'blue';if(!in_array($theme,['blue','teal','purple'],true))$theme='blue';
    $out[$slug]=['title'=>text_value($r['title']??'',180,true),'title_ar'=>text_value($r['title_ar']??'',180),'description'=>text_value($r['description']??'',3000,true),'description_ar'=>text_value($r['description_ar']??'',3000),'tech'=>lines($r['tech']??''),'features'=>lines($r['features']??''),'features_ar'=>lines($r['features_ar']??''),'live'=>url_value($r['live']??''),'github'=>url_value($r['github']??''),'theme'=>$theme,'icon'=>$old['icon']??'code','image'=>uploaded_asset(nested_upload('project_image',$id),'image',!empty($r['remove_image'])?'':($old['image']??''))];
   }$db->save('projects',$out);break;
 case 'services':
   $out=[];foreach(row_values() as $r){$icon=$r['icon']??'code';if(!in_array($icon,['code','cart','layout','phone','zap','shield','globe'],true))$icon='code';$out[]=[$icon,text_value($r['title']??'',180,true),text_value($r['description']??'',1000,true),text_value($r['title_ar']??'',180),text_value($r['description_ar']??'',1000)];}$db->save('services',$out);break;
 case 'skills':
   $out=[];foreach(row_values() as $r){$cat=text_value($r['category']??'',80,true);if(isset($out[$cat]))throw new InvalidArgumentException('Skill categories must be unique.');$out[$cat]=['title_ar'=>text_value($r['title_ar']??'',80),'items'=>lines($r['items']??'')];}$db->save('skills',$out);break;
 case 'certificates':
   $out=[];foreach(row_values() as $r){$out[]=['title'=>text_value($r['title']??'',180,true),'title_ar'=>text_value($r['title_ar']??'',180),'issuer'=>text_value($r['issuer']??'',180,true),'issuer_ar'=>text_value($r['issuer_ar']??'',180),'year'=>text_value($r['year']??'',20),'url'=>url_value($r['url']??'')];}$profile['certificates']=$out;$db->save('profile',$profile);break;
 case 'copy':
   $out=['en'=>[],'ar'=>[]];foreach($translations as $key=>$default){$id=hash('sha256',$key);foreach(['en','ar'] as $language){$v=text_value($_POST['copy'][$id][$language]??'',3000);if($v!=='')$out[$language][$key]=$v;}}$db->save('copy',$out);break;
 case 'messages':
   $id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);$action=$_POST['action']??'';if(!$id||!in_array($action,['read','unread','delete'],true))throw new InvalidArgumentException('Invalid message action.');$db->messageAction($id,$action);break;
 case 'account':
   $a=$db->admin();$current=$_POST['current']??'';$user=$_POST['username']??'';$pass=$_POST['password']??'';
   if(!is_string($current)||!password_verify($current,$a['password_hash'])||!valid_user($user)||!valid_password($pass)||$pass!==($_POST['confirm']??null))throw new InvalidArgumentException('Check your current password, username and new password.');
   $db->updateAdmin($user,password_hash($pass,PASSWORD_DEFAULT));session_regenerate_id(true);unset($_SESSION['csrf']);break;
 default: throw new InvalidArgumentException('Invalid section.');
 }
}
