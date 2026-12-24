<?php
require_once __DIR__ . '/includes/functions.php';
$activeNav = 'facilities';
$pageTitle = 'Facilities';
$facilities = [
    ['flame',   (int) setting('stat_booths') . ' Welding Booths', 'Individual booths for TIG, ARC and MIG/MAG practice, also used for client trade tests.'],
    ['layers',  'Fitting & Fabrication Area', 'Gas cutting, plasma cutting, grinding and fit-up for pipe, structural and tank fitting.'],
    ['shield',  'NDT Lab', 'Ultrasonic flaw detectors, MPI machines and LPT kits for NDT training and testing.'],
    ['users',   '5 Interview Cabins', 'Cabins of 10 × 12 ft where overseas clients interview and select candidates.'],
    ['monitor', 'Training Facility', 'Classrooms for theory: welding processes, codes, drawings and NDT methods.'],
    ['home',    'Accommodation', 'Accommodation and utensils are provided during the training. Food is at the candidate\'s cost.'],
    ['ladder',  'Scaffolding & Rigging', 'Scaffolding and rigging material for practical training of scaffolders and riggers.'],
    ['factory', '9,000 sq ft Campus', 'Administration office, training facility, booths and cabins at B-Block, Autonagar.'],
];
$equipment = [
    ['Welding machines: TIG and ARC', '30'],
    ['Welding machines: ARC', '10'],
    ['Welding machines: MIG / MAG', '10'],
    ['Submerged arc welding (SAW)', '1'],
    ['Plasma cutting', '1'],
    ['Airless painting compressor', '1'],
    ['Ultrasonic testing machines', '2'],
    ['Magnetic particle inspection (MPI) machines', '3'],
    ['Liquid penetrant testing (LPT) kits', '2'],
    ['Welding gauges', '1 set'],
    ['Scaffolding material', 'Available'],
    ['Rigging material', 'Available'],
];
require __DIR__ . '/includes/header.php';
page_banner('Our Facilities', 'A 9,000 sq ft campus with welding booths, an NDT lab and interview cabins, so you train and get tested in one place.', [], [
    'meta' => [['flame', setting('stat_booths') . ' welding booths'], ['users', '5 interview cabins'], ['factory', '9,000 sq ft']],
]);
?>
<section class="section">
  <div class="container">
    <div class="grid g4">
      <?php foreach ($facilities as [$ic, $t, $d]): ?>
        <div class="card reveal"><div class="icon-box"><?= icon($ic, 28) ?></div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container split" style="align-items:start">
    <div>
      <span class="eyebrow">Equipment</span>
      <h2>Machines You Will Train On</h2>
      <p>Our main equipment is listed here. We also have all the auxiliary equipment these machines need.</p>
      <p><a href="<?= e(url('gallery.php')) ?>" class="btn btn-ghost">View Photo Gallery</a></p>
    </div>
    <div class="table-card">
      <table class="data-table">
        <thead><tr><th>Equipment</th><th class="num">Quantity</th></tr></thead>
        <tbody>
          <?php foreach ($equipment as [$name, $qty]): ?><tr><td><?= e($name) ?></td><td class="num"><?= e($qty) ?></td></tr><?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/cta.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
