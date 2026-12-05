<?php
require __DIR__.'/includes/bootstrap.php';header('Content-Type: text/plain; charset=utf-8');
$path=$site_url?rtrim(parse_url($site_url,PHP_URL_PATH)??'','/'):'';
echo "User-agent: *\nDisallow: $path/admin/\nDisallow: $path/database/\nDisallow: $path/data/\nDisallow: $path/includes/\nDisallow: $path/api/\n";if($site_url)echo 'Sitemap: '.rtrim($site_url,'/')."/sitemap.xml\n";
