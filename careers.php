<?php
require __DIR__ . '/inc/functions.php';
$page = [
    'title'  => t('Careers at Sri Sai Rama Hospital, Rajahmundry | Jobs for Doctors & Nurses'),
    'desc'   => t('Work at Sri Sai Rama Hospital, a NABH accredited hospital in Rajahmundry. Send your CV for doctor, nursing, technician and administration roles.'),
    'path'   => '/careers/',
    'crumbs' => [[t('Careers'), '/careers/']],
    'h1'     => t('Careers at Sri Sai Rama Hospital'),
    'lead'   => t('Join a NABH accredited team caring for families across East Godavari.'),
];
require __DIR__ . '/inc/header.php';
$subject = rawurlencode('Job application — <role>');
?>
<section class="section">
  <div class="wrap narrow">
    <h2><?= et('Roles we hire for') ?></h2>
    <ul class="ticks">
      <?php foreach (['Doctors and consultants', 'Staff nurses', 'Lab and ECG technicians', 'Front desk and patient care', 'Administration and billing'] as $r): ?>
        <li><?= icon('check') ?><?= et($r) ?></li>
      <?php endforeach; ?>
    </ul>
    <h2><?= et('How to apply') ?></h2>
    <p><?= et('Email your CV with the role in the subject line. We contact shortlisted candidates.') ?></p>
    <p class="hero-actions">
      <a class="btn btn-primary" href="mailto:<?= e(EMAIL) ?>?subject=<?= $subject ?>"><?= icon('mail') ?><?= et('Email your CV') ?></a>
      <a class="btn btn-outline" href="tel:<?= PHONE_RAW ?>"><?= icon('phone') ?><?= PHONE ?></a>
    </p>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php';
