<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Privacy Policy';
require __DIR__ . '/includes/header.php';
page_banner('Privacy Policy', '', [], ['image' => false]);
?>
<section class="section"><div class="container article prose">
  <p><em>Demo text. Replace it with the client's approved policy before going live.</em></p>
  <h2>Information we collect</h2>
  <p>When you submit an enquiry or admission form we collect your name, mobile number, email address, course interest and any message you write.</p>
  <h2>How we use it</h2>
  <p>We use this information only to respond to your enquiry, process your admission and inform you about batches and placements. We do not sell your information.</p>
  <h2>Contact</h2>
  <p>For any privacy question, write to <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>.</p>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
