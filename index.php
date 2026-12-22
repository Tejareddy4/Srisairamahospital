<?php
require __DIR__ . '/inc/functions.php';
$page = [
    'title'  => t('Best Multispeciality Hospital in Rajahmundry | Sri Sai Rama Hospital'),
    'desc'   => t('NABH accredited multispeciality hospital in Rajahmundry, East Godavari with 24/7 emergency, cardiology, neurology, orthopedics, gynecology & diagnostics. Call {phone}.'),
    'path'   => '/',
    'schema' => [faq_schema(array_slice(FAQS, 0, 4))],
];
require __DIR__ . '/inc/header.php';
$doc = DOCTORS[0];
?>
<section class="hero">
  <div class="wrap hero-in">
    <div class="hero-copy">
      <p class="pill"><span class="dot" aria-hidden="true"></span><?= et('Open 24×7 · NABH Accredited') ?></p>
      <h1><?= et('Best Multispeciality Hospital in Rajahmundry') ?></h1>
      <p class="lead"><?= et('Trusted care for families across Rajahmundry and East Godavari — experienced doctors, modern diagnostics and round-the-clock emergency care under one roof.') ?></p>
      <div class="hero-actions">
        <a class="btn btn-accent" href="<?= url('/contact-us/') ?>#appointment"><?= icon('calendar') ?><?= et('Book Appointment') ?></a>
        <a class="btn btn-outline" href="tel:<?= PHONE_RAW ?>"><?= icon('phone') ?><?= et('Call Now') ?></a>
      </div>
    </div>
    <div class="hero-media">
      <div class="hero-blob"></div>
      <?= img($doc['img'], t($doc['name']) . ' — ' . t('General Physician in Rajahmundry'), '(min-width: 960px) 36vw, 70vw', false) ?>
      <div class="float-card fc-1"><?= icon('shield') ?><span><strong>NABH</strong><small><?= et('Accredited') ?></small></span></div>
      <div class="float-card fc-2"><?= icon('doctor') ?><span><strong><?= et('Dr. Rajasekhar Reddy') ?></strong><small>MBBS, MD</small></span></div>
    </div>
  </div>
  <div class="wrap"><?php quick_actions(); ?></div>
</section>

<section class="trust">
  <div class="wrap trust-in">
    <div><strong><?= STATS['years'] ?>+</strong><span><?= et('Years of care') ?></span></div>
    <div><strong><?= number_format(STATS['patients']) ?>+</strong><span><?= et('Patients every month') ?></span></div>
    <div><strong><?= STATS['insurers'] ?>+</strong><span><?= et('Insurance partners') ?></span></div>
    <div><strong>24×7</strong><span><?= et('Emergency care') ?></span></div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head">
      <div>
        <p class="eyebrow"><?= et('Our departments') ?></p>
        <h2><?= et('Specialist care in Rajahmundry') ?></h2>
      </div>
      <a class="btn-link" href="<?= url('/services/') ?>"><?= et('All services') ?> <?= icon('arrow') ?></a>
    </div>
    <?php services_grid(); ?>
  </div>
</section>

<section class="section alt">
  <div class="wrap split">
    <div><?php brand_panel(); ?></div>
    <div>
      <p class="eyebrow"><?= et('Why Sri Sai Rama Hospital') ?></p>
      <h2><?= et('Advanced care. Personal touch.') ?></h2>
      <p><?= et('Our specialists provide a full range of treatments — from primary care to advanced procedures — for faster recovery and better outcomes. That is why families across Rajahmundry trust us.') ?></p>
      <ul class="features">
        <li><?= icon('emergency-care') ?><div><strong><?= et('24×7 Emergency & Critical Care') ?></strong><p><?= et('Accidents, chest pain, stroke — help any time.') ?> <a href="<?= url('/services/emergency-care/') ?>"><?= et('Learn more') ?></a></p></div></li>
        <li><?= icon('diagnostics') ?><div><strong><?= et('In-house lab & diagnostics') ?></strong><p><?= et('Accurate, timely reports.') ?> <a href="<?= url('/services/diagnostics/') ?>"><?= et('Learn more') ?></a></p></div></li>
        <li><?= icon('video') ?><div><strong><?= et('Telehealth & remote monitoring') ?></strong><p><?= et('Consult your doctor from home over WhatsApp.') ?></p></div></li>
        <li><?= icon('shield') ?><div><strong><?= et('NABH accredited & cashless insurance') ?></strong><p><?= et('National safety standards, {insurers}+ insurers.') ?> <a href="<?= url('/faqs/') ?>"><?= et('FAQs') ?></a></p></div></li>
      </ul>
      <a class="btn btn-primary" href="<?= url('/about-us/') ?>"><?= et('About the hospital') ?></a>
    </div>
  </div>
</section>

<section class="section journey-band">
  <div class="wrap">
    <p class="eyebrow"><?= et('Your care journey') ?></p>
    <h2><?= et('From first search to recovery — we stay connected') ?></h2>
    <p class="lead"><?= et('However you reach us, one team answers, books and follows up.') ?></p>
    <?php journey(); ?>
  </div>
</section>

<section class="section">
  <div class="wrap doc-feature">
    <div class="doc-photo"><?= img($doc['img'], t($doc['name']) . ' — ' . t($doc['role']), '(min-width: 960px) 30vw, 70vw') ?></div>
    <div>
      <p class="eyebrow"><?= et('Meet our doctor') ?></p>
      <h2><?= et($doc['name']) ?></h2>
      <p class="muted"><?= et($doc['role']) ?></p>
      <p><?= et($doc['bio']) ?></p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="<?= url('/doctors/') ?>"><?= et('Our doctors') ?></a>
        <a class="btn btn-outline" href="<?= url('/services/general-medicine/') ?>"><?= et('General Medicine') ?></a>
      </div>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="wrap">
    <div class="section-head">
      <div>
        <p class="eyebrow"><?= et('Health checkup packages') ?></p>
        <h2><?= et('Affordable health checkups in Rajahmundry') ?></h2>
      </div>
      <a class="btn-link" href="<?= url('/health-packages/') ?>"><?= et('Compare packages') ?> <?= icon('arrow') ?></a>
    </div>
    <?php packages_grid(); ?>
  </div>
</section>

<?php reviews_block(); ?>

<section class="section alt">
  <div class="wrap split split-top">
    <div>
      <p class="eyebrow"><?= et('Book an appointment') ?></p>
      <h2><?= et('Book in 3 simple steps') ?></h2>
      <?php steps(); ?>
    </div>
    <?php appointment_form(); ?>
  </div>
</section>

<section class="section">
  <div class="wrap narrow">
    <h2><?= et('Frequently asked questions') ?></h2>
    <?php faq_list(array_slice(FAQS, 0, 4)); ?>
    <p><a class="btn-link" href="<?= url('/faqs/') ?>"><?= et('More FAQs') ?> <?= icon('arrow') ?></a></p>
  </div>
</section>

<?php require __DIR__ . '/inc/footer.php';
