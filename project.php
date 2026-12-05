<?php
require __DIR__ . '/includes/bootstrap.php';
$slug = isset($_GET['slug']) && is_string($_GET['slug']) ? $_GET['slug'] : '';
if (!isset($projects[$slug])) { require __DIR__ . '/404.php'; exit; }
$project = $projects[$slug];
$page = 'project';
record_visit();
$page_title = project_text($project,'title') . ' | ' . t('Mahmoud Abu Abdo');
$page_description = project_text($project,'description');
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main id="main-content" class="detail-page"><div class="container">
<a class="text-link back-link" href="<?= e(home_section('projects')) ?>"><?= icon('arrow','back-arrow') ?><?= et('Back to projects') ?></a>
<div class="detail-grid"><div><span class="eyebrow"><?= et('Project details') ?></span><h1><?= e(project_text($project,'title')) ?></h1><p class="detail-description"><?= e(project_text($project,'description')) ?></p><div class="tech-tags"><?php foreach ($project['tech'] as $tech): ?><span dir="ltr"><?= e($tech) ?></span><?php endforeach; ?></div><h2><?= et('Project features') ?></h2><ul class="feature-list"><?php foreach ($project['features'] as $i=>$feature): ?><li><?= icon('check') ?><?= e(project_feature($project,$i,$feature)) ?></li><?php endforeach; ?></ul><div class="actions"><?php foreach (['live'=>'Live demo','github'=>'Source code'] as $key=>$label): if ($url = external_url($project[$key])): ?><a class="btn btn-primary" href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer"><?= et($label) ?><?= icon('external') ?></a><?php endif; endforeach; ?></div><?php if(!$project['live']&&!$project['github']): ?><p class="subtle-note"><?= et('More project details and verified links will be added when available.') ?></p><?php endif; ?></div><div class="detail-visual"><?php project_visual($project); ?></div></div>
</div></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
