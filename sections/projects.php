<section class="section section-alt" id="projects"><div class="container">
<?php section_heading('04 / Selected work','Featured projects','Explore the web development projects in my portfolio.'); ?>
<div class="project-filters" id="project-filters" aria-label="<?= et('Filter projects by technology') ?>" hidden>
<?php $technologies = []; foreach ($projects as $project) $technologies = array_merge($technologies,$project['tech']); $technologies = array_unique($technologies); ?>
<button type="button" class="filter-button" data-filter="all" aria-pressed="true"><?= et('All projects') ?></button>
<?php foreach ($technologies as $technology): ?><button type="button" class="filter-button" data-filter="<?= e($technology) ?>" aria-pressed="false" dir="ltr"><?= e($technology) ?></button><?php endforeach; ?>
</div>
<p id="filter-status" class="sr-only" aria-live="polite" data-label="<?= et('Projects shown:') ?>"></p>
<div class="projects-grid" id="projects-grid">
<?php foreach ($projects as $key=>$project): ?>
<article class="project-card reveal" data-tech="<?= e(implode('|',$project['tech'])) ?>">
    <?php project_visual($project); ?>
    <div class="project-content"><h3><?= e(project_text($project,'title')) ?></h3><p><?= e(project_text($project,'description')) ?></p><div class="tech-tags"><?php foreach ($project['tech'] as $tech): ?><span dir="ltr"><?= e($tech) ?></span><?php endforeach; ?></div><a class="text-link project-link" href="<?= e(page_url('project.php',['slug'=>$key])) ?>"><?= et('Project details') ?><?= icon('arrow','direction-arrow') ?></a></div>
</article>
<?php endforeach; ?>
</div></div></section>
