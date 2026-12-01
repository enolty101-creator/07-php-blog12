<?php
declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';
require_admin();
require __DIR__ . '/_layout.php';

$stats = [
    'posts' => (int) db()->query('SELECT COUNT(*) FROM posts')->fetchColumn(),
    'published' => (int) db()->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn(),
    'categories' => (int) db()->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
];
$recent = db()->query(
    'SELECT p.id, p.title, p.status, p.updated_at, a.name AS author_name
     FROM posts p JOIN admins a ON a.id = p.author_id
     ORDER BY p.updated_at DESC LIMIT 8'
)->fetchAll();
admin_header('Dashboard', 'dashboard');
?>
<section class="stats-grid">
  <div class="stat-card"><strong><?= $stats['posts'] ?></strong><span>Total posts</span></div>
  <div class="stat-card"><strong><?= $stats['published'] ?></strong><span>Published posts</span></div>
  <div class="stat-card"><strong><?= $stats['categories'] ?></strong><span>Categories</span></div>
</section>
<section class="admin-panel">
  <div class="section-heading"><h2>Recent posts</h2><a class="button" href="<?= e(site_url('/admin/posts/create.php')) ?>">New post</a></div>
  <?php if (!$recent): ?><p class="muted">No posts yet. Create your first post to get started.</p><?php else: ?>
    <div class="table-wrap"><table><thead><tr><th>Title</th><th>Status</th><th>Author</th><th>Last updated</th><th></th></tr></thead><tbody>
      <?php foreach ($recent as $post): ?><tr><td><?= e($post['title']) ?></td><td><span class="badge <?= $post['status'] === 'published' ? 'badge-published' : '' ?>"><?= e(ucfirst($post['status'])) ?></span></td><td><?= e($post['author_name']) ?></td><td><?= e(date('M j, Y', strtotime($post['updated_at']))) ?></td><td><a href="<?= e(site_url('/admin/posts/edit.php?id=' . (int) $post['id'])) ?>">Edit</a></td></tr><?php endforeach; ?>
    </tbody></table></div>
  <?php endif; ?>
</section>
<?php admin_footer(); ?>
