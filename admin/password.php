<?php
require_once __DIR__ . '/_bootstrap.php';
require_admin();
$adminTitle = 'Change Password';
$adminNav   = 'password';
$adminSubtitle = 'Signed in as ' . e(admin()['name'] ?? 'admin') . '. Use at least 8 characters; a longer phrase is stronger.';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post_csrf();
    $me = row('SELECT * FROM admins WHERE id=?', [admin()['id']]);
    $current = (string) ($_POST['current'] ?? '');
    $new     = (string) ($_POST['new'] ?? '');
    $confirm = (string) ($_POST['confirm'] ?? '');
    if (!$me || !password_verify($current, $me['password_hash'])) $errors[] = 'Your current password is wrong.';
    if (strlen($new) < 8)  $errors[] = 'The new password must have at least 8 characters.';
    if ($new !== $confirm) $errors[] = 'The new passwords do not match.';
    if (!$errors) {
        q('UPDATE admins SET password_hash=? WHERE id=?', [password_hash($new, PASSWORD_DEFAULT), $me['id']]);
        flash('success', 'Password changed.');
        redirect(url('admin/password.php'));
    }
}
require __DIR__ . '/_top.php';
$pw = function (string $name, string $label, string $auto, bool $meter = false) {
    echo '<div class="field"><label for="pw-' . $name . '">' . e($label) . '</label><div class="pw-field">'
       . '<input type="password" id="pw-' . $name . '" name="' . $name . '" required' . ($name !== 'current' ? ' minlength="8"' : '') . ' autocomplete="' . $auto . '"' . ($meter ? ' data-strength="pw-meter" aria-describedby="pw-meter"' : '') . '>'
       . '<button type="button" class="pw-toggle" data-reveal="pw-' . $name . '" aria-pressed="false" aria-label="Show ' . e(strtolower($label)) . '">Show</button></div>'
       . ($meter ? '<div class="strength" id="pw-meter" data-level="0" aria-live="polite"><b><i></i></b><span></span></div>' : '') . '</div>';
};
?>
<?php if ($errors): ?><div class="alert alert-error" role="alert" style="max-width:520px"><?= implode('<br>', array_map('e', $errors)) ?></div><?php endif; ?>
<form class="panel" method="post" style="max-width:520px">
  <?= csrf_field() ?>
  <div class="form-grid" style="grid-template-columns:1fr">
    <?php $pw('current', 'Current password', 'current-password'); $pw('new', 'New password', 'new-password', true); $pw('confirm', 'Confirm new password', 'new-password'); ?>
  </div>
  <p style="margin:22px 0 0"><button class="btn" type="submit"><?= icon('key', 16) ?> Change password</button></p>
</form>
<?php require __DIR__ . '/_bottom.php'; ?>
