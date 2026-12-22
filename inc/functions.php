<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/sections.php';

// ---------------------------------------------------------------------------
// Languages. English is the source text; lang/<code>.php maps English => translation.
// URLs: /about-us/ (en), /te/about-us/, /hi/about-us/. Missing translations fall back to English.
// ---------------------------------------------------------------------------
const LANGS = [
    'en' => ['label' => 'English', 'short' => 'EN', 'locale' => 'en_IN', 'html' => 'en-IN'],
    'te' => ['label' => 'తెలుగు',  'short' => 'తె', 'locale' => 'te_IN', 'html' => 'te-IN'],
    'hi' => ['label' => 'हिन्दी',   'short' => 'हि', 'locale' => 'hi_IN', 'html' => 'hi-IN'],
];
$GLOBALS['LANG'] = preg_match('#^/(te|hi)(/|$)#', parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), $m) ? $m[1] : 'en';
$GLOBALS['DICT'] = $GLOBALS['LANG'] === 'en' ? [] : require __DIR__ . "/../lang/{$GLOBALS['LANG']}.php";
$GLOBALS['I18N_MISSES'] = [];

function lang(): string { return $GLOBALS['LANG']; }

/** Translate an English string. {phone} and {insurers} are filled in for every language. */
function t(string $en, array $vars = []): string {
    $out = $GLOBALS['DICT'][$en] ?? null;
    if ($out === null) {
        if (lang() !== 'en') $GLOBALS['I18N_MISSES'][$en] = true;
        $out = $en;
    }
    return strtr($out, $vars + ['{phone}' => PHONE, '{insurers}' => (string)STATS['insurers']]);
}
function et(string $en, array $vars = []): string { return e(t($en, $vars)); }

/** Site path in the current (or given) language: url('/about-us/') => '/te/about-us/'. */
function url(string $path, ?string $lang = null): string {
    $lang ??= lang();
    return $lang === 'en' ? $path : "/$lang" . $path;
}

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function abs_url(string $path): string { return SITE_URL . $path; }
function inr(int $n): string { return '₹' . number_format($n); }
function wa_link(?string $text = null): string {
    return 'https://wa.me/' . WHATSAPP . '?text=' . rawurlencode($text ?? t('Hello Sri Sai Rama Hospital, I would like to book an appointment.'));
}

// Responsive <img>: photos have a 600w and 1200w WebP in assets/img.
function img(string $name, string $alt, string $sizes = '(min-width: 900px) 50vw, 100vw', bool $lazy = true, string $class = ''): string {
    $dir = __DIR__ . '/../assets/img/';
    $base = '/assets/img/' . $name;
    $srcset = is_file("$dir$name-600.webp") ? " srcset=\"$base-600.webp 600w, $base.webp 1200w\" sizes=\"$sizes\"" : '';
    $info = @getimagesize("$dir$name.webp");
    $wh = $info ? " width=\"{$info[0]}\" height=\"{$info[1]}\"" : '';
    $load = $lazy ? ' loading="lazy" decoding="async"' : ' fetchpriority="high"';
    $cls = $class ? " class=\"$class\"" : '';
    return "<img src=\"$base.webp\"$srcset$wh alt=\"" . e($alt) . "\"$load$cls>";
}

/** Inline SVG icon from the sprite in footer.php. */
function icon(string $name, string $class = 'ic'): string {
    return "<svg class=\"$class\" aria-hidden=\"true\"><use href=\"#i-$name\"/></svg>";
}

function json_ld(array $data): string {
    return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>';
}

// Visible breadcrumb trail + BreadcrumbList schema. $crumbs = [[name, path], ...] excluding Home; names already translated.
function breadcrumbs(array $crumbs): string {
    if (!$crumbs) return '';
    $all = array_merge([[t('Home'), '/']], $crumbs);
    $html = '<nav class="crumbs" aria-label="Breadcrumb"><ol>';
    $items = [];
    foreach ($all as $i => [$name, $path]) {
        $last = $i === count($all) - 1;
        $html .= $last ? '<li aria-current="page">' . e($name) . '</li>' : '<li><a href="' . e(url($path)) . '">' . e($name) . '</a></li>';
        $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => abs_url(url($path))];
    }
    return $html . '</ol></nav>' . json_ld(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items]);
}

