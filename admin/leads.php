<?php
require_once __DIR__ . '/_bootstrap.php';
require_admin();

$type = ($_GET['type'] ?? '') === 'enquiries' ? 'enquiries' : 'admissions';
$isAdm = $type === 'admissions';
$self = url('admin/leads.php?type=' . $type);
$typeLabel = $isAdm ? 'Admissions' : 'Enquiries';

/* ---------- Actions ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'update' && $id) {
        $status = in_array($_POST['status'] ?? '', LEAD_STATUSES, true) ? $_POST['status'] : 'new';
        q("UPDATE $type SET status=?, notes=? WHERE id=?", [$status, post('notes', 5000), $id]);
        flash('success', 'Lead updated.');
        // "Save & next" moves on to the next new lead
        if (isset($_POST['next']) && ($next = val("SELECT id FROM $type WHERE status='new' AND id<>? ORDER BY id DESC LIMIT 1", [$id]))) {
            redirect($self . '&id=' . $next);
        }
        redirect($self . '&id=' . $id);
    }
    if ($action === 'delete' && $id) {
        q("DELETE FROM $type WHERE id=?", [$id]);
        flash('success', 'Lead deleted.');
        redirect($self);
    }
}

$select = $isAdm
    ? 'SELECT a.*, a.full_name AS name, c.title AS course FROM admissions a LEFT JOIN courses c ON c.id=a.course_id'
    : 'SELECT a.* FROM enquiries a';

/* ---------- Detail view ---------- */
if (isset($_GET['id'])) {
    $r = row($select . ' WHERE a.id=?', [(int) $_GET['id']]);
    if (!$r) { flash('error', 'Lead not found.'); redirect($self); }
    $fields = $isAdm
        ? ['Course' => $r['course'] ?? '—', 'Mobile' => $r['mobile'], 'Email' => $r['email'], 'Qualification' => $r['qualification'], 'Experience' => $r['experience'], 'Preferred batch' => $r['batch'], 'Accommodation needed' => $r['hostel'] ? 'Yes' : 'No', 'Address' => $r['address'], 'Message' => $r['message']]
        : ['Subject' => $r['subject'], 'Mobile' => $r['mobile'], 'Email' => $r['email'], 'Source page' => ucfirst($r['source']), 'Message' => $r['message']];
    $prev = val("SELECT id FROM $type WHERE id > ? ORDER BY id ASC LIMIT 1", [$r['id']]);
    $next = val("SELECT id FROM $type WHERE id < ? ORDER BY id DESC LIMIT 1", [$r['id']]);
    $waText = 'Hello ' . $r['name'] . ', this is ' . setting('site_name') . ' about your ' . ($isAdm ? 'admission application' . ($r['course'] ? ' for ' . $r['course'] : '') : 'enquiry') . '.';

    $adminTitle = $r['name'];
    $adminNav = $type;
    $adminCrumb = [$typeLabel, $self];
    $adminSubtitle = ($isAdm ? 'Admission application' : 'Enquiry') . ' #' . (int) $r['id'] . ' · received ' . e(date('d M Y, h:i A', strtotime($r['created_at'])));
    $adminActions = ($prev ? '<a class="btn btn-light btn-icon" href="' . e($self . '&id=' . $prev) . '" title="Newer lead" aria-label="Newer lead">' . icon('back', 16) . '</a>' : '')
                  . ($next ? '<a class="btn btn-light btn-icon" href="' . e($self . '&id=' . $next) . '" title="Older lead" aria-label="Older lead">' . icon('arrow', 16) . '</a>' : '');
    require __DIR__ . '/_top.php';
    ?>
    <div class="editor">
      <div>
        <div class="panel">
          <div class="lead-hero">
            <span class="avatar lg<?= $isAdm ? '' : ' navy' ?>"><?= e(initials($r['name'])) ?></span>
            <div>
              <h2><?= e($r['name']) ?></h2>
              <div class="meta"><?= status_badge($r['status']) ?><span><?= e(time_ago($r['created_at'])) ?></span><?php if (!$isAdm): ?><span>from the <?= e($r['source']) ?> page</span><?php endif; ?></div>
            </div>
          </div>
          <div class="contact-actions">
            <a class="btn" href="<?= e(tel_link($r['mobile'])) ?>"><?= icon('phone', 18) ?> Call <?= e($r['mobile']) ?></a>
            <a class="btn btn-wa" target="_blank" rel="noopener" href="<?= e(wa_chat($r['mobile'], $waText)) ?>"><?= whatsapp_icon(18) ?> WhatsApp</a>
            <?php if ($r['email']): ?><a class="btn btn-light" href="mailto:<?= e($r['email']) ?>"><?= icon('mail', 18) ?> Email</a><?php endif; ?>
          </div>
        </div>
        <div class="panel">
          <h2>Details</h2>
          <dl class="dl"><?php foreach ($fields as $k => $v): ?><dt><?= e($k) ?></dt><dd><?= (string) $v !== '' ? e((string) $v) : '<span class="muted">—</span>' ?></dd><?php endforeach; ?></dl>
        </div>
      </div>

      <div class="editor-side">
        <form class="panel" method="post" data-guard>
          <?= csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
          <h2>Follow-up</h2>
          <div class="status-pick" role="radiogroup" aria-label="Status">
            <?php foreach (LEAD_STATUS_LABELS as $s => $label): ?>
              <label><input type="radio" name="status" value="<?= $s ?>"<?= $r['status'] === $s ? ' checked' : '' ?>><span class="st-<?= $s ?>"><?= e($label) ?></span></label>
            <?php endforeach; ?>
          </div>
          <label for="notes">Internal notes</label>
          <textarea id="notes" name="notes" data-grow placeholder="e.g. Called on 24 Dec, interested in the January batch, will visit on Monday."><?= e($r['notes']) ?></textarea>
          <div class="help">Only admins see these notes.</div>
          <div class="savebar" style="margin-top:16px">
            <button class="btn" type="submit"><?= icon('check', 16) ?> Save</button>
            <button class="btn btn-light" type="submit" name="next" value="1" title="Save, then open the next new lead">Save &amp; next</button>
          </div>
        </form>
        <form class="panel danger-zone" method="post" data-confirm="Delete the lead from <?= e($r['name']) ?>?">
          <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
          <h2>Delete lead</h2>
          <p>Removes this lead permanently. Use the "Spam" status instead if you only want to hide it.</p>
          <button class="btn btn-danger btn-sm"><?= icon('trash', 16) ?> Delete</button>
        </form>
      </div>
    </div>
    <?php
    require __DIR__ . '/_bottom.php';
    exit;
}

