<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_description) ?>">
<meta name="author" content="<?= et('Mahmoud Abu Abdo') ?>">
<meta name="theme-color" content="#0b111e">
<meta property="og:title" content="<?= e($page_title) ?>">
<meta property="og:description" content="<?= e($page_description) ?>">
<meta property="og:type" content="website">
<?php if ($page === 'error'): ?><meta name="robots" content="noindex"><?php endif; ?>
<?php if ($site_url && $page !== 'error'): ?>
<?php $canonical_path = $page === 'project' ? 'project.php' : 'index.php'; $canonical_params = $page === 'project' ? ['slug' => $slug] : []; ?>
<link rel="canonical" href="<?= e(rtrim($site_url, '/') . '/' . page_url($canonical_path, $canonical_params)) ?>">
<meta property="og:url" content="<?= e(rtrim($site_url, '/') . '/' . page_url($canonical_path, $canonical_params)) ?>">
<?php foreach (['en','ar'] as $alternate): ?>
<link rel="alternate" hreflang="<?= e($alternate) ?>" href="<?= e(rtrim($site_url, '/') . '/' . $canonical_path . '?' . http_build_query(array_merge(['lang'=>$alternate], $canonical_params))) ?>">
<?php endforeach; ?>
<?php endif; ?>
<link rel="icon" href="assets/icons/favicon.svg" type="image/svg+xml">