function hospital_schema(): array {
    return [
        '@context' => 'https://schema.org',
        '@type' => ['Hospital', 'MedicalOrganization'],
        '@id' => SITE_URL . '/#hospital',
        'name' => SITE_NAME,
        'alternateName' => ['Sri Sai Rama Hospital Rajahmundry', 'శ్రీ సాయి రామ హాస్పిటల్', 'श्री साई राम हॉस्पिटल'],
        'url' => SITE_URL . '/',
        'logo' => SITE_URL . '/assets/img/icon-512.png',
        'image' => SITE_URL . '/assets/img/og-image.jpg',
        'telephone' => PHONE_RAW,
        'email' => EMAIL,
        'priceRange' => '₹₹',
        'knowsLanguage' => ['en', 'te', 'hi'],
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => ADDRESS['street'], 'addressLocality' => ADDRESS['city'],
                      'addressRegion' => ADDRESS['region'], 'postalCode' => ADDRESS['postcode'], 'addressCountry' => ADDRESS['country']],
        'areaServed' => array_map(fn($a) => ['@type' => 'City', 'name' => $a], AREAS),
        'openingHoursSpecification' => [[
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            'opens' => '00:00', 'closes' => '23:59',
        ]],
        'isAcceptingNewPatients' => true,
        'medicalSpecialty' => ['Cardiovascular', 'Neurologic', 'Musculoskeletal', 'Pulmonary', 'Obstetric', 'Gynecologic', 'Emergency', 'PrimaryCare'],
        'availableService' => array_map(fn($k) => ['@type' => 'MedicalTherapy', 'name' => SERVICES[$k]['name'], 'url' => SITE_URL . "/services/$k/"], array_keys(SERVICES)),
        'sameAs' => array_values(SOCIAL),
    ];
}

function faq_schema(array $faqs): array {
    return ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'inLanguage' => LANGS[lang()]['html'],
        'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => t($f[0]), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => t($f[1])]], $faqs)];
}

// Live Google reviews when GOOGLE_PLACE_ID + GOOGLE_API_KEY are set; null means "use TESTIMONIALS".
// ponytail: 24h file cache keeps API cost ~0. Google's Places terms limit caching of review
// content; shorten the TTL or drop the cache if that matters for your account.
function google_reviews(): ?array {
    if (!GOOGLE_PLACE_ID || !GOOGLE_API_KEY) return null;
    $file = __DIR__ . '/../cache/reviews.json';
    $cached = is_file($file) ? json_decode(file_get_contents($file), true) : null;
    if ($cached && filemtime($file) > time() - 86400) return $cached;
    $ctx = stream_context_create(['http' => ['timeout' => 4, 'ignore_errors' => true, 'header' =>
        'X-Goog-Api-Key: ' . GOOGLE_API_KEY . "\r\nX-Goog-FieldMask: rating,userRatingCount,reviews,googleMapsUri\r\n"]]);
    $raw = @file_get_contents('https://places.googleapis.com/v1/places/' . rawurlencode(GOOGLE_PLACE_ID) . '?languageCode=en', false, $ctx);
    $d = $raw ? json_decode($raw, true) : null;
    if (!isset($d['rating'])) return $cached; // API down or bad key: keep stale copy (or null)
    $out = ['rating' => $d['rating'], 'count' => $d['userRatingCount'] ?? 0, 'url' => $d['googleMapsUri'] ?? MAP_LINK, 'reviews' => []];
    foreach ($d['reviews'] ?? [] as $r) {
        if (($r['rating'] ?? 0) < 4 || empty($r['text']['text'])) continue;
        $out['reviews'][] = ['author' => $r['authorAttribution']['displayName'] ?? 'Google user', 'rating' => $r['rating'],
                             'text' => $r['text']['text'], 'time' => $r['relativePublishTimeDescription'] ?? ''];
    }
    @mkdir(dirname($file), 0755, true);
    @file_put_contents($file, json_encode($out));
    return $out;
}

function review_link(): string {
    return GOOGLE_PLACE_ID ? 'https://search.google.com/local/writereview?placeid=' . rawurlencode(GOOGLE_PLACE_ID) : MAP_LINK;
}

const NAV = [
    ['Home', '/'], ['About Us', '/about-us/'], ['Services', '/services/'], ['Doctors', '/doctors/'],
    ['Health Packages', '/health-packages/'], ['Contact', '/contact-us/'],
];
