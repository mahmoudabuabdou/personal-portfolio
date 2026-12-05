<?php
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function t($key) {
    global $lang, $translations, $copy, $profile;
    if ($key === 'Mahmoud Abu Abdo') return $lang === 'ar' ? ($profile['name_ar'] ?: ($translations[$key] ?? $profile['name_en'])) : $profile['name_en'];
    if ($key === 'Mahmoud') return explode(' ',t('Mahmoud Abu Abdo'))[0];
    if(isset($copy[$lang][$key])) return $copy[$lang][$key];
    return $lang === 'ar' ? ($translations[$key] ?? $key) : $key;
}
function et($key) { return e(t($key)); }
function page_url($page = 'index.php', $params = []) {
    global $lang;
    return $page . '?' . http_build_query(array_merge(['lang' => $lang], $params), '', '&', PHP_QUERY_RFC3986);
}
function home_section($section) { return page_url() . '#' . $section; }
function external_url($url) {
    return is_string($url) && filter_var($url, FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), ['http','https'], true) ? $url : '';
}
function local_asset($path) {
    if (!is_string($path) || !preg_match('~^assets/[a-zA-Z0-9_./-]+$~D', $path) || strpos($path, '..') !== false) return '';
    return is_file(__DIR__ . '/../' . $path) ? $path : '';
}
function icon($name, $class = '') {
    $paths = [
        'code'=>'<path d="m8 6-6 6 6 6m8-12 6 6-6 6m-3-16-2 20"/>',
        'cart'=>'<path d="M2 3h3l2.5 12h12L22 6H6"/><circle cx="9" cy="20" r="1"/><circle cx="19" cy="20" r="1"/>',
        'layout'=>'<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 9v12"/>',
        'phone'=>'<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
        'zap'=>'<path d="m13 2-9 12h7l-1 8 10-12h-7l1-8Z"/>',
        'shield'=>'<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/>',
        'globe'=>'<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c5 5 5 13 0 18-5-5-5-13 0-18Z"/>',
        'arrow'=>'<path d="M4 12h15m-6-6 6 6-6 6"/>',
        'external'=>'<path d="M13 5h6v6m0-6-9 9m8-1v6H5V6h6"/>',
        'download'=>'<path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"/>',
        'mail'=>'<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/>',
        'pin'=>'<path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2"/>',
        'moon'=>'<path d="M20 15a8.5 8.5 0 0 1-11-11 9 9 0 1 0 11 11Z"/>',
        'sun'=>'<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l2 2m10 10 2 2M19 5l-2 2M7 17l-2 2"/>',
        'menu'=>'<path d="M4 6h16M4 12h16M4 18h16"/>',
        'close'=>'<path d="m6 6 12 12M18 6 6 18"/>',
        'check'=>'<path d="m5 12 4 4L19 6"/>',
        'award'=>'<circle cx="12" cy="8" r="5"/><path d="m8 12-2 9 6-3 6 3-2-9"/>',
        'message'=>'<path d="M20 11a8 8 0 0 1-8 8H5l1-4a8 8 0 1 1 14-4Z"/><path d="M9 11h6"/>',
        'up'=>'<path d="M12 20V4m-6 6 6-6 6 6"/>',
    ];
    return '<svg class="'.e($class).'" aria-hidden="true" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">'.($paths[$name] ?? $paths['code']).'</svg>';
}
function section_heading($eyebrow, $title, $description) {
    echo '<header class="section-heading reveal"><span class="eyebrow">'.et($eyebrow).'</span><h2>'.et($title).'</h2><p>'.et($description).'</p></header>';
}
function project_visual($project) {
    $image = local_asset($project['image'] ?? '');
    if ($image) {
        echo '<div class="project-art"><img src="'.e($image).'" alt="'.e(project_text($project,'title')).'" loading="lazy" decoding="async"></div>';
        return;
    }
    $theme = in_array($project['theme'], ['blue','teal','purple'], true) ? $project['theme'] : 'blue';
    echo '<div class="project-art project-art--'.e($theme).'"><div class="art-window" aria-hidden="true"><div class="art-bar"><i></i><i></i><i></i></div><div class="art-body">'.icon($project['icon']).'<span></span><span></span><div class="art-tiles"><b></b><b></b><b></b></div></div></div><small>'.et('Illustrative preview').'</small></div>';
}

function project_text($p,$key) {global $lang;return $lang==='ar'&&!empty($p[$key.'_ar'])?$p[$key.'_ar']:t($p[$key]);}
function project_feature($p,$index,$feature){global $lang;return $lang==='ar'&&!empty($p['features_ar'][$index])?$p['features_ar'][$index]:t($feature);}
function service_text($s,$i){global $lang;return $lang==='ar'&&!empty($s[$i+2])?$s[$i+2]:t($s[$i]);}

function skill_items($group){return isset($group['items'])?$group['items']:$group;}
function skill_title($category,$group){global $lang;return $lang==='ar'&&!empty($group['title_ar'])?$group['title_ar']:t($category);}
