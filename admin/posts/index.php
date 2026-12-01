<?php
declare(strict_types=1);
require dirname(__DIR__, 2) . '/app/bootstrap.php';
require_admin();
require dirname(__DIR__) . '/_layout.php';

$posts = db()->query(
    'SELECT p.id, p.title, p.status, p.updated_at, c.name AS category_name, a.name AS author_name
     FROM posts p
     LEFT JOIN categories c ON c.id = p.category_id
     JOIN admins a ON a.id = p.author_id
     ORDER BY p.updated_at DESC'
)->fetchAll();
admin_header('Posts', 'posts');
?>
<section class="admin-panel">
  <div class="section-heading"><div><p class="muted">Create, edit, and publish your articles.</p></div><a class="button" href="<?= e(site_url('/admin/posts/create.php')) ?>">New post</a></div>
  <?php if (!$posts): ?><p class="muted">No posts yet. Create your first post.</p><?php else: ?>
    <div class="table-wrap"><table><thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Updated</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($posts as $post): ?>
      <tr><td><?= e($post['title']) ?><small class="muted"><br>By <?= e($post['author_name']) ?></small></td><td><?= e($post['category_name'] ?? '—') ?></td><td><span class="badge <?= $post['status'] === 'published' ? 'badge-published' : '' ?>"><?= e(ucfirst($post['status'])) ?></span></td><td><?= e(date('M j, Y', strtotime($post['updated_at']))) ?></td><td><div class="table-actions"><a href="<?= e(site_url('/admin/posts/edit.php?id=' . (int) $post['id'])) ?>">Edit</a><form method="post" action="<?= e(site_url('/admin/posts/delete.php')) ?>" onsubmit="return confirm('Delete this post? This cannot be undone.');"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $post['id'] ?>"><button class="text-button" type="submit">Delete</button></form></div></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
  <?php endif; ?>
</section>
<?php admin_footer(); ?>
