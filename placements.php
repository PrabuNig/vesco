<?php
require_once __DIR__ . '/includes/functions.php';
$activeNav = 'placements';
$pageTitle = 'Placements';
$testimonials = rows('SELECT * FROM testimonials WHERE status=1 ORDER BY sort');
// Major clients, from the company profile: [client, country, categories, workers supplied]
$clients = [
    ['Orascom', 'Egypt', 'Alloy welders, pipe fitters', 65],
    ['Descon', 'Qatar', 'Pipe fitters, welders, riggers, fire watchers', 300],
    ['Yamata', 'Russia', 'All categories, pipe fabricators', 535],
    ['SK', 'Poland', 'MIG/MAG welders', 30],
    ['Renaissance', 'Russia', 'All categories', 500],
    ['Al-Turki', 'Oman', 'Dolly mix welders, pipe fitters, riggers, electricians', 250],
    ['Metesco', 'Saudi Arabia', 'Tank fitters, ARC welders, painters, blasters', 250],
    ['SSEM', 'Saudi Arabia', 'Pipe fitters, riggers, electricians', 80],
    ['HBK', 'Qatar', 'Structural fitters, MIG welders', 90],
    ['Madina Group', 'Qatar', 'API inspectors, welding and painting inspectors, NDT multi technicians', 25],
    ['Target Engineering', 'Abu Dhabi, UAE', 'Welders, structural fitters, QA/QC engineers and inspectors, NDT and PWHT technicians', 52],
    ['SIS', 'Bahrain & Dubai', 'Welders, structural and pipe fitters, fire watchers', 150],
    ['AIC Steel', 'UAE', 'Structural fabricators, MIG welders, painters, NDT inspectors', 40],
    ['Al-Baraka', 'Oman', 'Dolly mix welders, pipe fitters, riggers', 35],
    ['Anabeeb', 'Saudi Arabia', 'Safety officers, QA/QC', 15],
    ['Bin-Arabaid', 'Qatar', 'Structural fabricators and erectors', 50],
    ['Al-Rashid', 'Saudi Arabia', 'MIG dolly mix welders', 25],
    ['Redland', 'Saudi Arabia', 'Pipe fitters, hydro jetters', 50],
    ['GulfR', 'Oman', 'Instrumentation and electrical technicians, cable tray fitters', 25],
    ['Baytur', 'Saudi Arabia', 'Pipe fitters, electricians', 45],
    ['JV Group of Companies', 'South Korea', 'MIG welders, grinders, painters', 100],
    ['Admantium', 'Guyana, South America', 'Diesel mechanics, MIG welders, general workers', 50],
    ['Zagrob', 'Croatia', 'Pipe fitters, TIG welders', 105],
    ['Gladpole', 'Poland', 'MIG welders', 40],
    ['B2B & BIS', 'Hungary', 'Pipe fitters, TIG welders', 60],
    ['RNDV, CB Baltek & BB Baltek', 'Lithuania', 'TIG and MIG welders, pipe fitters, hull fitters', 60],
    ['NPCC', 'Abu Dhabi, UAE', 'Pipe fitters, ARC & MIG welders, all categories', 1500],
    ['Vellestroy', 'Russia', 'Pipe fitters, fabricators, welders, engineers, painters, scaffolders, insulators', 1800],
    ['Stellar', 'Russia', 'Multi welders, fabricators', 50],
    ['Hyundai', 'Saudi Arabia', 'All mechanical categories', 250],
    ['Daishen', 'Saudi Arabia', 'All mechanical categories', 500],
    ['Daishen', 'Iraq', 'All mechanical categories', 300],
    ['HEISCO', 'Kuwait & Saudi Arabia', 'All mechanical categories', 400],
    ['Kukjee Plant', 'Saudi Arabia', 'All mechanical categories', 200],
];
$countries = ['Russia', 'Saudi Arabia', 'UAE', 'Qatar', 'Oman', 'Kuwait', 'Bahrain', 'Iraq', 'Egypt', 'Poland', 'Hungary', 'Croatia', 'Lithuania', 'South Korea', 'Guyana'];
$roles = ['TIG Welders', 'MIG / MAG Welders', 'ARC Welders', 'Dolly Mix Welders', 'Alloy Welders (Titanium, Copper, Bronze, Brass)', 'Pipe Fitters', 'Structural Fitters', 'Fabricators', 'Riggers', 'Scaffolders', 'Electricians', 'Painters & Blasters', 'QA/QC Inspectors', 'NDT Technicians'];
require __DIR__ . '/includes/header.php';
page_banner('Placements', 'Licensed overseas recruitment: ' . number_format((int) setting('stat_deployed')) . '+ workers placed with ' . setting('stat_clients') . '+ client companies in ' . setting('stat_countries') . ' countries.', [], [
    'meta' => [['award', 'Recruitment licence ' . setting('license_no')]],
]);
?>
<section class="stats" style="margin-top:0;padding-top:40px">
  <div class="container">
    <div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
      <div class="stat"><strong data-count="<?= (int) setting('stat_deployed') ?>" data-suffix="+"><?= number_format((int) setting('stat_deployed')) ?>+</strong><span>Workers Placed Abroad</span></div>
      <div class="stat"><strong data-count="<?= (int) setting('stat_clients') ?>" data-suffix="+"><?= number_format((int) setting('stat_clients')) ?>+</strong><span>Client Companies</span></div>
      <div class="stat"><strong data-count="<?= (int) setting('stat_countries') ?>" data-suffix=""><?= number_format((int) setting('stat_countries')) ?></strong><span>Countries</span></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container split" style="align-items:start">
    <div>
      <span class="eyebrow">How We Help</span>
      <h2>From Training to an Overseas Job</h2>
      <p>VESCO Recruitment &amp; Consultancy is our own licensed recruiting agency. Clients test and interview candidates at our campus, so trained candidates go straight from the booth to selection.</p>
      <ul class="ticks">
        <li><?= icon('check', 16) ?>Local and abroad placement services</li>
        <li><?= icon('check', 16) ?>Client trade tests and interviews held at our campus</li>
        <li><?= icon('check', 16) ?>Referrals to projects such as steel plants, HPCL and dockyards in India</li>
        <li><?= icon('check', 16) ?>NAKS-approved welders supplied to Russian companies</li>
      </ul>
      <div class="note-box">
        <strong>Service charges</strong>
        <p>No service charge for local placements; local placement is available for about 10 – 15% of candidates. A service charge applies to abroad placements, depending on the company, country and salary.</p>
      </div>
    </div>
    <div>
      <h3>Trades We Place</h3>
      <div class="chips" style="justify-content:flex-start;margin-bottom:30px"><?php foreach ($roles as $r): ?><span class="chip"><?= icon('brief', 16) ?><?= e($r) ?></span><?php endforeach; ?></div>
      <h3>Countries</h3>
      <div class="chips" style="justify-content:flex-start"><?php foreach ($countries as $c): ?><span class="chip"><?= icon('pin', 16) ?><?= e($c) ?></span><?php endforeach; ?></div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head center"><span class="eyebrow">Our Clients</span><h2>Major Overseas Clients</h2><p>Companies we have supplied trained manpower to, and the number of workers placed.</p></div>
    <div class="table-card">
      <div class="table-scroll">
        <table class="data-table">
          <thead><tr><th>#</th><th>Client</th><th>Country</th><th>Categories supplied</th><th class="num">Workers</th></tr></thead>
          <tbody>
            <?php foreach ($clients as $i => [$name, $country, $cats, $qty]): ?>
              <tr><td class="muted"><?= $i + 1 ?></td><td><strong><?= e($name) ?></strong></td><td><?= e($country) ?></td><td><?= e($cats) ?></td><td class="num"><?= number_format($qty) ?></td></tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot><tr><td></td><td colspan="3"><strong>Total</strong></td><td class="num"><strong><?= number_format(array_sum(array_column($clients, 3))) ?></strong></td></tr></tfoot>
        </table>
      </div>
    </div>
    <p class="center" style="margin-top:24px;font-weight:600;color:var(--navy)">“VESCO is not a vendor, it’s a resource.”</p>
  </div>
</section>
<?php if ($testimonials): ?>
<section class="section">
  <div class="container">
    <div class="section-head center"><span class="eyebrow">Success Stories</span><h2>Where Our Trainees Are Now</h2></div>
    <div class="grid g2"><?php foreach ($testimonials as $t) include __DIR__ . '/includes/testimonial-card.php'; ?></div>
  </div>
</section>
<?php endif; ?>
<?php include __DIR__ . '/includes/cta.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
