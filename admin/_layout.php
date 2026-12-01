<?php
function admin_header(string $title, string $active = ''): void
{
    $admin = current_admin();
    ?>
    <!doctype html>
    <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?= e($title) ?> · SWD Blog Admin</title>
      <link rel="stylesheet" href="<?= e(site_url('/assets/style.css')) ?>">
    </head>
    <body class="admin-body">
    <div class="admin-shell">
      <aside class="admin-sidebar">
        <a class="brand" href="<?= e(site_url('/admin/')) ?>">swd<span>.</span>blog</a>
        <nav aria-label="Admin navigation">
          <a class="<?= $active === 'dashboard' ? 'active' : '' ?>" href="<?= e(site_url('/admin/')) ?>">Dashboard</a>
          <a class="<?= $active === 'posts' ? 'active' : '' ?>" href="<?= e(site_url('/admin/posts/')) ?>">Posts</a>
          <a class="<?= $active === 'categories' ? 'active' : '' ?>" href="<?= e(site_url('/admin/categories/')) ?>">Categories</a>
          <a href="<?= e(site_url('/')) ?>">View site</a>
          <form class="logout-link" method="post" action="<?= e(site_url('/admin/logout.php')) ?>">
            <?= csrf_field() ?>
            <button type="submit" class="text-button" style="color:#c3d6d1;padding:11px 12px">Logout</button>
          </form>
        </nav>
      </aside>
      <main class="admin-main">
        <div class="admin-topbar"><div><h1><?= e($title) ?></h1><p>Signed in as <?= e($admin['name'] ?? '') ?></p></div></div>
        <?php render_flash(); ?>
        <div class="admin-content">
    <?php
}

function admin_footer(): void
{
    ?>
        </div>
      </main>
    </div>
    </body>
    </html>
    <?php
}
