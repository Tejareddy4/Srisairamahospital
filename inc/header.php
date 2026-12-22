<?php
/** @var array $page title, desc, path (English path), crumbs?, h1?, lead?, schema?, noindex? — text already translated */
$L = lang();
// Demo/staging copies (any host other than the live domain) must never be indexed.
if (strcasecmp(preg_replace('/^www\./i', '', $_SERVER['HTTP_HOST'] ?? ''), parse_url(SITE_URL, PHP_URL_HOST)) !== 0) $page['noindex'] = true;
$canonical = abs_url(url($page['path']));
$cssV = filemtime(__DIR__ . '/../assets/css/style.css');
$jsV  = filemtime(__DIR__ . '/../assets/js/main.js');
$fonts = ['en' => '', 'te' => '&family=Noto+Sans+Telugu:wght@400;600;700', 'hi' => '&family=Noto+Sans+Devanagari:wght@400;600;700'][$L];
?><!DOCTYPE html>
<html lang="<?= LANGS[$L]['html'] ?>" class="lang-<?= $L ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($page['title']) ?></title>
<meta name="description" content="<?= e($page['desc']) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if (empty($page['noindex'])): foreach (LANGS as $code => $_): ?>
<link rel="alternate" hreflang="<?= $code ?>-IN" href="<?= e(abs_url(url($page['path'], $code))) ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= e(abs_url($page['path'])) ?>">
<?php else: ?><meta name="robots" content="noindex, follow">
<?php endif; ?>
<meta name="theme-color" content="#0a2a5e">
<meta name="geo.region" content="IN-AP">
<meta name="geo.placename" content="Rajahmundry, East Godavari">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= SITE_NAME ?>">
<meta property="og:title" content="<?= e($page['title']) ?>">
<meta property="og:description" content="<?= e($page['desc']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= abs_url('/assets/img/og-image.jpg') ?>">
<meta property="og:locale" content="<?= LANGS[$L]['locale'] ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="/assets/img/favicon-32.png" sizes="32x32">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800<?= $fonts ?>&display=swap">
<link rel="stylesheet" href="/assets/css/style.css?v=<?= $cssV ?>">
<?= json_ld(hospital_schema()) ?>
<?php foreach ($page['schema'] ?? [] as $schemaBlock) echo json_ld($schemaBlock); ?>
<script defer src="/assets/js/main.js?v=<?= $jsV ?>"></script>
</head>
<body>
<a class="skip" href="#main"><?= et('Skip to content') ?></a>

<div class="topbar">
  <div class="wrap topbar-in">
    <span class="tb-info"><?= icon('clock') ?><?= et('OPD: Mon – Sat, 9 AM – 9 PM') ?></span>
    <a class="tb-info" href="mailto:<?= e(EMAIL) ?>"><?= icon('mail') ?><?= e(EMAIL) ?></a>
    <span class="tb-info"><?= icon('shield') ?><?= et('NABH accredited hospital') ?></span>
    <a class="tb-emg" href="tel:<?= PHONE_RAW ?>"><span class="dot" aria-hidden="true"></span><span class="tb-emg-l"><?= et('24×7 Emergency') ?></span> <strong><?= PHONE ?></strong></a>
    <div class="langs" role="group" aria-label="<?= et('Language') ?>">
      <?php foreach (LANGS as $code => $l): ?>
        <a href="<?= e(url($page['path'], $code)) ?>" hreflang="<?= $code ?>" lang="<?= $code ?>" title="<?= e($l['label']) ?>"<?= $code === $L ? ' aria-current="true"' : '' ?>><?= e($l['short']) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<header class="header">
  <div class="wrap header-in">
    <a class="brand" href="<?= url('/') ?>" aria-label="<?= et('Sri Sai Rama Hospital') ?> — <?= et('Home') ?>">
      <img src="/assets/img/logo.webp" width="44" height="52" alt="">
      <span><strong><?= et('Sri Sai Rama Hospital') ?></strong><small><?= et('Rajahmundry') ?></small></span>
    </a>

    <nav id="nav" class="nav" aria-label="<?= et('Main menu') ?>">
      <ul>
        <?php foreach (NAV as [$label, $href]):
          $active = $href === '/' ? $page['path'] === '/' : str_starts_with($page['path'], $href); ?>
          <li><a href="<?= url($href) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= et($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <a class="btn btn-accent nav-cta" href="<?= url('/contact-us/') ?>#appointment"><?= icon('calendar') ?><?= et('Book Appointment') ?></a>
    </nav>

    <div class="header-tools">
      <button class="menu-btn" type="button" aria-expanded="false" aria-controls="nav" aria-label="<?= et('Menu') ?>"><span></span></button>
    </div>
  </div>
</header>

<main id="main">
<?php if (!empty($page['crumbs'])): ?>
<section class="page-hero">
  <div class="wrap">
    <?= breadcrumbs($page['crumbs']) ?>
    <h1><?= e($page['h1'] ?? end($page['crumbs'])[0]) ?></h1>
    <?php if (!empty($page['lead'])): ?><p class="lead"><?= e($page['lead']) ?></p><?php endif; ?>
  </div>
</section>
<?php endif; ?>
