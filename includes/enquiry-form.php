<?php
/**
 * Reusable enquiry form.
 * @var array  $enqErrors   errors from process_enquiry()
 * @var string $enqTitle    heading
 * @var string $enqSubject  pre-filled subject (e.g. the course name)
 * @var bool   $enqCompact  single-column layout for sidebars
 */
$enqTitle   = $enqTitle ?? 'Send us a message';
$enqSubject = $enqSubject ?? '';
$enqCompact = $enqCompact ?? false;
$enqErrors  = $enqErrors ?? [];
$posted     = $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'enquiry';
$old        = fn(string $k, string $d = '') => e($posted ? post($k) : $d);
?>
<div class="form-card" id="enquiry">
  <h3><?= e($enqTitle) ?></h3>
  <?= flashes() ?>
  <?php if ($enqErrors): ?><div class="alert alert-error"><?= implode('<br>', array_map('e', $enqErrors)) ?></div><?php endif; ?>
  <form method="post" action="#enquiry" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="form" value="enquiry">
    <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
    <div class="form-grid"<?= $enqCompact ? ' style="grid-template-columns:1fr"' : '' ?>>
      <div><label for="enq-name">Full name <span class="req">*</span></label><input id="enq-name" name="name" required maxlength="120" value="<?= $old('name') ?>"></div>
      <div><label for="enq-mobile">Mobile number <span class="req">*</span></label><input id="enq-mobile" name="mobile" type="tel" required maxlength="15" value="<?= $old('mobile') ?>"></div>
      <div<?= $enqCompact ? '' : ' class="full"' ?>><label for="enq-email">Email</label><input id="enq-email" name="email" type="email" maxlength="150" value="<?= $old('email') ?>"></div>
      <?php if (!$enqCompact): ?>
      <div class="full"><label for="enq-subject">Subject</label><input id="enq-subject" name="subject" maxlength="200" value="<?= $old('subject', $enqSubject) ?>"></div>
      <?php else: ?>
      <input type="hidden" name="subject" value="<?= e($enqSubject) ?>">
      <?php endif; ?>
      <div class="full"><label for="enq-msg">Message</label><textarea id="enq-msg" name="message" maxlength="3000"<?= $enqCompact ? ' style="min-height:90px"' : '' ?>><?= $old('message') ?></textarea></div>
      <div class="full"><button class="btn btn-primary btn-block" type="submit">Submit Enquiry</button></div>
    </div>
    <p class="form-note">We reply within one working day. Prefer to talk? Call <a href="<?= e(tel_link(setting('phone1'))) ?>"><?= e(setting('phone1')) ?></a>.</p>
  </form>
</div>
