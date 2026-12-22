<?php
require __DIR__ . '/inc/functions.php';
$slug = $_GET['slug'] ?? '';
if (!isset(SERVICES[$slug])) { http_response_code(404); require __DIR__ . '/404.php'; exit; }
$s = SERVICES[$slug];
$path = "/services/$slug/";
$name = t($s['name']);
$page = [
    'title'  => t($s['title']),
    'desc'   => t($s['desc']),
    'path'   => $path,
    'crumbs' => [[t('Services'), '/services/'], [$name, $path]],
    'h1'     => t('{service} in Rajahmundry', ['{service}' => $name]),
    'lead'   => t($s['short']),
    'schema' => [
        ['@context' => 'https://schema.org', '@type' => 'MedicalWebPage', 'name' => t($s['title']), 'url' => abs_url(url($path)),
         'inLanguage' => LANGS[lang()]['html'], 'about' => ['@type' => 'MedicalSpecialty', 'name' => $s['name']], 'audience' => 'Patient',
         'publisher' => ['@id' => SITE_URL . '/#hospital'], 'lastReviewed' => date('Y-m-d', filemtime(__DIR__ . '/config.php'))],
        faq_schema($s['faq']),
    ],
];
require __DIR__ . '/inc/header.php';
?>
<section class="section">
  <div class="wrap split">
    <div>
      <?php if ($s['img']): ?>
        <?= img($s['img'], t('{service} at Sri Sai Rama Hospital, Rajahmundry', ['{service}' => $name]), '(min-width: 960px) 45vw, 100vw', false, 'rounded') ?>
      <?php else: ?>
        <div class="icon-hero"><?= icon($slug) ?></div>
      <?php endif; ?>
    </div>
    <div>
      <p class="eyebrow"><?= et('About the department') ?></p>
      <h2><?= e(t('Our {service} department', ['{service}' => $name])) ?></h2>
      <p><?= et($s['intro']) ?></p>
      <div class="hero-actions">
        <a class="btn btn-accent" href="#appointment"><?= icon('calendar') ?><?= et('Book Appointment') ?></a>
        <a class="btn btn-wa" href="<?= e(wa_link(t('Hello, I need an appointment for {service}.', ['{service}' => $name]))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?>WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="wrap two-col">
    <div class="panel">
      <h2><?= et('Conditions we treat') ?></h2>
      <ul class="ticks"><?php foreach ($s['conditions'] as $c): ?><li><?= icon('check') ?><?= et($c) ?></li><?php endforeach; ?></ul>
    </div>
    <div class="panel">
      <h2><?= et('How we care for you') ?></h2>
      <ul class="ticks"><?php foreach ($s['care'] as $c): ?><li><?= icon('check') ?><?= et($c) ?></li><?php endforeach; ?></ul>
      <p class="muted"><?= et('Need a test first? See our') ?> <a href="<?= url('/services/diagnostics/') ?>"><?= et('Diagnostics & Laboratory') ?></a> · <a href="<?= url('/health-packages/') ?>"><?= et('Health Packages') ?></a></p>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap narrow">
    <h2><?= e(t('{service} — common questions', ['{service}' => $name])) ?></h2>
    <?php faq_list($s['faq']); ?>
    <p class="muted"><?= et('Patients visit us from') ?> <?= e(implode(', ', array_map('t', array_slice(AREAS, 0, 8)))) ?> <?= et('and across East Godavari.') ?></p>
  </div>
</section>

<section class="section alt">
  <div class="wrap split split-top">
    <div>
      <p class="eyebrow"><?= et('Book an appointment') ?></p>
      <h2><?= e(t('Book a {service} appointment', ['{service}' => $name])) ?></h2>
      <?php steps(); ?>
      <p><?= et('Meet') ?> <a href="<?= url('/doctors/') ?>"><?= et('our doctors') ?></a> · <a href="<?= url('/faqs/') ?>"><?= et('FAQs') ?></a></p>
    </div>
    <?php appointment_form($slug); ?>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2><?= et('Related services') ?></h2>
    <?php services_grid(null, $s['related']); ?>
  </div>
</section>

<?php require __DIR__ . '/inc/footer.php';
