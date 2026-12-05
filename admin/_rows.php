<?php
function row_editor($tab,$id,$data){
 $p='rows['.$id.']';$v=fn($k,$d='')=>$data[$k]??$d;
 echo '<article class="edit-card"><div class="edit-card-head"><strong>Entry</strong><button type="button" class="danger remove-row">Remove</button></div><div class="fields">';
 switch($tab){
 case 'projects':
  echo '<input type="hidden" name="'.e($p).'[original]" value="'.e($v('original')).'">';
  field($p.'[slug]','URL slug',$v('slug'),'text',true,80);field($p.'[title]','Title (EN)',$v('title'),'text',true,180);field($p.'[title_ar]','Title (AR)',$v('title_ar'),'text',false,180);area($p.'[description]','Description (EN)',$v('description'));area($p.'[description_ar]','Description (AR)',$v('description_ar'));area($p.'[tech]','Technologies (comma or new line)',implode("\n",$v('tech',[])),2500);area($p.'[features]','Features (EN, one per line)',implode("\n",$v('features',[])),2500);area($p.'[features_ar]','Features (AR, same order)',implode("\n",$v('features_ar',[])),2500);field($p.'[live]','Live URL',$v('live'),'url',false,1000);field($p.'[github]','Source URL',$v('github'),'url',false,1000);
  echo '<label>Preview color<select name="'.e($p).'[theme]">';foreach(['blue','teal','purple'] as $x)echo '<option'.($v('theme','blue')===$x?' selected':'').'>'.e($x).'</option>';echo '</select></label>';
  echo '<label>Project screenshot (WebP, JPG, PNG)<input type="file" name="project_image['.e($id).']" accept="image/png,image/jpeg,image/webp"></label>';if($v('image'))echo '<p><a href="../'.e($v('image')).'" target="_blank" rel="noopener">Current screenshot</a> <label class="check"><input type="checkbox" name="'.e($p).'[remove_image]" value="1"> Remove image</label></p>';break;
 case 'services':
  echo '<label>Icon<select name="'.e($p).'[icon]">';foreach(['code','cart','layout','phone','zap','shield','globe'] as $x)echo '<option'.($v('icon','code')===$x?' selected':'').'>'.e($x).'</option>';echo '</select></label>';field($p.'[title]','Title (EN)',$v('title'),'text',true,180);field($p.'[title_ar]','Title (AR)',$v('title_ar'),'text',false,180);area($p.'[description]','Description (EN)',$v('description'),1000);area($p.'[description_ar]','Description (AR)',$v('description_ar'),1000);break;
 case 'skills':field($p.'[category]','Category (EN)',$v('category'),'text',true,80);field($p.'[title_ar]','Category (AR)',$v('title_ar'),'text',false,80);area($p.'[items]','Technologies (comma or new line)',implode("\n",$v('items',[])),2500);break;
 case 'certificates':field($p.'[title]','Certificate / course (EN)',$v('title'),'text',true,180);field($p.'[title_ar]','Certificate / course (AR)',$v('title_ar'),'text',false,180);field($p.'[issuer]','Issuer (EN)',$v('issuer'),'text',true,180);field($p.'[issuer_ar]','Issuer (AR)',$v('issuer_ar'),'text',false,180);field($p.'[year]','Year',$v('year'),'text',false,20);field($p.'[url]','Credential URL',$v('url'),'url',false,1000);break;
 }
 echo '</div></article>';
}
