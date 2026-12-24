<?php
// Staff page: list appointment requests and mark them confirmed or closed.
require __DIR__ . '/../inc/db.php';

header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; form-action 'self'; frame-ancestors 'none'");

session_set_cookie_params(['path' => '/admin/', 'httponly' => true, 'samesite' => 'Strict',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function h(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$error = '';
$rows = [];
$filter = in_array($_GET['status'] ?? '', APPT_STATUSES, true) ? $_GET['status'] : '';

try {
    $pdo = db();
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
            http_response_code(400);
            exit('Session expired. Go back and reload the page.');
        }
        if (isset($_POST['password'])) {
            $q = $pdo->prepare('SELECT COUNT(*) FROM login_failures WHERE ip_hash = ? AND created_at > NOW() - INTERVAL 15 MINUTE');
            $q->execute([ip_hash()]);
            if ($q->fetchColumn() >= 5) {
                $error = 'Too many attempts. Try again in 15 minutes.';
            } elseif (is_string($_POST['password']) && password_verify($_POST['password'], secret('admin_password_hash'))) {
                session_regenerate_id(true);
                $_SESSION['staff'] = true;
                header('Location: /admin/');
                exit;
            } else {
                $pdo->prepare('INSERT INTO login_failures (ip_hash) VALUES (?)')->execute([ip_hash()]);
                $error = 'Wrong password.';
            }
        } elseif (!empty($_SESSION['staff'])) {
            if (isset($_POST['logout'])) {
                $_SESSION = [];
                session_destroy();
            } elseif (in_array($_POST['status'] ?? '', APPT_STATUSES, true)) {
                $pdo->prepare('UPDATE appointments SET status = ? WHERE id = ?')->execute([$_POST['status'], (int)($_POST['id'] ?? 0)]);
            }
            header('Location: /admin/' . ($filter ? "?status=$filter" : ''));
            exit;
        }
    }
    if (!empty($_SESSION['staff'])) {
        $q = $pdo->prepare('SELECT * FROM appointments' . ($filter ? ' WHERE status = ?' : '') . ' ORDER BY id DESC LIMIT 200');
        $q->execute($filter ? [$filter] : []);
        $rows = $q->fetchAll();
    }
} catch (Throwable $ex) {
    error_log('admin: ' . $ex->getMessage());
    $error = 'Database is not set up yet.';
}
$in = !empty($_SESSION['staff']);
$csrf = '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf'] ?? '') . '">';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Appointments — Staff</title>
<style>
  body { margin: 0 auto; max-width: 70rem; padding: 1rem; font: 1rem/1.5 system-ui, sans-serif; color: #142033; background: #f7f9fc; }
  h1 { color: #12355b; font-size: 1.4rem; }
  input, button { font: inherit; padding: .6rem .9rem; border: 1px solid #cbd5e1; border-radius: .5rem; background: #fff; }
  button { cursor: pointer; font-weight: 600; }
  nav { display: flex; flex-wrap: wrap; gap: .75rem; align-items: center; margin-bottom: 1rem; }
  nav form { margin-left: auto; }
  article { background: #fff; border: 1px solid #e2e8f0; border-radius: .75rem; padding: 1rem; margin-bottom: .75rem; overflow-wrap: anywhere; }
  article form { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: .75rem; }
  .status { float: right; text-transform: capitalize; font-weight: 700; color: #1f5f9e; }
  .error { color: #b83a32; font-weight: 600; }
</style>
</head>
<body>
<h1>Appointment requests</h1>
<?php if ($error): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
<?php if (!$in): ?>
  <form method="post"><?= $csrf ?>
    <input type="password" name="password" placeholder="Staff password" autocomplete="current-password" required>
    <button>Sign in</button>
  </form>
<?php else: ?>
  <nav>
    <a href="/admin/">All</a>
    <?php foreach (APPT_STATUSES as $s): ?><a href="?status=<?= $s ?>"><?= ucfirst($s) ?></a><?php endforeach; ?>
    <form method="post"><?= $csrf ?><button name="logout" value="1">Sign out</button></form>
  </nav>
  <?php if (!$rows): ?><p>No requests yet.</p><?php endif; ?>
  <?php foreach ($rows as $r): ?>
    <article>
      <span class="status"><?= h($r['status']) ?></span>
      <strong>#<?= (int)$r['id'] ?> · <?= h($r['name']) ?></strong><br>
      <a href="tel:<?= h($r['phone']) ?>"><?= h($r['phone']) ?></a> · <?= h($r['department'] ?: 'Not sure / General') ?><br>
      Preferred date: <?= h($r['preferred_date'] ?: '-') ?> · Received: <?= h($r['created_at']) ?> · Language: <?= h($r['lang']) ?>
      <?php if ($r['message'] !== ''): ?><br><?= nl2br(h($r['message'])) ?><?php endif; ?>
      <form method="post" action="<?= $filter ? "?status=$filter" : '/admin/' ?>"><?= $csrf ?>
        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
        <?php foreach (APPT_STATUSES as $s): if ($s !== $r['status']): ?><button name="status" value="<?= $s ?>">Mark <?= $s ?></button><?php endif; endforeach; ?>
      </form>
    </article>
  <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