/* ---------- List + filters ---------- */
$where = [];
$params = [];
$status = (string) ($_GET['status'] ?? '');
$search = trim((string) ($_GET['q'] ?? ''));
if ($search !== '') {
    $like = '%' . $search . '%';
    $where[] = $isAdm ? '(a.full_name LIKE ? OR a.mobile LIKE ? OR a.email LIKE ?)' : '(a.name LIKE ? OR a.mobile LIKE ? OR a.email LIKE ? OR a.subject LIKE ?)';
    array_push($params, $like, $like, $like);
    if (!$isAdm) $params[] = $like;
}
// Counts per status for the tabs (they respect the search box)
$searchSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$counts = array_fill_keys(LEAD_STATUSES, 0);
foreach (rows("SELECT a.status, COUNT(*) n FROM $type a" . $searchSql . ' GROUP BY a.status', $params) as $c) $counts[$c['status']] = (int) $c['n'];
$all = array_sum($counts);

if (in_array($status, LEAD_STATUSES, true)) { $where[] = 'a.status=?'; $params[] = $status; } else { $status = ''; }
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

// CSV export of the current filter
if (isset($_GET['export'])) {
    $data = rows($select . $whereSql . ' ORDER BY a.id DESC', $params);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $type . '-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // BOM so Excel reads UTF-8
    $cols = $isAdm
        ? ['id', 'created_at', 'full_name', 'mobile', 'email', 'course', 'qualification', 'experience', 'batch', 'hostel', 'address', 'message', 'status', 'notes']
        : ['id', 'created_at', 'source', 'name', 'mobile', 'email', 'subject', 'message', 'status', 'notes'];
    fputcsv($out, $cols, escape: "");
    foreach ($data as $d) {
        // Prefix cells that start with formula characters so Excel does not execute them.
        fputcsv($out, array_map(fn($c) => preg_match('/^[=+\-@]/', (string) ($d[$c] ?? '')) ? "'" . $d[$c] : ($d[$c] ?? ''), $cols), escape: '');
    }
    exit;
}

$perPage = 25;
$page = max(1, (int) ($_GET['page'] ?? 1));
$total = (int) val("SELECT COUNT(*) FROM $type a" . $whereSql, $params);
$pages = max(1, (int) ceil($total / $perPage));
$page = min($page, $pages);
$list = rows($select . $whereSql . ' ORDER BY a.id DESC LIMIT ' . $perPage . ' OFFSET ' . (($page - 1) * $perPage), $params);
$qs = fn(array $extra) => $self . '&' . http_build_query(array_filter(['status' => $status, 'q' => $search] + $extra, fn($v) => $v !== '' && $v !== null));

