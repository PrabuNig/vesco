<?php
/**
 * Admin layout, top half.
 * @var string $adminTitle     page title
 * @var string $adminNav       active menu key
 * @var string $adminSubtitle  optional line under the title
 * @var string $adminActions   optional trusted HTML for the buttons on the right of the title bar
 * @var array  $adminCrumb     optional [label, href] link shown above the title
 */
$adminTitle    = $adminTitle ?? 'Dashboard';
$adminNav      = $adminNav ?? '';
$adminSubtitle = $adminSubtitle ?? '';
$adminActions  = $adminActions ?? '';
$adminCrumb    = $adminCrumb ?? null;
$newAdm = (int) val("SELECT COUNT(*) FROM admissions WHERE status='new'");
$newEnq = (int) val("SELECT COUNT(*) FROM enquiries WHERE status='new'");
$menu = [
    'Overview' => [
        'dashboard' => ['Dashboard', 'admin/index.php', 0, 'grid'],
    ],
    'Leads' => [
        'admissions' => ['Admissions', 'admin/leads.php?type=admissions', $newAdm, 'file'],
        'enquiries'  => ['Enquiries', 'admin/leads.php?type=enquiries', $newEnq, 'inbox'],
    ],
    'Website content' => [
        'courses'           => ['Courses', 'admin/crud.php?t=courses', 0, 'flame'],
        'course_categories' => ['Course Categories', 'admin/crud.php?t=course_categories', 0, 'folder'],
        'services'          => ['Services', 'admin/crud.php?t=services', 0, 'tool'],
        'gallery'           => ['Gallery', 'admin/crud.php?t=gallery', 0, 'image'],
        'posts'             => ['Blog Posts', 'admin/crud.php?t=posts', 0, 'edit'],
        'testimonials'      => ['Testimonials', 'admin/crud.php?t=testimonials', 0, 'quote'],
        'faqs'              => ['FAQs', 'admin/crud.php?t=faqs', 0, 'help'],
    ],
    'System' => [
        'settings' => ['Site Settings', 'admin/settings.php', 0, 'gear'],
        'password' => ['Change Password', 'admin/password.php', 0, 'key'],
    ],
];
$me = admin()['name'] ?? 'Admin';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?= e($adminTitle) ?> · Admin · <?= e(setting('site_name')) ?></title>
<link rel="icon" href="<?= e(asset('img/favicon.png')) ?>" type="image/png">
<link rel="apple-touch-icon" href="<?= e(asset('img/apple-touch-icon.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('admin/admin.css') . '?v=' . filemtime(ROOT_PATH . '/admin/admin.css')) ?>">
</head>
<body>
<div class="layout">
  <aside class="side" id="side" aria-label="Admin menu">
    <a class="side-brand" href="<?= e(url('admin/index.php')) ?>">
      <img src="<?= e(asset('img/brand/vesco-robotic-welding-institute.png')) ?>" alt="" width="40" height="40">
      <span><?= e(setting('site_name')) ?><small>Admin Panel</small></span>
    </a>
    <nav class="side-nav">
      <?php foreach ($menu as $group => $items): ?>
        <div class="side-group"><?= e($group) ?></div>
        <?php foreach ($items as $key => [$label, $href, $count, $ic]): ?>
          <a href="<?= e(url($href)) ?>" class="side-link<?= $adminNav === $key ? ' active' : '' ?>"<?= $adminNav === $key ? ' aria-current="page"' : '' ?>>
            <?= icon($ic, 18) ?><span><?= e($label) ?></span><?php if ($count): ?><b class="count" title="<?= $count ?> new"><?= $count ?></b><?php endif; ?>
          </a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>
    <div class="side-foot">
      <a class="side-link" href="<?= e(url()) ?>" target="_blank" rel="noopener"><?= icon('external', 18) ?><span>View website</span></a>
    </div>
  </aside>
  <div class="side-backdrop" id="sideBackdrop" hidden></div>

  <div class="main">
    <header class="topnav">
      <button class="icon-btn menu-btn" id="menuBtn" aria-label="Open menu" aria-controls="side" aria-expanded="false"><?= icon('menu', 22) ?></button>
      <div class="topnav-spacer"></div>
      <div class="user-menu">
        <button class="user-btn" id="userBtn" aria-haspopup="menu" aria-expanded="false">
          <span class="avatar"><?= e(initials($me)) ?></span><span class="user-name"><?= e($me) ?></span><?= icon('arrow', 14) ?>
        </button>
        <div class="user-pop" id="userPop" role="menu" hidden>
          <div class="user-pop-head"><strong><?= e($me) ?></strong><small>Administrator</small></div>
          <a role="menuitem" href="<?= e(url()) ?>" target="_blank" rel="noopener"><?= icon('external', 16) ?> View website</a>
          <a role="menuitem" href="<?= e(url('admin/password.php')) ?>"><?= icon('key', 16) ?> Change password</a>
          <form method="post" action="<?= e(url('admin/logout.php')) ?>"><?= csrf_field() ?><button role="menuitem" class="danger"><?= icon('logout', 16) ?> Log out</button></form>
        </div>
      </div>
    </header>

    <div class="content">
      <div class="page-head">
        <div>
          <?php if ($adminCrumb): ?><a class="crumb" href="<?= e($adminCrumb[1]) ?>"><?= icon('back', 15) ?> <?= e($adminCrumb[0]) ?></a><?php endif; ?>
          <h1><?= e($adminTitle) ?></h1>
          <?php if ($adminSubtitle): ?><p class="page-sub"><?= $adminSubtitle ?></p><?php endif; ?>
        </div>
        <?php if ($adminActions): ?><div class="page-actions"><?= $adminActions ?></div><?php endif; ?>
      </div>
      <div class="toasts" id="toasts" aria-live="polite"><?= flashes() ?></div>
