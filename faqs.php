<?php
require __DIR__ . '/inc/functions.php';
$all = FAQS;
foreach (SERVICES as $s) $all = array_merge($all, $s['faq']);
$page = [
    'title'  => t('FAQs | Sri Sai Rama Hospital Rajahmundry — Timings, Insurance, Booking'),
    'desc'   => t('Answers about Sri Sai Rama Hospital, Rajahmundry: OPD timings, 24/7 emergency, insurance, appointments, health checkups and treatments.'),
    'path'   => '/faqs/',
    'crumbs' => [[t('FAQs'), '/faqs/']],
    'h1'     => t('Frequently Asked Questions'),
    'schema' => [faq_schema($all)],
];
require __DIR__ . '/inc/header.php';
?>
<section class="section">
  <div class="wrap narrow">
    <h2><?= et('About the hospital') ?></h2>
    <?php faq_list(FAQS); ?>
    <?php foreach (SERVICES as $slug => $s): ?>
      <h2 class="faq-h"><a href="<?= url("/services/$slug/") ?>"><?= icon($slug) ?><?= et($s['name']) ?></a></h2>
      <?php faq_list($s['faq']); ?>
    <?php endforeach; ?>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php';
