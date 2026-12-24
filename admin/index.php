<?php
require_once __DIR__ . '/_bootstrap.php';
require_admin();
$adminNav = 'dashboard';

$monthStart = date('Y-m-01');
$prevStart  = date('Y-m-01', strtotime('first day of last month'));
$countSince = fn(string $from, ?string $to = null) =>
    (int) val('SELECT (SELECT COUNT(*) FROM admissions WHERE created_at >= ?' . ($to ? ' AND created_at < ?' : '') . ')
             + (SELECT COUNT(*) FROM enquiries  WHERE created_at >= ?' . ($to ? ' AND created_at < ?' : '') . ')',
        $to ? [$from, $to, $from, $to] : [$from, $from]);

$newAdm    = (int) val("SELECT COUNT(*) FROM admissions WHERE status='new'");
$newEnq    = (int) val("SELECT COUNT(*) FROM enquiries WHERE status='new'");
$thisMonth = $countSince($monthStart);
$lastMonth = $countSince($prevStart, $monthStart);
$enrolled  = (int) val("SELECT COUNT(*) FROM admissions WHERE status='enrolled'");

// Leads per day for the last 14 days
$days = [];
for ($i = 13; $i >= 0; $i--) $days[date('Y-m-d', strtotime("-$i day"))] = ['a' => 0, 'e' => 0];
foreach (rows("SELECT DATE(created_at) d, COUNT(*) n FROM admissions WHERE created_at >= ? GROUP BY d", [array_key_first($days)]) as $r) if (isset($days[$r['d']])) $days[$r['d']]['a'] = (int) $r['n'];
foreach (rows("SELECT DATE(created_at) d, COUNT(*) n FROM enquiries WHERE created_at >= ? GROUP BY d", [array_key_first($days)]) as $r) if (isset($days[$r['d']])) $days[$r['d']]['e'] = (int) $r['n'];
$peak = max(1, ...array_values(array_map(fn($d) => $d["a"] + $d["e"], $days)));
$total14 = array_sum(array_map(fn($d) => $d['a'] + $d['e'], $days));

