<?php
declare(strict_types=1);
require dirname(__DIR__, 2) . '/app/bootstrap.php';
require_admin();
require dirname(__DIR__) . '/_layout.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$get = db()->prepare('SELECT id, name, slug, description FROM categories WHERE id = :id LIMIT 1');
$get->execute(['id' => $id ?: 0]);
$category = $get->fetch();
if (!$category) {
    http_response_code(404);
    exit('Category not found.');
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = post_value('name');
    $description = post_value('description');
    if ($name === '' || mb_strlen($name, 'UTF-8') > 120) {
        $errors[] = 'Enter a category name no longer than 120 characters.';
    }
    if (!$errors) {
        $baseSlug = slugify($name) ?: 'category';
        $slug = $baseSlug;
        $suffix = 2;
        $check = db()->prepare('SELECT id FROM categories WHERE slug = :slug AND id <> :id LIMIT 1');
        do {
            $check->execute(['slug' => $slug, 'id' => $id]);
            $exists = $check->fetchColumn();
            if ($exists) {
                $slug = $baseSlug . '-' . $suffix++;
            }
        } while ($exists);
        $update = db()->prepare('UPDATE categories SET name = :name, slug = :slug, description = :description WHERE id = :id');
        $update->execute(['name' => $name, 'slug' => $slug, 'description' => $description !== '' ? $description : null, 'id' => $id]);
        flash('success', 'Category updated.');
        redirect('/admin/categories/');
    }
    $category['name'] = $name;
    $category['description'] = $description;
}
admin_header('Edit category', 'categories');
?>
<section class="admin-panel">
  <?php foreach ($errors as $error): ?><div class="notice notice-error"><?= e($error) ?></div><?php endforeach; ?>
  <form class="form-grid" method="post">
    <?= csrf_field() ?>
    <div class="field"><label for="name">Name</label><input class="form-control" id="name" name="name" maxlength="120" required value="<?= e($category['name']) ?>"></div>
    <div class="field"><label for="description">Description (optional)</label><textarea class="form-control" id="description" name="description" rows="4"><?= e($category['description'] ?? '') ?></textarea></div>
    <div class="form-buttons"><button class="button" type="submit">Save changes</button><a class="button button-secondary" href="<?= e(site_url('/admin/categories/')) ?>">Cancel</a></div>
  </form>
</section>
<?php admin_footer(); ?>
