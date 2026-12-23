<?php
// POST endpoint for the appointment form. Saves the request, then emails the hospital.
require __DIR__ . '/../config.php';
require __DIR__ . '/../inc/db.php';
date_default_timezone_set('Asia/Kolkata');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function reply(int $code, array $body): never {
    http_response_code($code);
    echo json_encode($body);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { header('Allow: POST'); reply(405, ['error' => 'method']); }

// Browsers send Origin on POST: refuse forms submitted from other websites.
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '') {
    $from = parse_url($origin, PHP_URL_HOST) . (($p = parse_url($origin, PHP_URL_PORT)) ? ":$p" : '');
    if (strcasecmp($from, $_SERVER['HTTP_HOST'] ?? '') !== 0) reply(403, ['error' => 'origin']);
}

$field = function (string $key, int $max): string {
    $v = $_POST[$key] ?? '';
    return is_string($v) ? mb_substr(trim(preg_replace('/[\x00-\x09\x0B-\x1F\x7F]/u', ' ', $v) ?? ''), 0, $max) : '';
};

// Hidden "website" field: people never see it, spam bots fill it in. Pretend it worked.
if ($field('website', 100) !== '') reply(200, ['ok' => true, 'ref' => 0]);

$name = $field('name', 100);
$phone = preg_replace('/[^0-9+]/', '', $field('phone', 30));
$date = $field('date', 10);
$dept = $field('department', 80);
$message = $field('message', 1000);
$lang = in_array($field('lang', 2), ['te', 'hi'], true) ? $field('lang', 2) : 'en';

$bad = [];
if (mb_strlen($name) < 2) $bad[] = 'name';
if (!preg_match('/^\+?[0-9]{10,13}$/', $phone)) $bad[] = 'phone';
if ($date !== '') {
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date || $date < date('Y-m-d')) $bad[] = 'date';
}
if ($bad) reply(422, ['error' => 'invalid', 'fields' => $bad]);

// The form sends the department slug; anything unknown is treated as "not sure".
$dept = SERVICES[$dept]['name'] ?? '';

try {
    $pdo = db();
    $recent = $pdo->prepare('SELECT COUNT(*) FROM appointments WHERE ip_hash = ? AND created_at > NOW() - INTERVAL 1 HOUR');
    $recent->execute([ip_hash()]);
    if ($recent->fetchColumn() >= 5) reply(429, ['error' => 'too_many']);

    $pdo->prepare('INSERT INTO appointments (name, phone, department, preferred_date, message, lang, ip_hash) VALUES (?, ?, ?, ?, ?, ?, ?)')
        ->execute([$name, $phone, $dept, $date ?: null, $message, $lang, ip_hash()]);
    $id = (int)$pdo->lastInsertId();
} catch (Throwable $ex) {
    error_log('appointment: ' . $ex->getMessage());
    reply(503, ['error' => 'unavailable']); // the page then offers WhatsApp instead
}

// Alert email. Symptoms are left out on purpose: read them on the staff page.
if (secret('notify_to') && secret('notify_from')) {
    $body = "New appointment request #$id\n\nName: $name\nMobile: $phone\nDepartment: " . ($dept ?: 'Not sure / General')
          . "\nPreferred date: " . ($date ?: '-') . "\n\nOpen the staff page (/admin/) for details.\n";
    if (!@mail(secret('notify_to'), "New appointment request #$id", $body,
        ['From' => secret('notify_from'), 'Content-Type' => 'text/plain; charset=utf-8'])) {
        error_log("appointment: email for #$id failed");
    }
}

reply(200, ['ok' => true, 'ref' => $id]);
