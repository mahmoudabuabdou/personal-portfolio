<section class="hero" id="home"><div class="hero-orbit" aria-hidden="true"><i></i><i></i><i></i></div>
<div class="container hero-grid">
    <div class="hero-copy">
        <span class="status-label"><i></i><?= et('Full Stack Web Developer') ?></span>
        <h1><?= et('Hi, I am') ?><br><span><?= et('Mahmoud Abu Abdo') ?><b>.</b></span></h1>
        <p class="hero-lead"><?= et('I build digital experiences that work.') ?></p>
        <p class="hero-description"><?= et('I build modern, fast, secure and scalable web applications using PHP, Laravel, JavaScript and MySQL.') ?></p>
        <div class="actions">
            <a href="#projects" class="btn btn-primary"><?= et('View projects') ?><?= icon('arrow','direction-arrow') ?></a>
            <a href="#contact" class="btn btn-secondary"><?= et('Get in touch') ?></a>
        </div>
        <div class="hero-meta"><span><?= icon('pin') ?><?= et('Khan Younis, Palestine') ?></span><span><?= icon('code') ?><?= et('Frontend & backend') ?></span></div>
    </div>
    <div class="hero-visual">
        <div class="portrait-frame"><div class="portrait-inner"><img src="<?= e($photo) ?>" alt="<?= et('Mahmoud Abu Abdo') ?>" width="1100" height="1349" fetchpriority="high"></div><span class="portrait-caption"><span class="portrait-caption-mark"><?= icon('code') ?></span><span><strong><?= et('Web developer') ?></strong><small><?= et('Building for the web') ?></small></span></span></div>
        <div class="code-note" dir="ltr"><span class="code-dot"></span><span><b>const</b> stack =</span><span>['PHP', 'JS', 'MySQL'];</span></div>
    </div>
</div>
<div class="container stack-strip"><span><?= et('My technology stack') ?></span><div><?php $stack=[];foreach($skills as $group)$stack=array_merge($stack,skill_items($group));foreach(array_slice(array_unique($stack),0,8) as $tech): ?><b dir="ltr"><?= e($tech) ?></b><?php endforeach; ?></div></div>
</section>
