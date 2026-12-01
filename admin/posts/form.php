<?php
require dirname(__DIR__, 2) . '/app/bootstrap.php';
require_admin();
require dirname(__DIR__) . '/_layout.php';

$editing = isset($postId) && $postId > 0;
$post = [
    'title' => '', 'body' => '', 'category_id' => null, 'status' => 'draft', 'cover_image' => null, 'published_at' => null,
];
if ($editing) {
    $getPost = db()->prepare('SELECT * FROM posts WHERE id = :id LIMIT 1');
    $getPost->execute(['id' => $postId]);
    $found = $getPost->fetch();
    if (!$found) {
        http_response_code(404);
        exit('Post not found.');
    }
    $post = $found;
}
$categories = db()->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $titleValue = post_value('title');
    $bodyValue = post_value('body');
    $status = post_value('status', 'draft');
    $categoryValue = post_value('category_id');
    if ($titleValue === '' || mb_strlen($titleValue, 'UTF-8') > 200) {
        $errors[] = 'Enter a title no longer than 200 characters.';
    }
    if ($bodyValue === '') {
        $errors[] = 'Post content cannot be empty.';
    }
    if (!in_array($status, ['draft', 'published'], true)) {
        $errors[] = 'Choose a valid post status.';
    }
    $categoryId = null;
    if ($categoryValue !== '') {
        if (!ctype_digit($categoryValue)) {
            $errors[] = 'Choose a valid category.';
        } else {
            $categoryId = (int) $categoryValue;
            $checkCategory = db()->prepare('SELECT id FROM categories WHERE id = :id');
            $checkCategory->execute(['id' => $categoryId]);
            if (!$checkCategory->fetchColumn()) {
                $errors[] = 'The selected category no longer exists.';
            }
        }
    }

    $newCover = null;
    if (!$errors) {
        try {
            $newCover = upload_cover($_FILES['cover_image'] ?? []);
        } catch (RuntimeException $exception) {
            $errors[] = $exception->getMessage();
        }
    }

    $post = [
        'title' => $titleValue,
        'body' => $bodyValue,
        'category_id' => $categoryId,
        'status' => $status,
        'cover_image' => $newCover ?? ($post['cover_image'] ?? null),
        'published_at' => $post['published_at'] ?? null,
    ];
    if (!$errors) {
        $baseSlug = slugify($titleValue);
        if ($baseSlug === '') {
            $baseSlug = 'post';
        }
        $candidate = $baseSlug;
        $suffix = 2;
        do {
            $slugCheck = db()->prepare('SELECT id FROM posts WHERE slug = :slug AND (:is_new = 1 OR id <> :exclude_id) LIMIT 1');
            $slugCheck->execute([
                'slug' => $candidate,
                'is_new' => $editing ? 0 : 1,
                'exclude_id' => $editing ? $postId : null,
            ]);
            $conflict = $slugCheck->fetchColumn();
            if ($conflict) {
                $candidate = $baseSlug . '-' . $suffix++;
            }
        } while ($conflict);

        $publishedAt = $status === 'published'
            ? ($post['published_at'] ?: date('Y-m-d H:i:s'))
            : null;
        $cover = $newCover ?? ($post['cover_image'] ?: null);
        if ($editing) {
            $save = db()->prepare(
                'UPDATE posts SET category_id = :category_id, title = :title, slug = :slug, body = :body,
                 status = :status, cover_image = :cover_image, published_at = :published_at WHERE id = :id'
            );
            $save->execute([
                'category_id' => $categoryId, 'title' => $titleValue, 'slug' => $candidate, 'body' => $bodyValue,
                'status' => $status, 'cover_image' => $cover, 'published_at' => $publishedAt, 'id' => $postId,
            ]);
            if ($newCover && !empty($found['cover_image'])) {
                @unlink(APP_ROOT . '/uploads/' . basename($found['cover_image']));
            }
            flash('success', 'Post updated.');
        } else {
            $save = db()->prepare(
                'INSERT INTO posts (category_id, author_id, title, slug, body, status, cover_image, published_at)
                 VALUES (:category_id, :author_id, :title, :slug, :body, :status, :cover_image, :published_at)'
            );
            $save->execute([
                'category_id' => $categoryId, 'author_id' => current_admin()['id'], 'title' => $titleValue,
                'slug' => $candidate, 'body' => $bodyValue, 'status' => $status,
                'cover_image' => $cover, 'published_at' => $publishedAt,
            ]);
            flash('success', 'Post created.');
        }
        redirect('/admin/posts/');
    }
}

admin_header($editing ? 'Edit post' : 'New post', 'posts');
?>
<section class="admin-panel">
  <?php foreach ($errors as $error): ?><div class="notice notice-error"><?= e($error) ?></div><?php endforeach; ?>
  <form class="form-grid" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="field"><label for="title">Title</label><input class="form-control" id="title" name="title" maxlength="200" required value="<?= e((string) $post['title']) ?>"></div>
    <div class="form-row">
      <div class="field"><label for="category_id">Category</label><select class="form-control" id="category_id" name="category_id"><option value="">Uncategorized</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= (int) ($post['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label for="status">Status</label><select class="form-control" id="status" name="status"><option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Draft</option><option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Published</option></select></div>
    </div>
    <div class="field"><label for="body">Content</label><textarea class="form-control" id="body" name="body" rows="14" required><?= e((string) $post['body']) ?></textarea><small>Plain text content. Paragraphs and line breaks are preserved.</small></div>
    <div class="field"><label for="cover_image">Cover image</label><input class="form-control" id="cover_image" name="cover_image" type="file" accept="image/jpeg,image/png,image/gif,image/webp"><small>JPG, PNG, GIF, or WebP; maximum 5 MB.</small><?php if (!empty($post['cover_image'])): ?><small>Current file: <?= e((string) $post['cover_image']) ?></small><?php endif; ?></div>
    <div class="form-buttons"><button class="button" type="submit"><?= $editing ? 'Save changes' : 'Create post' ?></button><a class="button button-secondary" href="<?= e(site_url('/admin/posts/')) ?>">Cancel</a></div>
  </form>
</section>
<?php admin_footer(); ?>
