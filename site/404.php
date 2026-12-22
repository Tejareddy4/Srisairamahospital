<?php
require_once __DIR__ . '/inc/functions.php';
http_response_code(404);
$page = [
    'title'   => t('Page not found') . ' | ' . t('Sri Sai Rama Hospital'),
    'desc'    => t('The page you are looking for was not found.'),
    'path'    => '/404/',
    'noindex' => true,
    'crumbs'  => [[t('Page not found'), '/404/']],
    'lead'    => t('The page may have moved. Try one of these instead.'),
];
require __DIR__ . '/inc/header.php';
?>
<section class="section">
  <div class="wrap">
    <p class="center"><a class="btn btn-primary" href="<?= url('/') ?>"><?= et('Go to home') ?></a> <a class="btn btn-outline" href="<?= url('/contact-us/') ?>"><?= et('Contact Us') ?></a></p>
    <?php services_grid(); ?>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php';
