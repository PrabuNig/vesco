<?php
/**
 * Generic CRUD screen for every content table.
 * Each table is described once in $schema: its fields, list columns and sort order.
 */
require_once __DIR__ . '/_bootstrap.php';
require_admin();

$icons = ['flame', 'layers', 'bolt', 'ladder', 'tool', 'users', 'award', 'brief', 'gear', 'factory', 'shield', 'monitor', 'home', 'star'];
$iconOpts = array_combine($icons, $icons);
$catOpts = fn() => array_column(rows('SELECT id, name FROM course_categories ORDER BY sort'), 'name', 'id');

$schema = [
    'courses' => [
        'label' => 'Courses', 'singular' => 'Course', 'order' => 'category_id, sort, id', 'view' => 'courses/', 'intro' => 'Courses listed on the website, grouped by category.',
        'list' => ['image', 'title', 'category_id', 'duration', 'fee', 'is_featured', 'status'],
        'fields' => [
            'title'       => ['Title', 'text', 'required' => true],
            'category_id' => ['Category', 'select', 'options' => $catOpts, 'required' => true],
            'slug'        => ['URL slug', 'slug', 'from' => 'title', 'help' => 'Left empty, it is made from the title.'],
            'duration'    => ['Duration', 'text', 'help' => 'e.g. 1 – 2 Months'],
            'short_desc'  => ['Short description', 'textarea', 'full' => true, 'max' => 220, 'help' => 'Shown on course cards and in search results.'],
            'description' => ['Full description', 'textarea', 'full' => true, 'help' => 'One paragraph per line.'],
            'syllabus'    => ['Syllabus / what you learn', 'textarea', 'full' => true, 'help' => 'One topic per line.'],
            'eligibility' => ['Eligibility', 'text'],
            'fee'         => ['Fee (₹)', 'number', 'help' => 'Empty hides the fee on the website.'],
            'offer_fee'   => ['Offer fee (₹)', 'number'],
            'image'       => ['Image', 'image'],
            'sort'        => ['Sort order', 'number'],
            'is_featured' => ['Show on homepage (featured)', 'bool'],
            'status'      => ['Active (visible on site)', 'bool', 'default' => 1],
        ],
    ],
    'course_categories' => [
        'label' => 'Course Categories', 'singular' => 'Category', 'order' => 'sort, id', 'view' => 'courses/category/', 'intro' => 'Groups that organise the courses page and the homepage.',
        'list' => ['name', 'icon', 'sort'],
        'fields' => [
            'name'       => ['Name', 'text', 'required' => true],
            'slug'       => ['URL slug', 'slug', 'from' => 'name'],
            'icon'       => ['Icon', 'select', 'options' => $iconOpts],
            'sort'       => ['Sort order', 'number'],
            'summary'    => ['Summary', 'text', 'full' => true],
            'highlights' => ['Homepage highlights', 'textarea', 'full' => true, 'help' => 'One per line (4 recommended).'],
        ],
    ],
    'services' => [
        'label' => 'Services', 'singular' => 'Service', 'order' => 'sort, id', 'intro' => 'Shown on the Services page.',
        'list' => ['title', 'icon', 'sort', 'status'],
        'fields' => [
            'title'       => ['Title', 'text', 'required' => true],
            'icon'        => ['Icon', 'select', 'options' => $iconOpts],
            'description' => ['Description', 'textarea', 'full' => true],
            'sort'        => ['Sort order', 'number'],
            'status'      => ['Active', 'bool', 'default' => 1],
        ],
    ],
    'testimonials' => [
        'label' => 'Testimonials', 'singular' => 'Testimonial', 'order' => 'sort, id', 'intro' => 'Student and employer quotes. Only active ones appear on the website.',
        'list' => ['photo', 'name', 'role', 'rating', 'status'],
        'fields' => [
            'name'    => ['Name', 'text', 'required' => true],
            'role'    => ['Role / company', 'text'],
            'message' => ['Testimonial', 'textarea', 'full' => true, 'required' => true],
            'photo'   => ['Photo', 'image'],
            'rating'  => ['Rating', 'select', 'options' => [5 => '5 stars', 4 => '4 stars', 3 => '3 stars']],
            'sort'    => ['Sort order', 'number'],
            'status'  => ['Active', 'bool', 'default' => 1],
        ],
    ],
    'gallery' => [
        'label' => 'Gallery', 'singular' => 'Photo', 'order' => 'sort, id DESC', 'intro' => 'Photos on the Gallery page. Lower sort numbers appear first.',
        'list' => ['image', 'title', 'category', 'sort'],
        'fields' => [
            'image'    => ['Photo', 'image', 'required' => true],
            'title'    => ['Caption', 'text'],
            'category' => ['Category', 'select', 'options' => ['Workshop' => 'Workshop', 'Classroom' => 'Classroom', 'Testing' => 'Testing', 'Events' => 'Events', 'Hostel' => 'Hostel']],
            'sort'     => ['Sort order', 'number'],
        ],
    ],
    'posts' => [
        'label' => 'Blog Posts', 'singular' => 'Post', 'order' => 'published_at DESC, id DESC', 'view' => 'blog/', 'intro' => 'Articles on the blog, newest first.',
        'list' => ['image', 'title', 'published_at', 'status'],
        'fields' => [
            'title'        => ['Title', 'text', 'required' => true, 'full' => true],
            'slug'         => ['URL slug', 'slug', 'from' => 'title'],
            'published_at' => ['Publish date', 'date', 'required' => true],
            'excerpt'      => ['Excerpt', 'textarea', 'full' => true, 'max' => 300, 'help' => 'Short summary shown on the blog list.'],
            'body'         => ['Body (HTML)', 'html', 'full' => true, 'help' => 'Basic HTML: <p>, <h2>, <ul><li>, <strong>, <a>.'],
            'image'        => ['Cover image', 'image'],
            'status'       => ['Published', 'bool', 'default' => 1],
        ],
    ],
    'faqs' => [
        'label' => 'FAQs', 'singular' => 'FAQ', 'order' => 'page, sort, id', 'intro' => 'Questions and answers shown on the homepage, contact and testing pages.',
        'list' => ['question', 'page', 'sort', 'status'],
        'fields' => [
            'question' => ['Question', 'text', 'required' => true, 'full' => true],
            'answer'   => ['Answer', 'textarea', 'required' => true, 'full' => true],
            'page'     => ['Show on', 'select', 'options' => ['home' => 'Home + Contact', 'testing' => 'Skill Testing']],
            'sort'     => ['Sort order', 'number'],
            'status'   => ['Active', 'bool', 'default' => 1],
        ],
    ],
];

