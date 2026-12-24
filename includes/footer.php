</main>

<?php
$phone1   = setting('phone1');
$phone2   = setting('phone2');
$email    = setting('email');
$mapLink  = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(setting('site_name') . ', ' . setting('map_query'));
$socials  = array_filter([
    'facebook'  => 'Facebook',
    'instagram' => 'Instagram',
    'linkedin'  => 'LinkedIn',
    'youtube'   => 'YouTube',
], fn($k) => setting($k) !== '', ARRAY_FILTER_USE_KEY);
?>
<footer class="site-footer">
  <!-- Quick contact strip -->
  <div class="container">
    <div class="ft-contact">
      <a class="ft-tile" href="<?= e(tel_link($phone1)) ?>">
        <span class="ft-tile-ic"><?= icon('phone', 22) ?></span>
        <span><small>Call the counsellor</small><strong><?= e($phone1) ?></strong></span>
      </a>
      <a class="ft-tile ft-tile-wa" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
        <span class="ft-tile-ic"><?= whatsapp_icon(24) ?></span>
        <span><small>Chat on WhatsApp</small><strong>Send us a message</strong></span>
      </a>
      <a class="ft-tile" href="mailto:<?= e($email) ?>">
        <span class="ft-tile-ic"><?= icon('mail', 22) ?></span>
        <span><small>Email us</small><strong><?= e($email) ?></strong></span>
      </a>
    </div>
  </div>

  <div class="container footer-grid">
    <div class="ft-brand">
      <a class="brand brand-light" href="<?= e(url()) ?>">
        <img class="brand-logo" src="<?= e(asset('img/brand/vesco-robotic-welding-institute.png')) ?>" alt="" width="64" height="64">
        <span class="brand-text"><strong><?= e(setting('site_name')) ?></strong><small><?= e(setting('brand_sub')) ?></small></span>
      </a>
      <p class="footer-about"><?= e(setting('footer_about')) ?></p>
      <ul class="ft-stats">
        <li><strong><?= number_format((int) setting('stat_deployed')) ?>+</strong><span>Placed abroad</span></li>
        <li><strong><?= (int) setting('stat_clients') ?>+</strong><span>Clients</span></li>
        <li><strong><?= (int) setting('stat_countries') ?></strong><span>Countries</span></li>
      </ul>
      <div class="ft-certs" aria-label="Certifications">
        <img src="<?= e(asset('img/brand/iso-9001-2015.png')) ?>" alt="ISO 9001:2015 certified" width="44" height="44" loading="lazy">
        <img src="<?= e(asset('img/brand/msme.png')) ?>" alt="MSME registered" width="44" height="44" loading="lazy">
        <img src="<?= e(asset('img/brand/vesco-ndt.png')) ?>" alt="VESCO NDT Training and Allied Services" width="44" height="44" loading="lazy">
      </div>
      <?php if ($socials): ?>
        <div class="socials">
          <?php foreach ($socials as $k => $label): ?>
            <a href="<?= e(setting($k)) ?>" target="_blank" rel="noopener" aria-label="<?= e($label) ?>" title="<?= e($label) ?>"><?= icon($k, 18) ?></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <nav aria-label="Footer">
      <h4>Quick Links</h4>
      <ul class="ft-links ft-links-2">
        <?php foreach ([
            'about.php' => 'About Us', 'courses.php' => 'Courses', 'testing.php' => 'NDT & Testing',
            'services.php' => 'Services', 'facilities.php' => 'Facilities', 'placements.php' => 'Placements',
            'gallery.php' => 'Gallery', 'blog.php' => 'Blog', 'admissions.php' => 'Admissions', 'contact.php' => 'Contact',
        ] as $href => $label): ?>
          <li><a href="<?= e(url($href)) ?>"><?= e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div>
      <h4>Popular Courses</h4>
      <ul class="ft-links">
        <?php foreach (rows('SELECT title, slug FROM courses WHERE status=1 AND is_featured=1 ORDER BY sort LIMIT 6') as $fc): ?>
          <li><a href="<?= e(url('course.php?slug=' . urlencode($fc['slug']))) ?>"><?= e($fc['title']) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <a class="ft-more" href="<?= e(url('courses.php')) ?>">View all courses <?= icon('arrow', 16) ?></a>
    </div>

    <div>
      <h4>Visit Us</h4>
      <ul class="footer-contact">
        <li><?= icon('pin', 18) ?><address><?= e(preg_replace('/\s*,?\s*\R\s*/', ', ', trim(setting('address')))) ?></address></li>
        <li><?= icon('clock', 18) ?><span><?= e(setting('hours')) ?></span></li>
        <?php if ($phone2): ?>
          <li><?= icon('phone', 18) ?><span><a href="<?= e(tel_link($phone1)) ?>"><?= e($phone1) ?></a><br><a href="<?= e(tel_link($phone2)) ?>"><?= e($phone2) ?></a></span></li>
        <?php endif; ?>
      </ul>
      <a class="btn btn-sm ft-dir" href="<?= e($mapLink) ?>" target="_blank" rel="noopener"><?= icon('nav', 16) ?> Get Directions</a>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="container footer-bottom-in">
      <span>© <?= date('Y') ?> <?= e(setting('site_name')) ?>. All rights reserved.</span>
      <ul class="ft-legal">
        <li><a href="<?= e(url('privacy.php')) ?>">Privacy Policy</a></li>
        <li><a href="<?= e(url('terms.php')) ?>">Terms &amp; Conditions</a></li>
        <li><a href="<?= e(url('credits.php')) ?>">Photo Credits</a></li>
      </ul>
      <a class="to-top" href="#top" aria-label="Back to top"><?= icon('up', 18) ?></a>
    </div>
  </div>
</footer>

<div class="float-actions">
  <a class="fab fab-call" href="<?= e(tel_link($phone1)) ?>" aria-label="Call us"><?= icon('phone', 22) ?></a>
  <a class="fab fab-wa" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?= whatsapp_icon(30) ?></a>
</div>

<script src="<?= e(asset('js/main.js')) ?>"></script>
</body>
</html>
