<?php
require __DIR__ . '/includes/bootstrap.php';
$page = 'home';
record_visit();
$page_title = t('Mahmoud Abu Abdo') . ' | ' . t('Full Stack Web Developer');
$page_description = t('Portfolio of Mahmoud Abu Abdo, Full Stack Web Developer working with PHP, Laravel, JavaScript and MySQL.');
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main id="main-content">
<?php foreach (['hero','about','services','skills','projects','certificates','contact'] as $section) require __DIR__ . '/sections/' . $section . '.php'; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
