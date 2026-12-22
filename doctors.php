<?php
require __DIR__ . '/inc/functions.php';
$page = [
    'title'  => t('Doctors in Rajahmundry | Specialists at Sri Sai Rama Hospital'),
    'desc'   => t('Meet the experienced doctors at Sri Sai Rama Hospital, Rajahmundry, led by Dr. Rajasekhar Reddy Ravuri (MBBS, MD General Medicine). Book a consultation today.'),
    'path'   => '/doctors/',
    'crumbs' => [[t('Doctors'), '/doctors/']],
    'h1'     => t('Meet Our Doctors in Rajahmundry'),
    'lead'   => t('Experienced specialists committed to high-quality care with compassion.'),
    'schema' => array_map(fn($d) => ['@context' => 'https://schema.org', '@type' => 'Physician', 'name' => $d['name'],
        'description' => $d['role'], 'image' => abs_url('/assets/img/' . $d['img'] . '.webp'), 'medicalSpecialty' => 'PrimaryCare',
        'worksFor' => ['@id' => SITE_URL . '/#hospital'], 'telephone' => PHONE_RAW,
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => ADDRESS['city'], 'addressRegion' => ADDRESS['region'], 'addressCountry' => 'IN']], DOCTORS),
];
require __DIR__ . '/inc/header.php';
?>
<section class="section">
  <div class="wrap">
    <?php foreach (DOCTORS as $d): ?>
      <article class="doc-feature">
        <div class="doc-photo"><?= img($d['img'], t($d['name']) . ' — ' . t($d['role']), '(min-width: 960px) 30vw, 70vw', false) ?></div>
        <div>
          <h2><?= et($d['name']) ?></h2>
          <p class="muted"><?= et($d['role']) ?></p>
          <p><?= et($d['bio']) ?></p>
          <p><?= et('Consults for') ?> <a href="<?= url('/services/general-medicine/') ?>"><?= et('General Medicine') ?></a> — <?= et('fever, diabetes, BP, thyroid and infections.') ?></p>
          <div class="hero-actions">
            <a class="btn btn-wa" href="<?= e(wa_link(t('Hello, I want an appointment with {doctor}.', ['{doctor}' => t($d['name'])]))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?><?= et('Book on WhatsApp') ?></a>
            <a class="btn btn-outline" href="tel:<?= PHONE_RAW ?>"><?= icon('phone') ?><?= PHONE ?></a>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
    <p class="note"><?= et('Our specialists cover cardiology, neurology, orthopedics, pulmonology and gynecology. Call us for today\'s specialist schedule.') ?></p>
  </div>
</section>

<section class="section alt">
  <div class="wrap"><h2><?= et('Our departments') ?></h2><?php services_grid(); ?></div>
</section>

<?php require __DIR__ . '/inc/footer.php';
