<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 8;
$statement = db()->prepare(
    "SELECT p.id, p.title, p.slug, p.body, p.cover_image, p.published_at,
            c.name AS category_name, c.slug AS category_slug, a.name AS author_name
     FROM posts p
     LEFT JOIN categories c ON c.id = p.category_id
     JOIN admins a ON a.id = p.author_id
     WHERE p.status = 'published'
     ORDER BY p.published_at DESC, p.id DESC
     LIMIT :limit OFFSET :offset"
);
$statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
$statement->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
$statement->execute();
$posts = $statement->fetchAll();
$categories = db()->query('SELECT name, slug FROM categories ORDER BY name')->fetchAll();
$title = 'Latest articles';
require __DIR__ . '/partials/header.php';
?>
<div class="page-grid">
  <main>
    <div class="section-heading">
      <div><p class="eyebrow">The journal</p><h1>Latest articles</h1></div>
      <form class="search-form" action="<?= e(site_url('/search.php')) ?>" method="get">
        <label class="sr-only" for="site-search">Search articles</label>
        <input id="site-search" type="search" name="q" placeholder="Search articles" required>
        <button type="submit">Search</button>
      </form>
    </div>
    <?php if (!$posts): ?>
      <div class="empty-state"><h2>No published posts yet</h2><p>Check back soon for new articles.</p></div>
    <?php else: ?>
      <div class="post-grid">
        <?php foreach ($posts as $post): ?>
          <article class="post-card">
            <?php if ($post['cover_image']): ?>
              <a class="post-image" href="<?= e(site_url('/post.php?slug=' . rawurlencode($post['slug']))) ?>">
                <img src="<?= e(site_url('/uploads/' . rawurlencode($post['cover_image']))) ?>" alt="">
              </a>
            <?php endif; ?>
            <div class="post-card-content">
              <?php if ($post['category_name']): ?><a class="eyebrow" href="<?= e(site_url('/category.php?slug=' . rawurlencode($post['category_slug']))) ?>"><?= e($post['category_name']) ?></a><?php endif; ?>
              <h2><a href="<?= e(site_url('/post.php?slug=' . rawurlencode($post['slug']))) ?>"><?= e($post['title']) ?></a></h2>
              <p><?= e(excerpt($post['body'])) ?></p>
              <div class="post-meta"><?= e($post['author_name']) ?> <span>·</span> <?= e(date('M j, Y', strtotime($post['published_at']))) ?></div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <?php if ($page > 1): ?><a class="button button-light" href="<?= e(site_url('/?page=' . ($page - 1))) ?>">← Newer posts</a><?php endif; ?>
      <?php if (count($posts) === $perPage): ?><a class="button button-light" href="<?= e(site_url('/?page=' . ($page + 1))) ?>">Older posts →</a><?php endif; ?>
    <?php endif; ?>
  </main>
  <aside class="sidebar-box">
    <p class="eyebrow">Explore</p><h2>Categories</h2>
    <?php if ($categories): ?><ul class="category-list"><?php foreach ($categories as $category): ?><li><a href="<?= e(site_url('/category.php?slug=' . rawurlencode($category['slug']))) ?>"><?= e($category['name']) ?></a></li><?php endforeach; ?></ul><?php else: ?><p class="muted">Categories are coming soon.</p><?php endif; ?>
  </aside>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
