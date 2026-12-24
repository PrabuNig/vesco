<?php
require_once __DIR__ . '/includes/functions.php';
$activeNav = 'admissions';
$pageTitle = 'Admissions';

$qualifications = ['8th Pass', '10th Pass', 'Intermediate (12th)', 'ITI', 'Diploma', 'B.Tech / B.E.', 'Graduate (Other)', 'Other'];
$experiences    = ['Fresher', 'Less than 1 year', '1 – 3 years', '3 – 5 years', 'More than 5 years'];
$batches        = ['Any batch', 'Morning (7 – 10 AM)', 'Afternoon (12 – 3 PM)', 'Evening (5 – 8 PM)', 'Weekend'];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $errors[] = 'Your session expired. Please submit the form again.';
    } elseif (post('website') === '') {   // honeypot
        $d = [
            'full_name'     => post('full_name', 120),
            'mobile'        => post('mobile', 20),
            'email'         => post('email', 150),
            'course_id'     => (int) post('course_id') ?: null,
            'qualification' => post('qualification', 80),
            'experience'    => post('experience', 80),
            'batch'         => post('batch', 60),
            'hostel'        => isset($_POST['hostel']) ? 1 : 0,
            'address'       => post('address', 400),
            'message'       => post('message', 3000),
        ];
        if (mb_strlen($d['full_name']) < 2)                          $errors[] = 'Please enter your full name.';
        if (!preg_match('/^[0-9+\-\s]{10,15}$/', $d['mobile']))      $errors[] = 'Please enter a valid mobile number.';
        if ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
        if (!$d['course_id'] || !val('SELECT id FROM courses WHERE id=? AND status=1', [$d['course_id']])) $errors[] = 'Please select a course.';
        if (!in_array($d['qualification'], $qualifications, true))  $errors[] = 'Please select your qualification.';
        if (!in_array($d['experience'], $experiences, true))        $d['experience'] = '';
        if (!in_array($d['batch'], $batches, true))                 $d['batch'] = 'Any batch';

        if (!$errors) {
            q('INSERT INTO admissions (full_name, mobile, email, course_id, qualification, experience, batch, hostel, address, message, ip)
               VALUES (?,?,?,?,?,?,?,?,?,?,?)', [...array_values($d), $_SERVER['REMOTE_ADDR'] ?? '']);
            flash('success', 'Thank you, ' . $d['full_name'] . '! Your application has been received. Our admission team will call you within one working day about eligibility, batch timings and fees.');
            redirect(url('admissions.php') . '#apply');
        }
    }
}
$posted = $_SERVER['REQUEST_METHOD'] === 'POST';
$old = fn(string $k) => e($posted ? post($k) : '');
$selCourse = $posted ? (int) post('course_id') : (int) ($_GET['course'] ?? 0);
$opt = function (array $list, string $field) use ($posted) {
    $cur = $posted ? post($field) : '';
    $html = '';
    foreach ($list as $v) $html .= '<option' . ($cur === $v ? ' selected' : '') . '>' . e($v) . '</option>';
    return $html;
};

require __DIR__ . '/includes/header.php';
page_banner('Admissions Open', 'Apply online in two minutes. Our team will call you about the next batch, fees and accommodation.', [], [
    'eyebrow' => 'Admissions open',
    'meta'    => [['home', 'Accommodation provided'], ['award', 'ISO 9001:2015 certified'], ['brief', 'Overseas placement']],
]);
?>
<section class="section section-alt">
  <div class="container split" style="align-items:start">
    <div>
      <span class="eyebrow">How to Join</span>
      <h2>Simple Admission Process</h2>
      <ul class="ticks">
        <li><?= icon('check', 16) ?><span><strong>Apply:</strong> fill in this form, or call or WhatsApp us.</span></li>
        <li><?= icon('check', 16) ?><span><strong>Counselling:</strong> we call you to suggest the right course and batch.</span></li>
        <li><?= icon('check', 16) ?><span><strong>Visit &amp; enroll:</strong> visit the institute with your documents and pay the fee.</span></li>
        <li><?= icon('check', 16) ?><span><strong>Start training:</strong> join your batch and begin hands-on practice.</span></li>
      </ul>
      <div class="box">
        <h3>Documents Required</h3>
        <ul class="ticks">
          <li><?= icon('check', 16) ?>Aadhaar card (copy)</li>
          <li><?= icon('check', 16) ?>Education certificates (copies)</li>
          <li><?= icon('check', 16) ?>4 passport-size photographs</li>
          <li><?= icon('check', 16) ?>Experience certificate (if any)</li>
        </ul>
      </div>
      <?php if (setting('brochure')): ?>
        <a href="<?= e(upload_url(setting('brochure'))) ?>" class="btn btn-ghost" download="VESCO-Brochure.pdf"><?= icon('download', 18) ?> Download Brochure</a>
      <?php endif; ?>
    </div>

    <div class="form-card" id="apply">
      <h3>Student Admission Form</h3>
      <p class="form-note" style="margin-top:0">Fields marked <span class="req" style="color:var(--orange)">*</span> are required.</p>
      <?= flashes() ?>
      <?php if ($errors): ?><div class="alert alert-error"><?= implode('<br>', array_map('e', $errors)) ?></div><?php endif; ?>
      <form method="post" action="#apply" novalidate>
        <?= csrf_field() ?>
        <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="form-grid">
          <div class="full"><label for="a-name">Full name <span class="req">*</span></label><input id="a-name" name="full_name" required value="<?= $old('full_name') ?>"></div>
          <div><label for="a-mobile">Mobile number <span class="req">*</span></label><input id="a-mobile" name="mobile" type="tel" required value="<?= $old('mobile') ?>"></div>
          <div><label for="a-email">Email</label><input id="a-email" name="email" type="email" value="<?= $old('email') ?>"></div>
          <div class="full"><label for="a-course">Course <span class="req">*</span></label><select id="a-course" name="course_id" required data-enhance data-search="Search courses…"><?= course_options($selCourse ?: null) ?></select></div>
          <div><label for="a-qual">Qualification <span class="req">*</span></label><select id="a-qual" name="qualification" required><option value="">Select</option><?= $opt($qualifications, 'qualification') ?></select></div>
          <div><label for="a-exp">Experience</label><select id="a-exp" name="experience"><option value="">Select</option><?= $opt($experiences, 'experience') ?></select></div>
          <div><label for="a-batch">Preferred batch</label><select id="a-batch" name="batch"><?= $opt($batches, 'batch') ?></select></div>
          <div style="display:flex;align-items:end"><label style="display:flex;gap:10px;align-items:center;margin:0 0 12px"><input type="checkbox" name="hostel" value="1" style="width:auto"<?= $posted && isset($_POST['hostel']) ? ' checked' : '' ?>> I need accommodation</label></div>
          <div class="full"><label for="a-addr">Address / City</label><input id="a-addr" name="address" value="<?= $old('address') ?>"></div>
          <div class="full"><label for="a-msg">Message</label><textarea id="a-msg" name="message" style="min-height:90px"><?= $old('message') ?></textarea></div>
          <div class="full"><button class="btn btn-primary btn-block" type="submit">Submit Application</button></div>
        </div>
        <p class="form-note">Or call <a href="<?= e(tel_link(setting('phone1'))) ?>"><?= e(setting('phone1')) ?></a> · <a href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">WhatsApp us</a></p>
      </form>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
