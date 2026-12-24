<?php
require_once __DIR__ . '/_bootstrap.php';
if (admin()) redirect(url('admin/index.php'));

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simple brute-force brake: 5 failed tries lock the form for 5 minutes in this session.
    $lockedUntil = $_SESSION['login_lock'] ?? 0;
    if ($lockedUntil > time()) {
        $error = 'Too many failed attempts. Try again in a few minutes.';
    } elseif (!csrf_check()) {
        $error = 'Session expired. Please try again.';
    } else {
        $user = row('SELECT * FROM admins WHERE username=?', [post('username', 60)]);
        if ($user && password_verify((string) ($_POST['password'] ?? ''), $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin'] = ['id' => (int) $user['id'], 'name' => $user['name'] ?: $user['username']];
            unset($_SESSION['login_fails'], $_SESSION['login_lock']);
            q('UPDATE admins SET last_login=NOW() WHERE id=?', [$user['id']]);
            redirect(url('admin/index.php'));
        }
        $_SESSION['login_fails'] = ($_SESSION['login_fails'] ?? 0) + 1;
        if ($_SESSION['login_fails'] >= 5) {
            $_SESSION['login_lock'] = time() + 300;
            $_SESSION['login_fails'] = 0;
        }
        $error = 'Invalid username or password.';
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Admin Login · <?= e(setting('site_name')) ?></title>
<link rel="icon" href="<?= e(asset('img/favicon.png')) ?>" type="image/png">
<link rel="apple-touch-icon" href="<?= e(asset('img/apple-touch-icon.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('admin/admin.css') . '?v=' . filemtime(ROOT_PATH . '/admin/admin.css')) ?>">
</head>
<body>
<div class="login-wrap">
  <div class="login-art" style="--login-img:url('<?= e(asset('img/hero.jpg')) ?>')">
    <h2><?= e(setting('site_name')) ?> Admin</h2>
    <p>Follow up on enquiries and applications, and keep courses, the gallery and the blog up to date.</p>
  </div>
  <div class="login-side">
    <form class="login-box" method="post">
      <div class="brand"><img src="<?= e(asset('img/brand/vesco-robotic-welding-institute.png')) ?>" alt="" width="56" height="56"><div><h2><?= e(setting('site_name')) ?></h2><span class="muted"><?= e(setting('brand_sub') ?: 'Admin Panel') ?></span></div></div>
      <h1>Sign in</h1>
      <p>Enter your admin username and password.</p>
      <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
      <?= csrf_field() ?>
      <label for="u">Username</label><input type="text" id="u" name="username" required autofocus autocomplete="username" value="<?= e((string) ($_POST['username'] ?? '')) ?>">
      <label for="p">Password</label>
      <div class="pw-field"><input type="password" id="p" name="password" required autocomplete="current-password"><button type="button" class="pw-toggle" data-reveal="p" aria-pressed="false" aria-label="Show password">Show</button></div>
      <button class="btn btn-block" type="submit" style="margin-top:24px;padding:12px"><?= icon('key', 17) ?> Sign in</button>
      <p class="muted" style="text-align:center;margin:20px 0 0"><a href="<?= e(url()) ?>"><?= icon('back', 14) ?> Back to website</a></p>
    </form>
  </div>
</div>
<script src="<?= e(url('admin/admin.js') . '?v=' . filemtime(ROOT_PATH . '/admin/admin.js')) ?>"></script>
</body>
</html>
