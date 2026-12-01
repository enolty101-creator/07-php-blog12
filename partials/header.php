<?php $pageTitle = isset($title) ? $title . ' · SWD Blog' : 'SWD Blog'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="<?= e(site_url('/assets/style.css')) ?>">
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?= e(site_url('/')) ?>">swd<span>.</span>blog</a>
    <nav aria-label="Main navigation"><a href="<?= e(site_url('/')) ?>">Articles</a><a href="<?= e(site_url('/admin/login.php')) ?>">Admin</a></nav>
  </div>
</header>
<div class="container site-content">
