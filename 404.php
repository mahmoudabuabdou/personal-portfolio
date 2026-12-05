<?php
require_once __DIR__ . '/includes/bootstrap.php';
http_response_code(404);
$page = 'error';
$page_title = t('Page not found') . ' | ' . t('Mahmoud Abu Abdo');
$page_description = t('The requested page could not be found.');
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main id="main-content" class="error-page"><div class="container"><span class="error-number" aria-hidden="true">404</span><h1><?= et('Page not found') ?></h1><p><?= et('The requested page could not be found.') ?></p><a class="btn btn-primary" href="<?= e(home_section('home')) ?>"><?= et('Back to home') ?><?= icon('arrow','direction-arrow') ?></a></div></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
