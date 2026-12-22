<?php
require __DIR__ . '/inc/functions.php';
$keys = array_keys(SERVICES);
$page = [
    'title'  => t('Hospital Services in Rajahmundry | Cardiology, Neuro, Ortho, Gynec'),
    'desc'   => t('Departments at Sri Sai Rama Hospital, Rajahmundry: general medicine, cardiology, neurology, orthopedics, pulmonology, gynecology, diagnostics and 24/7 emergency.'),
    'path'   => '/services/',
    'crumbs' => [[t('Services'), '/services/']],
    'h1'     => t('Our Medical Services in Rajahmundry'),
    'lead'   => t('Reliable, affordable specialist care for Rajahmundry and East Godavari.'),
    'schema' => [[
        '@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => t('Departments at Sri Sai Rama Hospital'),
        'itemListElement' => array_map(fn($k, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => t(SERVICES[$k]['name']), 'url' => abs_url(url("/services/$k/"))],
                                       $keys, array_keys($keys)),
    ]],
];
require __DIR__ . '/inc/header.php';
?>
<section class="section">
  <div class="wrap"><?php services_grid(); ?></div>
</section>

<section class="section alt">
  <div class="wrap">
    <div class="section-head">
      <div><p class="eyebrow"><?= et('Health checkup packages') ?></p><h2><?= et('Affordable health checkups in Rajahmundry') ?></h2></div>
      <a class="btn-link" href="<?= url('/health-packages/') ?>"><?= et('Compare packages') ?> <?= icon('arrow') ?></a>
    </div>
    <?php packages_grid(); ?>
  </div>
</section>

<?php reviews_block(); ?>
<?php require __DIR__ . '/inc/footer.php';
