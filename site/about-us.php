<?php
require __DIR__ . '/inc/functions.php';
$page = [
    'title'  => t('About Sri Sai Rama Hospital | NABH Hospital in Rajahmundry'),
    'desc'   => t('Sri Sai Rama Hospital is a NABH accredited multispeciality hospital in Rajahmundry, East Godavari, known for ethical, affordable care and 24/7 emergency services.'),
    'path'   => '/about-us/',
    'crumbs' => [[t('About Us'), '/about-us/']],
    'h1'     => t('About Sri Sai Rama Hospital, Rajahmundry'),
    'lead'   => t('Advanced care with a personal touch — for every family in East Godavari.'),
    'schema' => [['@context' => 'https://schema.org', '@type' => 'AboutPage', 'url' => abs_url(url('/about-us/')), 'mainEntity' => ['@id' => SITE_URL . '/#hospital']]],
];
require __DIR__ . '/inc/header.php';
$tiles = [
    ['shield', 'Quality of care', 'NABH accredited processes for patient safety, with ethical practice at every step.', null],
    ['emergency-care', '24×7 emergency', 'Round-the-clock emergency and critical care for accidents, chest pain, stroke and more.', '/services/emergency-care/'],
    ['diagnostics', 'Modern diagnostics', 'In-house laboratory and ECG for accurate, timely results.', '/services/diagnostics/'],
    ['video', 'Telehealth', 'Teleconsultation and remote monitoring — secure care from home.', null],
    ['calendar', 'Easy appointments', 'Book by phone, WhatsApp or online and get quick confirmation.', '/contact-us/'],
    ['rupee', 'Affordable packages', 'Transparent health checkup packages for every family.', '/health-packages/'],
];
?>
<section class="section">
  <div class="wrap split">
    <div><?= img('doctor-portrait', t('Doctor at Sri Sai Rama Hospital Rajahmundry'), '(min-width: 960px) 45vw, 100vw', false, 'rounded') ?></div>
    <div>
      <p class="eyebrow"><?= et('Who we are') ?></p>
      <h2><?= et('A trusted multispeciality hospital in Rajahmundry') ?></h2>
      <p><?= et('Our specialists provide a full range of treatments — from primary care to advanced procedures — for faster recovery and better outcomes. Our commitment to quality care has made us a trusted choice for families across Rajahmundry and East Godavari.') ?></p>
      <p><?= et('Our vision is clinical excellence: comprehensive, holistic, world-class healthcare delivered with integrity, compassion and continuous innovation.') ?></p>
      <div class="trust-in trust-mini">
        <div><strong><?= STATS['years'] ?>+</strong><span><?= et('Years of care') ?></span></div>
        <div><strong><?= number_format(STATS['patients']) ?>+</strong><span><?= et('Patients every month') ?></span></div>
        <div><strong><?= STATS['insurers'] ?>+</strong><span><?= et('Insurance partners') ?></span></div>
      </div>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="wrap">
    <h2><?= et('Why patients choose us') ?></h2>
    <div class="tiles">
      <?php foreach ($tiles as [$ic, $h, $p, $link]): ?>
        <div class="tile"><span class="tile-ic"><?= icon($ic) ?></span><h3><?= et($h) ?></h3><p><?= et($p) ?><?php if ($link): ?> <a href="<?= url($link) ?>"><?= et('Learn more') ?></a><?php endif; ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap"><h2><?= et('Our departments') ?></h2><?php services_grid(); ?></div>
</section>

<?php reviews_block(); ?>
<?php require __DIR__ . '/inc/footer.php';