// Leads waiting for a first call, newest first
$followUp = rows("
    (SELECT 'admissions' t, id, full_name name, mobile, created_at, 'Admission' kind,
            (SELECT title FROM courses WHERE id = admissions.course_id) info
       FROM admissions WHERE status='new')
    UNION ALL
    (SELECT 'enquiries' t, id, name, mobile, created_at, CONCAT(UPPER(LEFT(source,1)), SUBSTRING(source,2), ' enquiry') kind, subject info
       FROM enquiries WHERE status='new')
    ORDER BY created_at DESC LIMIT 6");

$sources = rows("SELECT source, COUNT(*) n FROM enquiries GROUP BY source ORDER BY n DESC");
$admTotal = (int) val('SELECT COUNT(*) FROM admissions');
if ($admTotal) $sources[] = ['source' => 'admission form', 'n' => $admTotal];
usort($sources, fn($a, $b) => $b['n'] <=> $a['n']);
$srcMax = max(1, ...array_column($sources, 'n') ?: [1]);

$topCourses = rows('SELECT c.title, COUNT(*) n FROM admissions a JOIN courses c ON c.id=a.course_id GROUP BY c.id, c.title ORDER BY n DESC LIMIT 5');

$hour = (int) date('G');
$adminTitle    = ($hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening')) . ', ' . explode(' ', admin()['name'] ?? 'Admin')[0];
$adminSubtitle = e(date('l, j F Y')) . ' · ' . ($newAdm + $newEnq ? '<strong style="color:var(--orange)">' . ($newAdm + $newEnq) . ' new lead' . ($newAdm + $newEnq === 1 ? '' : 's') . '</strong> waiting for a call.' : 'All leads have been followed up.');
$adminActions  = '<a class="btn btn-light" href="' . e(url('admin/leads.php?type=enquiries')) . '">' . icon('inbox', 18) . ' Enquiries</a>'
               . '<a class="btn" href="' . e(url('admin/leads.php?type=admissions')) . '">' . icon('file', 18) . ' Admissions</a>';

$delta = $lastMonth ? (int) round(($thisMonth - $lastMonth) / $lastMonth * 100) : null;
$kpi = [
    ['file',  '',      $newAdm,    'New admissions', 'admin/leads.php?type=admissions&status=new', $newAdm > 0],
    ['inbox', 'blue',  $newEnq,    'New enquiries',  'admin/leads.php?type=enquiries&status=new', $newEnq > 0],
    ['trend', 'navy',  $thisMonth, 'Leads this month' . ($delta !== null ? ' · ' . ($delta >= 0 ? '+' : '') . $delta . '%' : ''), null, false],
    ['award', 'green', $enrolled,  'Students enrolled', 'admin/leads.php?type=admissions&status=enrolled', false],
];
require __DIR__ . '/_top.php';
?>
<div class="kpis">
  <?php foreach ($kpi as [$ic, $tone, $n, $label, $href, $hot]): $tag = $href ? 'a' : 'div'; ?>
    <<?= $tag ?> class="kpi"<?= $href ? ' href="' . e(url($href)) . '"' : '' ?>>
      <span class="kpi-ic <?= $tone ?>"><?= icon($ic, 22) ?></span>
      <div><strong><?= number_format($n) ?></strong><span><?= e($label) ?></span></div>
      <?php if ($hot): ?><i class="hot" title="Needs attention"></i><?php endif; ?>
    </<?= $tag ?>>
  <?php endforeach; ?>
</div>

<div class="grid-2">
  <div>
    <div class="panel">
      <div class="panel-head">
        <h2><?= icon('trend', 20) ?> Leads in the last 14 days</h2>
        <div class="legend"><span><i></i>Enquiries</span><span><i class="navy"></i>Admissions</span><span><strong style="color:var(--navy)"><?= $total14 ?></strong> total</span></div>
      </div>
      <div class="chart" role="img" aria-label="<?= $total14 ?> leads in the last 14 days">
        <?php foreach ($days as $d => $c): $sum = $c['a'] + $c['e']; ?>
          <div class="chart-col">
            <span class="chart-tip"><?= e(date('D d M', strtotime($d))) ?>: <?= $c['e'] ?> enquir<?= $c['e'] === 1 ? 'y' : 'ies' ?>, <?= $c['a'] ?> admission<?= $c['a'] === 1 ? '' : 's' ?></span>
            <div class="chart-bar<?= $sum ? '' : ' zero' ?>" style="height:<?= $sum ? max(6, round($sum / $peak * 100)) : 2 ?>%">
              <?php if ($c['a']): ?><span class="stack" style="height:<?= round($c['a'] / $sum * 100) ?>%"></span><?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="chart-x"><?php foreach (array_keys($days) as $i => $d): ?><span><?= $i % 2 === 1 ? '' : e(date('j M', strtotime($d))) ?></span><?php endforeach; ?></div>
    </div>

    <div class="panel">
      <div class="panel-head"><h2><?= icon('phone', 20) ?> Needs a call</h2><a class="panel-link" href="<?= e(url('admin/leads.php?type=enquiries&status=new')) ?>">All new leads <?= icon('arrow', 16) ?></a></div>
      <?php if ($followUp): ?>
        <ul class="lead-list">
          <?php foreach ($followUp as $l): $href = url('admin/leads.php?type=' . $l['t'] . '&id=' . $l['id']); ?>
            <li class="lead-item">
              <span class="avatar<?= $l['t'] === 'enquiries' ? ' navy' : '' ?>"><?= e(initials($l['name'])) ?></span>
              <div class="lead-main">
                <a href="<?= e($href) ?>"><?= e($l['name']) ?></a>
                <small><?= e($l['kind']) ?><?= $l['info'] ? ' · ' . e($l['info']) : '' ?> · <?= e(time_ago($l['created_at'])) ?></small>
              </div>
              <div class="quick">
                <a href="<?= e(tel_link($l['mobile'])) ?>" title="Call <?= e($l['mobile']) ?>" aria-label="Call <?= e($l['name']) ?>"><?= icon('phone', 16) ?></a>
                <a class="wa" href="<?= e(wa_chat($l['mobile'], 'Hello ' . $l['name'] . ', this is ' . setting('site_name') . ' about your enquiry.')) ?>" target="_blank" rel="noopener" title="WhatsApp" aria-label="WhatsApp <?= e($l['name']) ?>"><?= whatsapp_icon(17) ?></a>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <div class="empty"><?= icon('check', 40) ?><strong>You're all caught up</strong>New enquiries and applications will appear here.</div>
      <?php endif; ?>
    </div>
  </div>

  <div>
    <div class="panel">
      <div class="panel-head"><h2><?= icon('grid', 20) ?> Quick actions</h2></div>
      <div class="actions-grid">
        <a class="action-tile" href="<?= e(url('admin/crud.php?t=courses&new=1')) ?>"><?= icon('plus', 18) ?> Add course</a>
        <a class="action-tile" href="<?= e(url('admin/crud.php?t=gallery&new=1')) ?>"><?= icon('image', 18) ?> Upload photo</a>
        <a class="action-tile" href="<?= e(url('admin/crud.php?t=posts&new=1')) ?>"><?= icon('edit', 18) ?> Write blog post</a>
        <a class="action-tile" href="<?= e(url('admin/crud.php?t=testimonials&new=1')) ?>"><?= icon('quote', 18) ?> Add testimonial</a>
        <a class="action-tile" href="<?= e(url('admin/settings.php#tab-contact')) ?>"><?= icon('phone', 18) ?> Contact details</a>
        <a class="action-tile" href="<?= e(url('admin/settings.php#tab-brochure')) ?>"><?= icon('download', 18) ?> Brochure PDF</a>
      </div>
    </div>

    <div class="panel">
      <div class="panel-head"><h2><?= icon('inbox', 20) ?> Where leads come from</h2></div>
      <?php if ($sources): ?>
        <ul class="bars">
          <?php foreach ($sources as $s): ?>
            <li><div class="row"><span><?= e(ucfirst($s['source'])) ?></span><strong><?= (int) $s['n'] ?></strong></div><div class="track"><i style="width:<?= round($s['n'] / $srcMax * 100) ?>%"></i></div></li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?><p class="muted" style="margin:0">No leads yet.</p><?php endif; ?>
    </div>

    <?php if ($topCourses): ?>
    <div class="panel">
      <div class="panel-head"><h2><?= icon('flame', 20) ?> Most requested courses</h2></div>
      <ul class="bars">
        <?php $cMax = max(array_column($topCourses, 'n')); foreach ($topCourses as $t): ?>
          <li><div class="row"><span><?= e($t['title']) ?></span><strong><?= (int) $t['n'] ?></strong></div><div class="track"><i style="width:<?= round($t['n'] / $cMax * 100) ?>%"></i></div></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/_bottom.php'; ?>