$t = (string) ($_GET['t'] ?? '');
if (!isset($schema[$t])) { http_response_code(404); exit('Unknown section.'); }
$cfg = $schema[$t];
$fields = $cfg['fields'];
$self = url('admin/crud.php?t=' . $t);
$adminNav = $t;

/** Allowed HTML for blog bodies (admins are trusted, but strip scripts and event handlers anyway). */
function clean_html(string $html): string
{
    $html = strip_tags($html, '<p><br><h2><h3><h4><ul><ol><li><strong><b><em><i><a><blockquote><img><table><tr><td><th>');
    $html = preg_replace('/\s+on\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
    return preg_replace('/(href|src)\s*=\s*(["\']?)\s*javascript:[^"\'>\s]*/i', '$1=$2#', $html);
}

function delete_file(?string $rel): void
{
    if ($rel && !str_contains($rel, '..') && is_file(UPLOAD_PATH . '/' . $rel)) @unlink(UPLOAD_PATH . '/' . $rel);
}

/* ---------- Delete ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    require_post_csrf();
    $id = (int) $_POST['id'];
    $old = row("SELECT * FROM `$t` WHERE id=?", [$id]);
    try {
        q("DELETE FROM `$t` WHERE id=?", [$id]);
        foreach ($fields as $name => $f) if ($f[1] === 'image') delete_file($old[$name] ?? null);
        flash('success', $cfg['singular'] . ' deleted.');
    } catch (PDOException $e) {
        flash('error', 'Cannot delete: other records still use this ' . strtolower($cfg['singular']) . ' (for example, courses in this category).');
    }
    redirect($self);
}

/* ---------- Save (create / update) ---------- */
$errors = [];
$errField = [];   // field name => true, to highlight the input
$editing = isset($_GET['edit']) || isset($_GET['new']);
$id = (int) ($_GET['edit'] ?? 0);
$record = $id ? row("SELECT * FROM `$t` WHERE id=?", [$id]) : null;
if ($id && !$record) { flash('error', 'Record not found.'); redirect($self); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    require_post_csrf();
    $data = [];
    $newFiles = [];
    foreach ($fields as $name => $f) {
        [$label, $type] = $f;
        switch ($type) {
            case 'bool':
                $data[$name] = isset($_POST[$name]) ? 1 : 0;
                break;
            case 'number':
                $v = trim((string) ($_POST[$name] ?? ''));
                $data[$name] = $v === '' ? ($name === 'sort' ? 0 : null) : max(0, (int) $v);
                break;
            case 'select':
                $opts = is_callable($f['options']) ? ($f['options'])() : $f['options'];
                $v = (string) ($_POST[$name] ?? '');
                if (!array_key_exists($v, $opts)) { $errors[] = $label . ': please choose a valid option.'; $errField[$name] = true; $v = null; }
                $data[$name] = $v;
                break;
            case 'image':
                try {
                    $file = handle_upload($name, $t);
                } catch (RuntimeException $ex) {
                    $errors[] = $label . ': ' . $ex->getMessage();
                    $errField[$name] = true;
                    $file = null;
                }
                if ($file) { $data[$name] = $file; $newFiles[] = $file; }
                elseif (isset($_POST[$name . '_remove'])) $data[$name] = null;
                elseif (!empty($f['required']) && empty($record[$name])) { $errors[] = $label . ' is required.'; $errField[$name] = true; }
                break;
            case 'html':
                $data[$name] = clean_html((string) ($_POST[$name] ?? ''));
                break;
            case 'date':
                $v = (string) ($_POST[$name] ?? '');
                $data[$name] = preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : date('Y-m-d');
                break;
            default: // text, textarea, slug
                $data[$name] = trim((string) ($_POST[$name] ?? ''));
                if (!empty($f['required']) && $data[$name] === '') { $errors[] = $label . ' is required.'; $errField[$name] = true; }
        }
    }
    foreach ($fields as $name => $f) {
        if ($f[1] === 'slug') {
            $data[$name] = slugify($data[$name] !== '' ? $data[$name] : (string) $data[$f['from']]);
            if (val("SELECT COUNT(*) FROM `$t` WHERE `$name`=? AND id<>?", [$data[$name], $id])) {
                $errors[] = 'The URL slug "' . $data[$name] . '" is already used. Choose another one.';
                $errField[$name] = true;
            }
        }
    }

    if (!$errors) {
        $cols = array_keys($data);
        if ($record) {
            q("UPDATE `$t` SET " . implode(', ', array_map(fn($c) => "`$c`=?", $cols)) . ' WHERE id=?', [...array_values($data), $id]);
            foreach ($fields as $name => $f) {
                if ($f[1] === 'image' && array_key_exists($name, $data) && $record[$name] && $record[$name] !== $data[$name]) delete_file($record[$name]);
            }
        } else {
            q("INSERT INTO `$t` (`" . implode('`,`', $cols) . '`) VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')', array_values($data));
        }
        flash('success', $cfg['singular'] . ' saved.');
        redirect($self);
    }
    foreach ($newFiles as $nf) delete_file($nf);   // keep uploads folder clean when validation fails
    $record = array_merge($record ?? [], $data);
    $editing = true;
}


/* ---------- Render ---------- */
$opts = fn(array $f) => is_callable($f['options']) ? ($f['options'])() : $f['options'];
$titleCol = current(array_intersect(['title', 'name', 'question'], array_keys($fields))) ?: array_key_first($fields);

$val = fn(string $n) => $record[$n] ?? ($fields[$n]['default'] ?? ($fields[$n][1] === 'date' ? date('Y-m-d') : ''));
if ($editing) {
    $recTitle = trim((string) ($record[$titleCol] ?? ''));
    $adminTitle = $id ? ($recTitle !== '' ? mb_strimwidth($recTitle, 0, 70, '…') : 'Edit ' . $cfg['singular']) : 'New ' . strtolower($cfg['singular']);
    $adminCrumb = [$cfg['label'], $self];
    $adminSubtitle = $id ? 'Editing ' . e(strtolower($cfg['singular'])) . ' #' . $id : 'Fill in the details, then save.';
    $slugField = current(array_keys(array_filter($fields, fn($f) => $f[1] === 'slug'))) ?: null;
    $adminActions = ($id && !empty($cfg['view']) && $slugField && !empty($record[$slugField]) && (!isset($fields['status']) || !empty($record['status'])))
        ? '<a class="btn btn-light" target="_blank" rel="noopener" href="' . e(url($cfg['view'] . $record[$slugField])) . '">' . icon('external', 16) . ' View on site</a>' : '';
} else {
    $adminTitle = $cfg['label'];
    $adminSubtitle = e($cfg['intro'] ?? '');
    $adminActions = '<a class="btn" href="' . e($self . '&new=1') . '">' . icon('plus', 18) . ' Add ' . e(strtolower($cfg['singular'])) . '</a>';
}
require __DIR__ . '/_top.php';

/** One form field. */
$field = function (string $name) use ($fields, $val, $opts, $errField, $cfg) {
    $f = $fields[$name];
    [$label, $type] = $f;
    $id = 'f-' . $name;
    $v = (string) $val($name);
    $full = !empty($f['full']) || in_array($type, ['textarea', 'html'], true);
    $cls = 'field' . ($full ? ' full' : '') . (isset($errField[$name]) ? ' has-error' : '');
    echo '<div class="' . $cls . '"><label for="' . e($id) . '">' . e($label) . (!empty($f['required']) ? ' <span class="req">*</span>' : '') . '</label>';
    $req = !empty($f['required']) && $type !== 'image' ? ' required' : '';
    switch ($type) {
        case 'textarea':
        case 'html':
            echo '<textarea id="' . e($id) . '" name="' . e($name) . '"' . ($type === 'html' ? ' class="tall"' : ' data-grow') . (!empty($f['max']) ? ' data-max="' . (int) $f['max'] . '"' : '') . $req . '>' . e($v) . '</textarea>';
            break;
        case 'select':
            echo '<select id="' . e($id) . '" name="' . e($name) . '"' . $req . '>';
            foreach ($opts($f) as $k => $o) echo '<option value="' . e((string) $k) . '"' . ($v === (string) $k ? ' selected' : '') . '>' . e((string) $o) . '</option>';
            echo '</select>';
            break;
        case 'slug':
            $prefix = '/' . ($cfg['view'] ?? '');
            echo '<input id="' . e($id) . '" type="text" name="' . e($name) . '" value="' . e($v) . '" data-slug-from="#f-' . e($f['from']) . '" data-slug-out="#' . e($id) . '-out" placeholder="made from the ' . e(strtolower($fields[$f['from']][0])) . '" pattern="[A-Za-z0-9\- ]*">';
            if (!empty($cfg['view'])) echo '<div class="slug-preview">Website address: ' . e(rtrim(url(''), '/')) . e($prefix) . '<b id="' . e($id) . '-out">' . e($v) . '</b></div>';
            break;
        default:
            $html = $type === 'number' ? 'number' : ($type === 'date' ? 'date' : 'text');
            $input = '<input id="' . e($id) . '" type="' . $html . '" name="' . e($name) . '" value="' . e($v) . '"' . ($type === 'number' ? ' min="0"' : '') . $req . '>';
            echo str_contains($label, '₹') ? '<div class="input-prefix"><span>₹</span>' . $input . '</div>' : $input;
    }
    if (!empty($f['help']) && $type !== 'slug') echo '<div class="help">' . e($f['help']) . '</div>';
    echo '</div>';
};

if ($editing):
    $main = $side = $images = $switches = [];
    foreach ($fields as $name => $f) {
        if ($f[1] === 'bool') $switches[] = $name;
        elseif ($f[1] === 'image') $images[] = $name;
        elseif ($name === 'sort' || $f[1] === 'date') $side[] = $name;
        else $main[] = $name;
    }
?>
  <?php if ($errors): ?>
    <div class="alert alert-error" role="alert"><strong>Please fix <?= count($errors) === 1 ? 'this' : 'these ' . count($errors) . ' problems' ?>:</strong><br><?= implode('<br>', array_map('e', $errors)) ?></div>
  <?php endif; ?>
  <form method="post" enctype="multipart/form-data" action="<?= e($self . ($id ? '&edit=' . $id : '&new=1')) ?>" data-guard novalidate>
    <?= csrf_field() ?><input type="hidden" name="action" value="save">
    <div class="editor">
      <div class="panel">
        <div class="form-grid"><?php foreach ($main as $n) $field($n); ?></div>
      </div>

      <div class="editor-side">
        <div class="panel">
          <h2><?= $id ? 'Save changes' : 'Publish' ?></h2>
          <?php foreach ($switches as $n): $f = $fields[$n]; ?>
            <label class="switch"><span><?= e($f[0]) ?></span><input type="checkbox" name="<?= e($n) ?>" value="1"<?= $val($n) ? ' checked' : '' ?>><span class="track"></span></label>
          <?php endforeach; ?>
          <?php if ($side): ?><div class="form-grid" style="grid-template-columns:1fr;margin:<?= $switches ? '14px' : '0' ?> 0 0"><?php foreach ($side as $n) $field($n); ?></div><?php endif; ?>
          <div class="savebar" style="margin-top:18px">
            <button class="btn" type="submit"><?= icon('check', 16) ?> <?= $id ? 'Save' : 'Create' ?></button>
            <a class="btn btn-light" href="<?= e($self) ?>">Cancel</a>
          </div>
          <div class="kbd"><kbd>Ctrl</kbd> / <kbd>⌘</kbd> + <kbd>S</kbd> saves</div>
        </div>

        <?php foreach ($images as $n): $f = $fields[$n]; $v = (string) $val($n); ?>
          <div class="panel<?= isset($errField[$n]) ? ' has-error' : '' ?>">
            <h2><?= e($f[0]) ?><?= !empty($f['required']) ? ' <span class="req">*</span>' : '' ?></h2>
            <div class="uploader<?= $v ? ' has-img' : '' ?>">
              <img class="uploader-img" src="<?= $v ? e(upload_url($v)) : '' ?>" alt=""<?= $v ? '' : ' hidden' ?>>
              <div class="uploader-drop">
                <?= icon('upload', 26) ?>
                <span><b><?= $v ? 'Replace image' : 'Choose an image' ?></b> or drag it here</span>
                <span class="uploader-name"></span>
              </div>
              <input type="file" name="<?= e($n) ?>" accept=".jpg,.jpeg,.png,.webp" aria-label="<?= e($f[0]) ?>">
              <?php if ($v && empty($f['required'])): ?><label class="uploader-remove"><input type="checkbox" name="<?= e($n) ?>_remove" value="1"> Remove image</label><?php endif; ?>
            </div>
            <div class="help">JPG, PNG or WebP, up to 5 MB. Landscape photos look best.</div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </form>

  <?php if ($id): ?>
    <form class="panel danger-zone editor-foot" method="post" action="<?= e($self) ?>" data-confirm="Delete this <?= e(strtolower($cfg['singular'])) ?> permanently?">
      <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $id ?>">
      <h2>Delete <?= e(strtolower($cfg['singular'])) ?></h2>
      <p>This cannot be undone<?= $images ? '. Its image is deleted too' : '' ?>.</p>
      <button class="btn btn-danger btn-sm"><?= icon('trash', 16) ?> Delete <?= e(strtolower($cfg['singular'])) ?></button>
    </form>
  <?php endif; ?>
<?php else:
    $list = rows("SELECT * FROM `$t` ORDER BY " . $cfg['order']);
    $optCache = [];
    $cols = $cfg['list'];
    $imgCol = in_array($cols[0], ['image', 'photo'], true) ? array_shift($cols) : null;
?>
  <div class="panel flush">
    <?php if ($list): ?>
    <div class="toolbar">
      <div class="search"><?= icon('search', 17) ?><input type="search" data-filter="#crudTable" placeholder="Search <?= e(strtolower($cfg['label'])) ?>…" aria-label="Search <?= e(strtolower($cfg['label'])) ?>"></div>
      <span class="muted"><?= count($list) ?> <?= e(count($list) === 1 ? strtolower($cfg['singular']) : strtolower($cfg['label'])) ?></span>
    </div>
    <div class="table-wrap"><table id="crudTable">
      <thead><tr>
        <?php if ($imgCol): ?><th style="width:80px"><span class="sr-only">Image</span></th><?php endif; ?>
        <?php foreach ($cols as $c): ?><th<?= in_array($fields[$c][1], ['number'], true) ? ' class="num"' : '' ?>><?= e(preg_replace('/\s*\(.*\)$/', '', $fields[$c][0])) ?></th><?php endforeach; ?>
        <th class="num" style="width:110px"><span class="sr-only">Actions</span></th>
      </tr></thead>
      <tbody>
      <?php foreach ($list as $r): $edit = $self . '&edit=' . $r['id']; ?>
        <tr data-href="<?= e($edit) ?>">
          <?php if ($imgCol): ?><td><?= $r[$imgCol] ? '<img class="thumb-sm' . ($imgCol === 'photo' ? ' round' : '') . '" src="' . e(upload_url($r[$imgCol])) . '" alt="" loading="lazy">' : '<span class="thumb-sm' . ($imgCol === 'photo' ? ' round' : '') . '"></span>' ?></td><?php endif; ?>
          <?php foreach ($cols as $c):
              $f = $fields[$c]; $v = $r[$c]; ?>
            <td<?= $f[1] === 'number' ? ' class="num"' : '' ?>><?php
              if ($c === $titleCol) {
                  echo '<a class="cell-title" href="' . e($edit) . '">' . e(mb_strimwidth((string) $v, 0, 80, '…') ?: '(untitled)') . '</a>';
                  if (isset($r['slug']) && $c !== 'slug') echo '<span class="cell-sub">/' . e(($cfg['view'] ?? '') . $r['slug']) . '</span>';
                  continue;
              }
              switch ($f[1]) {
                  case 'bool':
                      echo $v ? '<span class="badge b-ok">' . ($c === 'status' ? ($t === 'posts' ? 'Published' : 'Active') : 'Yes') . '</span>'
                              : '<span class="badge b-muted">' . ($c === 'status' ? ($t === 'posts' ? 'Draft' : 'Hidden') : 'No') . '</span>';
                      break;
                  case 'select':
                      $optCache[$c] ??= $opts($f);
                      echo e((string) ($optCache[$c][$v] ?? $v)); break;
                  case 'number': echo $v === null ? '<span class="muted">—</span>' : e(number_format((int) $v)); break;
                  case 'date':   echo e(date('d M Y', strtotime((string) $v))); break;
                  default:       echo $v === null || $v === '' ? '<span class="muted">—</span>' : e(mb_strimwidth((string) $v, 0, 60, '…'));
              }
            ?></td>
          <?php endforeach; ?>
          <td><div class="row-actions">
            <a class="btn btn-light btn-sm btn-icon" href="<?= e($edit) ?>" title="Edit" aria-label="Edit"><?= icon('edit', 16) ?></a>
            <form method="post" data-confirm="Delete “<?= e(mb_strimwidth((string) $r[$titleCol], 0, 60, '…')) ?>”?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="btn btn-danger btn-sm btn-icon" title="Delete" aria-label="Delete"><?= icon('trash', 16) ?></button></form>
          </div></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <div class="empty" id="noMatch" hidden><?= icon('search', 40) ?><strong>No matches</strong>Try a different word.</div>
    <?php else: ?>
      <div class="empty"><?= icon('folder', 40) ?><strong>No <?= e(strtolower($cfg['label'])) ?> yet</strong>
        <p style="margin:0 0 16px">Add the first <?= e(strtolower($cfg['singular'])) ?> to show it on the website.</p>
        <a class="btn" href="<?= e($self . '&new=1') ?>"><?= icon('plus', 18) ?> Add <?= e(strtolower($cfg['singular'])) ?></a></div>
    <?php endif; ?>
  </div>
<?php endif;
require __DIR__ . '/_bottom.php';
