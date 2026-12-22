<?php
require __DIR__ . '/inc/functions.php';
$page = [
    'title'  => t('Contact & Book Appointment | Sri Sai Rama Hospital Rajahmundry'),
    'desc'   => t('Contact Sri Sai Rama Hospital, A.V. Apparao Road, Rajahmundry. Call {phone} or WhatsApp to book an appointment. 24/7 emergency care.'),
    'path'   => '/contact-us/',
    'crumbs' => [[t('Contact Us'), '/contact-us/']],
    'h1'     => t('Contact Sri Sai Rama Hospital'),
    'lead'   => t('Multispeciality & 24×7 emergency care in Rajahmundry. We are here for appointments, emergencies and questions.'),
    'schema' => [['@context' => 'https://schema.org', '@type' => 'ContactPage', 'url' => abs_url(url('/contact-us/')), 'mainEntity' => ['@id' => SITE_URL . '/#hospital']]],
];
require __DIR__ . '/inc/header.php';
?>
<section class="section">
  <div class="wrap contact-tiles">
    <a class="ctile ctile-red" href="tel:<?= PHONE_RAW ?>"><?= icon('phone') ?><strong><?= et('Call') ?></strong><span><?= PHONE ?></span><small><?= et('24×7 emergency line') ?></small></a>
    <a class="ctile ctile-green" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?><strong>WhatsApp</strong><span><?= et('Chat with us') ?></span><small><?= et('Appointments & queries') ?></small></a>
    <a class="ctile" href="mailto:<?= EMAIL ?>"><?= icon('mail') ?><strong><?= et('Email') ?></strong><span><?= EMAIL ?></span><small><?= et('Reports & general queries') ?></small></a>
    <a class="ctile" href="<?= MAP_LINK ?>" target="_blank" rel="noopener"><?= icon('pin') ?><strong><?= et('Visit') ?></strong><span><?= e(ADDRESS['street']) ?>, <?= e(ADDRESS['city']) ?></span><small><?= et('Get directions') ?></small></a>
  </div>
</section>

<section class="section alt">
  <div class="wrap split split-top">
    <div>
      <p class="eyebrow"><?= et('Book an appointment') ?></p>
      <h2><?= et('Book in 3 simple steps') ?></h2>
      <?php steps(); ?>
      <ul class="hours"><?php foreach (HOURS_TEXT as $h): ?><li><?= icon('clock') ?><?= et($h) ?></li><?php endforeach; ?></ul>
    </div>
    <?php appointment_form(); ?>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2><?= et('Find us in Rajahmundry') ?></h2>
    <div class="map"><iframe src="<?= MAP_EMBED ?>" title="<?= et('Map to Sri Sai Rama Hospital, Rajahmundry') ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
    <p class="muted"><?= et('Easy to reach from') ?> <?= e(implode(', ', array_map('t', AREAS))) ?>.</p>
  </div>
</section>

<?php require __DIR__ . '/inc/footer.php';
