<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';

$slug = isset($_GET['slug']) && is_string($_GET['slug']) ? trim($_GET['slug']) : '';
$statement = db()->prepare(
    "SELECT p.*, c.name AS category_name, c.slug AS category_slug, a.name AS author_name
     FROM posts p
     LEFT JOIN categories c ON c.id = p.category_id
     JOIN admins a ON a.id = p.author_id
     WHERE p.slug = :slug AND p.status = 'published'
     LIMIT 1"
);
$statement->execute(['slug' => $slug]);
$post = $statement->fetch();
if (!$post) {
    http_response_code(404);
}
$title = $post ? $post['title'] : 'Article not found';
require __DIR__ . '/partials/header.php';
?>
<main class="article-wrap">
  <?php if (!$post): ?>
    <div class="empty-state"><h1>Article not found</h1><p>This article may have been removed or is not published.</p><a href="<?= e(site_url('/')) ?>">Return to the home page</a></div>
  <?php else: ?>
    <article>
      <a class="back-link" href="<?= e(site_url('/')) ?>">← All articles</a>
      <?php if ($post['category_name']): ?><a class="eyebrow article-category" href="<?= e(site_url('/category.php?slug=' . rawurlencode($post['category_slug']))) ?>"><?= e($post['category_name']) ?></a><?php endif; ?>
      <h1><?= e($post['title']) ?></h1>
      <p class="post-meta">By <?= e($post['author_name']) ?> <span>·</span> <?= e(date('F j, Y', strtotime($post['published_at']))) ?></p>
      <?php if ($post['cover_image']): ?><img class="article-cover" src="<?= e(site_url('/uploads/' . rawurlencode($post['cover_image']))) ?>" alt=""><?php endif; ?>
      <div class="article-body"><?= nl2br(e($post['body'])) ?></div>
    </article>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
