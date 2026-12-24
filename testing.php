<?php
require_once __DIR__ . '/includes/functions.php';
$activeNav  = 'testing';
$pageTitle  = 'NDT & Testing';
$enqErrors  = process_enquiry('testing');
$enqTitle   = 'Request Testing or a Trade Test';
$enqSubject = 'Testing request – method / trade: ';
$faqs = rows("SELECT * FROM faqs WHERE status=1 AND page='testing' ORDER BY sort");
$methods = [
    ['monitor', 'Radiographic Testing (RT)', 'Finds internal defects in welds and components using radiography.'],
    ['gear',    'Ultrasonic Testing (UT)', 'Finds internal flaws and measures thickness with ultrasonic flaw detectors.'],
    ['bolt',    'Magnetic Particle Testing (MPT)', 'Finds surface and near-surface cracks in ferromagnetic materials.'],
    ['check',   'Liquid Penetrant Testing (LPT)', 'Finds surface-breaking defects on non-porous materials.'],
    ['flame',   'Heat Treatment', 'Pre-heating and post-weld heat treatment (PWHT) of welded joints.'],
    ['award',   'Flawed Specimens', 'Weld specimens with specified defects, for NDT training and qualification.'],
];
$steps = [
    ['users', 'Client Requirement', 'The employer shares the trade, process, position and number of candidates needed.'],
    ['flame', 'Booth Trade Test', 'Candidates weld test coupons in our booths, as the client specifies.'],
    ['shield', 'Inspection', 'Coupons are inspected visually and with NDT methods where required.'],
    ['brief', 'Interview & Selection', 'Clients interview shortlisted candidates in our interview cabins.'],
];
$scope = ['RT', 'UT', 'MPT', 'LPT', 'VT', 'RTFI', 'PAUT', 'ECT', 'PWHT', 'TIG', 'ARC', 'MIG / MAG', 'Pipe fit-up', 'Structural fit-up'];
require __DIR__ . '/includes/header.php';
page_banner('NDT & Testing Services', 'Non-destructive testing, heat treatment and welder trade tests, by trained NDT personnel.', [], [
    'meta' => [['shield', 'ASNT SNT-TC-1A'], ['flame', setting('stat_booths') . ' test booths'], ['users', '5 interview cabins']],
]);
?>
<section class="section">
  <div class="container">
    <div class="section-head center"><span class="eyebrow">Testing Services</span><h2>NDT &amp; Inspection</h2><p>Testing services for fabricators, contractors and plants, and training in the same methods.</p></div>
    <div class="grid g3">
      <?php foreach ($methods as [$ic, $t, $d]): ?>
        <div class="card reveal"><div class="icon-box"><?= icon($ic, 28) ?></div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-dark">
  <div class="container">
    <div class="section-head center"><span class="eyebrow">For Employers</span><h2>Trade Tests &amp; Interviews at Our Campus</h2><p>Overseas and Indian clients test and select candidates at our institute.</p></div>
    <div class="grid g4">
      <?php foreach ($steps as $i => [$ic, $t, $d]): ?>
        <div class="card reveal"><div class="icon-box"><?= icon($ic, 28) ?></div><span class="tag">Step <?= $i + 1 ?></span><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container split" style="align-items:start">
    <div>
      <span class="eyebrow">Scope</span>
      <h2>Methods &amp; Trades</h2>
      <p>NDT methods we train and test in, and the trades clients test at our booths:</p>
      <div class="chips" style="justify-content:flex-start;margin:22px 0 32px">
        <?php foreach ($scope as $s): ?><span class="chip"><?= icon('check', 16) ?><?= e($s) ?></span><?php endforeach; ?>
      </div>
      <?php if ($faqs): ?>
        <h3>Testing FAQ</h3>
        <div class="faq"><?php foreach ($faqs as $f): ?><details><summary><?= e($f['question']) ?></summary><p><?= e($f['answer']) ?></p></details><?php endforeach; ?></div>
      <?php endif; ?>
    </div>
    <div><?php include __DIR__ . '/includes/enquiry-form.php'; ?></div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
