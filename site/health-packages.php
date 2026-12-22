<?php
require __DIR__ . '/inc/functions.php';
$page = [
    'title'  => t('Health Checkup Packages in Rajahmundry | From ₹999 | Sri Sai Rama'),
    'desc'   => t('Full body checkup, cardiac checkup and basic health checkup packages in Rajahmundry from ₹999 at Sri Sai Rama Hospital. Book on WhatsApp.'),
    'path'   => '/health-packages/',
    'crumbs' => [[t('Health Packages'), '/health-packages/']],
    'h1'     => t('Health Checkup Packages in Rajahmundry'),
    'lead'   => t('Affordable, transparent packages — early detection keeps you healthy.'),
    'schema' => array_map(fn($p) => ['@context' => 'https://schema.org', '@type' => 'Offer', 'name' => t($p['name']), 'price' => $p['price'],
        'priceCurrency' => 'INR', 'description' => implode(', ', array_map('t', $p['items'])), 'seller' => ['@id' => SITE_URL . '/#hospital'],
        'url' => abs_url(url('/health-packages/'))], PACKAGES),
];
require __DIR__ . '/inc/header.php';
?>
<section class="section">
  <div class="wrap"><?php packages_grid(); ?></div>
</section>

<section class="section alt">
  <div class="wrap narrow panel">
    <h2><?= et('Before your checkup') ?></h2>
    <ul class="ticks">
      <li><?= icon('check') ?><?= et('Fast for 10–12 hours before sugar and cholesterol tests. Water is allowed.') ?></li>
      <li><?= icon('check') ?><?= et('Bring previous reports and a list of current medicines.') ?></li>
      <li><?= icon('check') ?><?= et('Most reports are ready the same day; your doctor explains them in person.') ?></li>
    </ul>
    <p><?= et('Questions about tests? See') ?> <a href="<?= url('/services/diagnostics/') ?>"><?= et('Diagnostics & Laboratory') ?></a> · <a href="<?= url('/services/cardiology/') ?>"><?= et('Cardiology') ?></a></p>
  </div>
</section>

<?php reviews_block(); ?>
<?php require __DIR__ . '/inc/footer.php';
