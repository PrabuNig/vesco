<?php /** @var array $t  testimonial row */ ?>
<div class="card testi reveal">
  <div class="stars"><?= str_repeat(icon('star', 18), max(1, min(5, (int) $t['rating']))) ?></div>
  <blockquote>“<?= e($t['message']) ?>”</blockquote>
  <div class="person">
    <div class="avatar"><?php if ($t['photo']): ?><img src="<?= e(upload_url($t['photo'])) ?>" alt=""><?php else: ?><?= e(mb_strtoupper(mb_substr($t['name'], 0, 1))) ?><?php endif; ?></div>
    <div><strong><?= e($t['name']) ?></strong><small><?= e($t['role']) ?></small></div>
  </div>
</div>
