<?php
require_once __DIR__ . '/includes/functions.php';
$activeNav = 'contact';
$pageTitle = 'Contact Us';
$enqErrors = process_enquiry('contact');
$faqs = rows("SELECT * FROM faqs WHERE status=1 AND page='home' ORDER BY sort LIMIT 3");
require __DIR__ . '/includes/header.php';
page_banner('Contact Us', 'Questions about courses, fees, NDT testing, accommodation or overseas placement? We are happy to help.', [], [
    'actions' => '<a href="' . e(tel_link(setting('phone1'))) . '" class="btn btn-primary">' . icon('phone', 18) . ' Call Us</a>'
               . '<a href="' . e(whatsapp_link()) . '" class="btn btn-outline" target="_blank" rel="noopener">' . whatsapp_icon(18) . ' WhatsApp</a>',
]);
?>
<section class="section">
  <div class="container split" style="align-items:start">
    <div>
      <span class="eyebrow">Get In Touch</span>
      <h2>Visit, Call or Message Us</h2>
      <div class="info-list">
        <div class="info-item"><div class="icon-box"><?= icon('pin', 24) ?></div><div><h4>Address</h4><p><?= nl2br(e(setting('address'))) ?></p></div></div>
        <div class="info-item"><div class="icon-box"><?= icon('phone', 24) ?></div><div><h4>Phone</h4><p><a href="<?= e(tel_link(setting('phone1'))) ?>"><?= e(setting('phone1')) ?></a><?php foreach (array_filter(array_merge([setting('phone2')], array_map('trim', explode(',', setting('phone3'))))) as $ph): ?><br><a href="<?= e(tel_link($ph)) ?>"><?= e($ph) ?></a><?php endforeach; ?></p></div></div>
        <div class="info-item"><div class="icon-box"><?= icon('mail', 24) ?></div><div><h4>Email</h4><p><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a><?php if (setting('email2')): ?><br><a href="mailto:<?= e(setting('email2')) ?>"><?= e(setting('email2')) ?></a> <small class="muted">(recruitment)</small><?php endif; ?></p></div></div>
        <div class="info-item"><div class="icon-box"><?= icon('clock', 24) ?></div><div><h4>Working Hours</h4><p><?= e(setting('hours')) ?></p></div></div>
      </div>
      <p style="margin-top:20px"><a href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa"><?= whatsapp_icon(20) ?> Chat on WhatsApp</a></p>
    </div>
    <div><?php include __DIR__ . '/includes/enquiry-form.php'; ?></div>
  </div>
  <?php if (setting('map_query')): ?>
  <div class="container">
    <div class="map"><iframe src="https://maps.google.com/maps?q=<?= e(urlencode(setting('map_query'))) ?>&amp;z=15&amp;output=embed" loading="lazy" title="Map to <?= e(setting('site_name')) ?>" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
  </div>
  <?php endif; ?>
</section>
<?php if ($faqs): ?>
<section class="section section-alt">
  <div class="container">
    <div class="section-head center"><span class="eyebrow">FAQ</span><h2>Quick Answers</h2></div>
    <div class="faq"><?php foreach ($faqs as $f): ?><details><summary><?= e($f['question']) ?></summary><p><?= e($f['answer']) ?></p></details><?php endforeach; ?></div>
  </div>
</section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
