<?php
// Served as /sitemap.xml. Auto-updates: every root-level *.php page and every SERVICES entry is listed
// in every language (with hreflang alternates), so a new page appears the moment its file is uploaded.
require __DIR__ . '/inc/functions.php';

const SITEMAP_SKIP = ['service.php', 'sitemap.php', '404.php', 'config.php'];
$cfg = filemtime(__DIR__ . '/config.php');
$langMtime = max(array_map('filemtime', glob(__DIR__ . '/lang/*.php')) ?: [0]);
$pages = [];
foreach (glob(__DIR__ . '/*.php') as $file) {
    $name = basename($file);
    if (in_array($name, SITEMAP_SKIP, true) || $name[0] === '_') continue;
    $path = $name === 'index.php' ? '/' : '/' . basename($name, '.php') . '/';
    $pages[$path] = [max(filemtime($file), $cfg), $path === '/' ? '1.0' : '0.8'];
}
$svc = max(filemtime(__DIR__ . '/service.php'), $cfg);
foreach (array_keys(SERVICES) as $slug) $pages["/services/$slug/"] = [$svc, '0.9'];

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">', "\n";
foreach ($pages as $path => [$mtime, $prio]) {
    foreach (LANGS as $code => $_) {
        $m = $code === 'en' ? $mtime : max($mtime, $langMtime);
        echo '  <url><loc>', e(abs_url(url($path, $code))), '</loc><lastmod>', date('Y-m-d', $m), '</lastmod><priority>', $prio, '</priority>';
        foreach (LANGS as $alt => $__) echo '<xhtml:link rel="alternate" hreflang="', $alt, '-IN" href="', e(abs_url(url($path, $alt))), '"/>';
        echo '<xhtml:link rel="alternate" hreflang="x-default" href="', e(abs_url($path)), '"/>';
        echo "</url>\n";
    }
}
echo '</urlset>', "\n";
