<?php
require_once __DIR__ . '/_bootstrap.php';
require_admin();
$adminTitle = 'Site Settings';
$adminSubtitle = 'Business details used across the whole website.';
$adminNav   = 'settings';

// key => [label, type, help]
$groups = [
    'Brand' => [
        'site_name'        => ['Site name', 'text'],
        'brand_sub'        => ['Logo sub-text', 'text'],
        'tagline'          => ['Tagline (browser title)', 'text'],
        'meta_description' => ['SEO meta description', 'textarea'],
        'footer_about'     => ['Footer about text', 'textarea'],
    ],
    'Contact' => [
        'phone1'           => ['Phone 1', 'text'],
        'phone2'           => ['Phone 2', 'text'],
        'phone3'           => ['More phone numbers', 'text', 'Comma-separated. Shown on the Contact page.'],
        'email'            => ['Email', 'text'],
        'email2'           => ['Recruitment email', 'text', 'Optional second email, shown on the Contact page.'],
        'whatsapp'         => ['WhatsApp number', 'text', 'With country code, digits only, e.g. 918686323540'],
        'whatsapp_message' => ['WhatsApp pre-filled message', 'text'],
        'address'          => ['Address', 'textarea'],
        'hours'            => ['Working hours', 'text'],
        'map_query'        => ['Google Map location', 'text', 'Address or "lat,long" for the contact-page map. Leave empty to hide the map.'],
    ],
    'Social' => [
        'facebook'  => ['Facebook URL', 'text'],
        'instagram' => ['Instagram URL', 'text'],
        'linkedin'  => ['LinkedIn URL', 'text'],
        'youtube'   => ['YouTube URL', 'text'],
    ],
    'About & Stats' => [
        'founded_year'   => ['Founded year', 'text'],
        'about_text'     => ['About text', 'textarea', 'One paragraph per line. The first paragraph also shows on the homepage.'],
        'mission'        => ['Mission', 'textarea'],
        'vision'         => ['Vision', 'textarea'],
        'license_no'     => ['Recruitment licence no.', 'text'],
        'stat_deployed'  => ['Workers deployed abroad', 'text'],
        'stat_clients'   => ['Overseas client companies', 'text'],
        'stat_countries' => ['Countries placed in', 'text'],
        'stat_booths'    => ['Welding booths', 'text'],
    ],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post_csrf();
    $save = db()->prepare('INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value`=VALUES(`value`)');
    foreach ($groups as $items) {
        foreach ($items as $key => $_) {
            $save->execute([$key, post($key, 5000)]);
        }
    }
    try {
        if ($pdf = handle_upload('brochure', 'brochure', ['pdf'])) {
            $old = setting('brochure');
            $save->execute(['brochure', $pdf]);
            if ($old && is_file(UPLOAD_PATH . '/' . $old)) @unlink(UPLOAD_PATH . '/' . $old);
        } elseif (isset($_POST['brochure_remove'])) {
            $save->execute(['brochure', '']);
        }
        flash('success', 'Settings saved.');
    } catch (RuntimeException $ex) {
        flash('error', 'Settings saved, but the brochure was not: ' . $ex->getMessage());
    }
    redirect(url('admin/settings.php'));
}

$tabIcons = ['Brand' => 'award', 'Contact' => 'phone', 'Social' => 'users', 'About & Stats' => 'trend'];
$tabId = fn(string $t) => 'tab-' . trim(preg_replace('/[^a-z]+/', '-', strtolower($t)), '-');
$wide = ['textarea'];
require __DIR__ . '/_top.php';
?>
<form class="settings-panel" method="post" enctype="multipart/form-data" data-guard>
  <?= csrf_field() ?>
  <div data-tabs>
    <div class="tablist" role="tablist" aria-label="Settings sections">
      <?php foreach (array_keys($groups) as $title): ?>
        <button type="button" role="tab" id="<?= $tabId($title) ?>-btn" aria-controls="<?= $tabId($title) ?>"><?= icon($tabIcons[$title] ?? 'gear', 17) ?> <?= e($title) ?></button>
      <?php endforeach; ?>
      <button type="button" role="tab" id="tab-brochure-btn" aria-controls="tab-brochure"><?= icon('download', 17) ?> Brochure</button>
    </div>

    <?php foreach ($groups as $title => $items): ?>
      <section class="panel" role="tabpanel" id="<?= $tabId($title) ?>" aria-labelledby="<?= $tabId($title) ?>-btn">
        <div class="form-grid">
          <?php foreach ($items as $key => $f): $type = $f[1]; $v = setting($key);
              $mode = str_starts_with($key, 'phone') || $key === 'whatsapp' || str_starts_with($key, 'stat_') || $key === 'founded_year' ? ' inputmode="' . ($key === 'phone3' ? 'text' : (str_starts_with($key, 'phone') ? 'tel' : 'numeric')) . '"' : (str_starts_with($key, 'email') ? ' inputmode="email"' : (in_array($key, ['facebook', 'instagram', 'linkedin', 'youtube'], true) ? ' inputmode="url" placeholder="https://"' : '')); ?>
            <div class="field<?= in_array($type, $wide, true) ? ' full' : '' ?>">
              <label for="s-<?= e($key) ?>"><?= e($f[0]) ?></label>
              <?php if ($type === 'textarea'): ?>
                <textarea id="s-<?= e($key) ?>" name="<?= e($key) ?>" data-grow<?= $key === 'meta_description' ? ' data-max="160"' : '' ?>><?= e($v) ?></textarea>
              <?php else: ?>
                <input type="text" id="s-<?= e($key) ?>" name="<?= e($key) ?>" value="<?= e($v) ?>"<?= $mode ?>>
              <?php endif; ?>
              <?php if (!empty($f[2])): ?><div class="help"><?= e($f[2]) ?></div><?php endif; ?>
              <?php if ($key === 'meta_description'): ?><div class="help">Search engines show about 160 characters.</div><?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endforeach; ?>

    <section class="panel" role="tabpanel" id="tab-brochure" aria-labelledby="tab-brochure-btn">
      <p class="muted" style="margin-top:0">When a brochure is uploaded, "Download Brochure" buttons appear on the homepage and the admissions page.</p>
      <?php if ($b = setting('brochure')): ?>
        <div class="file-row">
          <?= icon('file', 28) ?>
          <div style="flex:1;min-width:0"><strong><?= e(basename($b)) ?></strong><span class="cell-sub"><?= is_file(UPLOAD_PATH . '/' . $b) ? e(number_format(filesize(UPLOAD_PATH . '/' . $b) / 1048576, 1)) . ' MB' : 'File missing' ?></span></div>
          <a class="btn btn-light btn-sm" href="<?= e(upload_url($b)) ?>" target="_blank" rel="noopener"><?= icon('eye', 16) ?> View</a>
          <label class="uploader-remove" style="margin:0"><input type="checkbox" name="brochure_remove" value="1"> Remove</label>
        </div>
      <?php endif; ?>
      <div class="uploader">
        <div class="uploader-drop"><?= icon('upload', 26) ?><span><b><?= setting('brochure') ? 'Replace the PDF' : 'Choose a PDF' ?></b> or drag it here</span><span class="uploader-name"></span></div>
        <input type="file" name="brochure" accept=".pdf" aria-label="Brochure PDF">
      </div>
    </section>
  </div>

  <div class="sticky-save savebar">
    <span class="state" data-dirty="You have unsaved changes">One save button covers every tab.</span>
    <button class="btn" type="submit" style="flex:none"><?= icon('check', 16) ?> Save settings</button>
  </div>
</form>
<?php require __DIR__ . '/_bottom.php'; ?>