$adminTitle = $isAdm ? 'Admission Applications' : 'Enquiries';
$adminSubtitle = $isAdm ? 'Applications sent from the Admissions page.' : 'Messages from the contact, course, homepage and service forms.';
$adminNav = $type;
$adminActions = '<a class="btn btn-light" href="' . e($qs(['export' => 1])) . '">' . icon('download', 18) . ' Export CSV</a>';
require __DIR__ . '/_top.php';
?>
<div class="panel flush">
  <div class="toolbar">
    <nav class="seg" aria-label="Filter by status">
      <a class="<?= $status === '' ? 'on' : '' ?>" href="<?= e($self . ($search !== '' ? '&q=' . urlencode($search) : '')) ?>">All <small><?= $all ?></small></a>
      <?php foreach (LEAD_STATUS_LABELS as $s => $label): ?>
        <a class="<?= $status === $s ? 'on' : '' ?>" href="<?= e($self . '&status=' . $s . ($search !== '' ? '&q=' . urlencode($search) : '')) ?>"><?= e($label) ?> <small><?= $counts[$s] ?></small></a>
      <?php endforeach; ?>
    </nav>
    <form class="search" method="get" role="search">
      <input type="hidden" name="type" value="<?= e($type) ?>"><?php if ($status): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
      <?= icon('search', 17) ?><input type="search" name="q" value="<?= e($search) ?>" placeholder="Search name, mobile, email<?= $isAdm ? '' : ', subject' ?>" aria-label="Search leads">
    </form>
  </div>
  <?php if ($list): ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Name</th><th><?= $isAdm ? 'Course' : 'Subject' ?></th><th class="hide-sm"><?= $isAdm ? 'Qualification' : 'Source' ?></th><th>Received</th><th>Status</th><th class="num">Contact</th></tr></thead>
    <tbody>
    <?php foreach ($list as $r): $href = $self . '&id=' . $r['id']; ?>
      <tr data-href="<?= e($href) ?>">
        <td><div class="person-cell"><span class="avatar<?= $isAdm ? '' : ' navy' ?>"><?= e(initials($r['name'])) ?></span><div><a class="cell-title" href="<?= e($href) ?>"><?= e($r['name']) ?></a><span class="cell-sub"><?= e($r['mobile']) ?></span></div></div></td>
        <td><?= e(mb_strimwidth((string) ($isAdm ? ($r['course'] ?? '—') : $r['subject']), 0, 60, '…')) ?: '<span class="muted">—</span>' ?></td>
        <td class="hide-sm"><?= e($isAdm ? $r['qualification'] : ucfirst($r['source'])) ?></td>
        <td class="nowrap"><?= e(time_ago($r['created_at'])) ?></td>
        <td><?= status_badge($r['status']) ?></td>
        <td><div class="quick" style="justify-content:flex-end">
          <a href="<?= e(tel_link($r['mobile'])) ?>" title="Call" aria-label="Call <?= e($r['name']) ?>"><?= icon('phone', 16) ?></a>
          <a class="wa" href="<?= e(wa_chat($r['mobile'])) ?>" target="_blank" rel="noopener" title="WhatsApp" aria-label="WhatsApp <?= e($r['name']) ?>"><?= whatsapp_icon(17) ?></a>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php else: ?>
    <div class="empty"><?= icon('inbox', 40) ?><strong><?= $search !== '' || $status !== '' ? 'No matching leads' : 'No ' . strtolower($typeLabel) . ' yet' ?></strong><?= $search !== '' || $status !== '' ? 'Try another search or status.' : 'They will appear here as soon as someone fills in a form on the website.' ?></div>
  <?php endif; ?>
  <div class="list-foot">
    <span>Showing <?= $total ? (($page - 1) * $perPage + 1) . '–' . min($total, $page * $perPage) . ' of ' . $total : '0' ?></span>
    <?php if ($pages > 1): ?>
      <div class="pager"><?php for ($i = 1; $i <= $pages; $i++):
          if ($pages > 7 && $i > 2 && $i < $pages - 1 && abs($i - $page) > 1) { if ($i === 3 || $i === $pages - 2) echo '<span>…</span>'; continue; } ?>
        <a class="<?= $i === $page ? 'active' : '' ?>" href="<?= e($qs(['page' => $i])) ?>"<?= $i === $page ? ' aria-current="page"' : '' ?>><?= $i ?></a>
      <?php endfor; ?></div>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/_bottom.php'; ?>
