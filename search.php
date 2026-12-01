<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';

$query = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$posts = [];
if ($query !== '') {
    $statement = db()->prepare(
        "SELECT p.title, p.slug, p.body, p.cover_image, p.published_at, a.name AS author_name,
                c.name AS category_name
         FROM posts p
         JOIN admins a ON a.id = p.author_id
         LEFT JOIN categories c ON c.id = p.category_id
         WHERE p.status = 'published'
           AND MATCH(p.title, p.body) AGAINST (:query IN NATURAL LANGUAGE MODE)
         ORDER BY p.published_at DESC, p.id DESC
         LIMIT 50"
    );
    $statement->execute(['query' => $query]);
    $posts = $statement->fetchAll();
}
$title = $query === '' ? 'Search articles' : 'Search: ' . $query;
require __DIR__ . '/partials/header.php';
?>
<main>
  <div class="section-heading"><div><p class="eyebrow">Search</p><h1>Find an article</h1></div></div>
  <form class="search-form search-page-form" action="<?= e(site_url('/search.php')) ?>" method="get">
    <label class="sr-only" for="search-query">Search articles</label>
    <input id="search-query" type="search" name="q" value="<?= e($query) ?>" placeholder="What are you looking for?" required>
    <button type="submit">Search</button>
  </form>
  <?php if ($query !== ''): ?>
    <p class="muted"><?= count($posts) ?> result<?= count($posts) === 1 ? '' : 's' ?> for “<?= e($query) ?>”</p>
    <?php if (!$posts): ?><div class="empty-state"><p>No matching published articles found.</p></div><?php else: ?>
      <div class="post-grid">
        <?php foreach ($posts as $post): ?>
          <article class="post-card"><?php if ($post['cover_image']): ?><a class="post-image" href="<?= e(site_url('/post.php?slug=' . rawurlencode($post['slug']))) ?>"><img src="<?= e(site_url('/uploads/' . rawurlencode($post['cover_image']))) ?>" alt=""></a><?php endif; ?><div class="post-card-content"><?php if ($post['category_name']): ?><span class="eyebrow"><?= e($post['category_name']) ?></span><?php endif; ?><h2><a href="<?= e(site_url('/post.php?slug=' . rawurlencode($post['slug']))) ?>"><?= e($post['title']) ?></a></h2><p><?= e(excerpt($post['body'])) ?></p><div class="post-meta"><?= e($post['author_name']) ?> <span>·</span> <?= e(date('M j, Y', strtotime($post['published_at']))) ?></div></div></article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
