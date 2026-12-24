<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Photo Credits';
$credits = require __DIR__ . '/includes/photo-credits.php';
require __DIR__ . '/includes/header.php';
page_banner('Photo Credits', 'Photos on this website are from Wikimedia Commons, used under the licences listed below.', [], ['image' => false]);
?>
<section class="section">
  <div class="container">
    <div class="table-scroll" style="overflow-x:auto">
      <table class="credits">
        <thead><tr><th>Photo</th><th>Original</th><th>Author</th><th>Licence</th><th>Used for</th></tr></thead>
        <tbody>
        <?php foreach ($credits as [$file, $title, $author, $licence, $source, $used]): ?>
          <tr>
            <td><img src="<?= e(upload_url($file)) ?>" alt="" width="96" height="60" loading="lazy" style="object-fit:cover;border-radius:4px"></td>
            <td><a href="<?= e($source) ?>" target="_blank" rel="noopener"><?= e($title) ?></a></td>
            <td><?= e($author) ?></td>
            <td><?= e($licence) ?></td>
            <td><?= e($used) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="form-note">Photos were cropped and resized. Licence texts: <a href="https://creativecommons.org/licenses/" target="_blank" rel="noopener">creativecommons.org/licenses</a>.</p>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
