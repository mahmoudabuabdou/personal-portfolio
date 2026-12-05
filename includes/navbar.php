<a class="skip-link" href="#main-content"><?= et('Skip to content') ?></a>
<header class="site-header">
<nav class="container nav" aria-label="<?= et('Main navigation') ?>">
    <a class="brand" href="<?= e(home_section('home')) ?>"><span class="brand-mark"><?= icon('code') ?></span><span><?= et('Mahmoud') ?><b>.</b><small>PORTFOLIO</small></span></a>
    <div class="nav-menu" id="nav-menu">
        <?php foreach (['home'=>'Home','about'=>'About','services'=>'Services','skills'=>'Skills','projects'=>'Projects','certificates'=>'Certificates','contact'=>'Contact'] as $id=>$label): ?>
        <a href="<?= e($page === 'home' ? '#'.$id : home_section($id)) ?>"<?= ($page === 'home' && $id === 'home') ? ' aria-current="location"' : '' ?>><?= et($label) ?></a>
        <?php endforeach; ?>
    </div>
    <div class="nav-actions">
        <?php $lang_path = $page === 'project' ? 'project.php' : 'index.php'; $lang_params = ['lang' => $lang === 'ar' ? 'en' : 'ar']; if ($page === 'project') $lang_params['slug'] = $slug; ?>
        <a class="icon-button language-button" href="<?= e(page_url($lang_path, $lang_params)) ?>" lang="<?= $lang === 'ar' ? 'en' : 'ar' ?>" hreflang="<?= $lang === 'ar' ? 'en' : 'ar' ?>" aria-label="<?= et('Switch language') ?>"><?= $lang === 'ar' ? 'EN' : '&#1593;&#1585;&#1576;&#1610;' ?></a>
        <button type="button" class="icon-button theme-toggle" id="theme-toggle" aria-label="<?= et('Toggle color theme') ?>" title="<?= et('Toggle color theme') ?>"><?= icon('sun','sun-icon') ?><?= icon('moon','moon-icon') ?></button>
        <?php if ($cv): ?><a class="btn btn-primary nav-cv" href="<?= e($cv) ?>" download><?= icon('download') ?> CV</a><?php endif; ?>
        <button class="icon-button menu-toggle" id="menu-toggle" type="button" aria-controls="nav-menu" aria-expanded="false" aria-label="<?= et('Open menu') ?>" data-open-label="<?= et('Open menu') ?>" data-close-label="<?= et('Close menu') ?>"><?= icon('menu','menu-icon') ?><?= icon('close','close-icon') ?></button>
    </div>
</nav>
</header>
