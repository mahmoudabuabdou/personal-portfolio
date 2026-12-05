<section class="section" id="about">
<div class="container about-grid">
    <div class="about-main reveal"><span class="eyebrow"><?= et('01 / About me') ?></span><h2><?= et('Developer with a focus on quality.') ?></h2><p><?= et('I am a Full Stack Web Developer from Khan Younis, Palestine, building modern, responsive web applications using PHP, MySQL and JavaScript.') ?></p><p><?= et('I focus on clean code, user experience and secure, scalable solutions that meet clients\' needs.') ?></p>
    <div class="actions"><?php if ($cv): ?><a class="btn btn-primary" href="<?= e($cv) ?>" download><?= icon('download') ?><?= et('Download CV') ?></a><?php else: ?><span class="subtle-note"><?= icon('download') ?><?= et('CV will be added soon') ?></span><?php endif; ?><a href="#contact" class="text-link"><?= et('Contact me') ?><?= icon('arrow','direction-arrow') ?></a></div></div>
    <div class="about-bento">
        <article class="mini-card reveal"><span class="feature-icon"><?= icon('layout') ?></span><h3><?= et('Clean interfaces') ?></h3><p><?= et('Responsive layouts with usability in mind.') ?></p></article>
        <article class="mini-card reveal"><span class="feature-icon"><?= icon('code') ?></span><h3><?= et('Reliable backend') ?></h3><p><?= et('Structured code and database-driven applications.') ?></p></article>
        <article class="mini-card mini-wide reveal"><span class="feature-icon"><?= icon('shield') ?></span><div><h3><?= et('Security & performance') ?></h3><p><?= et('Attention to speed, maintainability and secure development practices.') ?></p></div></article>
    </div>
</div>
</section>
