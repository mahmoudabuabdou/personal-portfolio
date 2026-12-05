<section class="section" id="skills"><div class="container">
<?php section_heading('03 / Skills','Technologies I work with','A toolkit for building complete, responsive web applications.'); ?>
<div class="skills-grid">
<?php foreach ($skills as $category=>$items): ?>
<article class="skill-group reveal"><div class="skill-heading"><span class="feature-icon"><?= icon($category === 'Frontend' ? 'layout' : ($category === 'Backend' ? 'code' : 'shield')) ?></span><h3><?= e(skill_title($category,$items)) ?></h3></div><div class="skill-list"><?php foreach (skill_items($items) as $item): ?><span class="skill-chip" dir="ltr"><b class="tech-symbol"><?= e(['HTML5'=>'H5','CSS3'=>'CSS','JavaScript'=>'JS','Bootstrap'=>'B','PHP'=>'PHP','Laravel'=>'L','MySQL'=>'SQL'][$item] ?? '') ?></b><?= e($item) ?></span><?php endforeach; ?></div></article>
<?php endforeach; ?>
</div></div></section>
