<?php
/** @var string $pageTitle  @var string $activeNav  @var string $metaDesc */
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? '';
$activeNav = $activeNav ?? '';
$siteName  = setting('site_name', 'VESCO');
$metaDesc  = $metaDesc ?? setting('meta_description');
$nav = [
    'home'       => ['Home', ''],
    'about'      => ['About', 'about.php'],
    'courses'    => ['Courses', 'courses.php'],
    'testing'    => ['NDT & Testing', 'testing.php'],
    'services'   => ['Services', 'services.php'],
    'facilities' => ['Facilities', 'facilities.php'],
    'placements' => ['Placements', 'placements.php'],
    'gallery'    => ['Gallery', 'gallery.php'],
    'blog'       => ['Blog', 'blog.php'],
    'contact'    => ['Contact', 'contact.php'],
];
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ? $pageTitle . ' | ' . $siteName : $siteName . ' – ' . setting('tagline')) ?></title>
<meta name="description" content="<?= e($metaDesc) ?>">
<?php if (!empty($noindex)): ?><meta name="robots" content="noindex"><?php endif; ?>
<link rel="sitemap" type="application/xml" href="<?= e(url('sitemap.xml')) ?>">
<link rel="icon" href="<?= e(asset('img/favicon.png')) ?>" type="image/png">
<link rel="apple-touch-icon" href="<?= e(asset('img/apple-touch-icon.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body id="top">

<div class="topbar">
  <div class="container topbar-in">
    <div class="topbar-left">
      <a href="<?= e(tel_link(setting('phone1'))) ?>"><?= icon('phone', 15) ?> <?= e(setting('phone1')) ?></a>
      <a href="mailto:<?= e(setting('email')) ?>"><?= icon('mail', 15) ?> <?= e(setting('email')) ?></a>
    </div>
    <div class="topbar-right">
      <span><?= icon('clock', 15) ?> <?= e(setting('hours')) ?></span>
    </div>
  </div>
</div>

<header class="site-header" id="siteHeader">
  <div class="container header-in">
    <a class="brand" href="<?= e(url()) ?>">
      <img class="brand-logo" src="<?= e(asset('img/brand/vesco-robotic-welding-institute.png')) ?>" alt="" width="56" height="56">
      <span class="brand-text"><strong><?= e($siteName) ?></strong><small><?= e(setting('brand_sub')) ?></small></span>
    </a>
    <button class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false"><?= icon('menu', 26) ?></button>
    <nav class="main-nav" id="mainNav">
      <?php foreach ($nav as $key => [$label, $href]): ?>
        <a href="<?= e(url($href)) ?>" class="<?= $activeNav === $key ? 'active' : '' ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
      <a href="<?= e(url('admissions.php')) ?>" class="btn btn-primary btn-sm nav-cta">Enroll Now</a>
    </nav>
  </div>
</header>
<main>
