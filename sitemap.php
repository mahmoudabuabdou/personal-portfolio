<?php
require __DIR__.'/includes/bootstrap.php';
if(!$site_url){http_response_code(404);header('Content-Type: text/plain; charset=utf-8');exit('Configure the public site URL in Profile & settings first.');}
header('Content-Type: application/xml; charset=utf-8');
function xml($s){return htmlspecialchars($s,ENT_XML1|ENT_QUOTES,'UTF-8');}
$base=rtrim($site_url,'/').'/';echo '<?xml version="1.0" encoding="UTF-8"?>';echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach(['en','ar'] as $l){echo '<url><loc>'.xml($base.'index.php?lang='.$l).'</loc></url>';foreach(array_keys($projects) as $slug)echo '<url><loc>'.xml($base.'project.php?'.http_build_query(['lang'=>$l,'slug'=>$slug])).'</loc></url>';}
echo '</urlset>';
