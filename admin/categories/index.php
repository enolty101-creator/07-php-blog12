<?php
declare(strict_types=1);
require dirname(__DIR__, 2) . '/app/bootstrap.php';
require_admin();
require dirname(__DIR__) . '/_layout.php';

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
        $check = db()->prepare('SELECT id FROM categories WHERE slug = :slug LIMIT 1');
        do {
            $check->execute(['slug' => $slug]);
            $exists = $check->fetchColumn();
            if ($exists) {
                $slug = $baseSlug . '-' . $suffix++;
            }
        } while ($exists);
        $create = db()->prepare('INSERT INTO categories (name, slug, description) VALUES (:name, :slug, :description)');
        $create->execute(['name' => $name, 'slug' => $slug, 'description' => $description !== '' ? $description : null]);
        flash('success', 'Category created.');
        redirect('/admin/categories/');
    }
}
$categories = db()->query(
    'SELECT c.id, c.name, c.slug, c.description, COUNT(p.id) AS post_count
     FROM categories c LEFT JOIN posts p ON p.category_id = c.id
     GROUP BY c.id ORDER BY c.name'
)->fetchAll();
admin_header('Categories', 'categories');
?>
<section class="admin-panel">
  <h2>Add a category</h2>
  <?php foreach ($errors as $error): ?><div class="notice notice-error"><?= e($error) ?></div><?php endforeach; ?>
  <form class="form-grid" method="post">
    <?= csrf_field() ?>
    <div class="form-row"><div class="field"><label for="name">Name</label><input class="form-control" id="name" name="name" maxlength="120" required value="<?= e(isset($_POST['name']) && is_string($_POST['name']) ? $_POST['name'] : '') ?>"></div><div class="field"><label for="description">Description (optional)</label><input class="form-control" id="description" name="description" value="<?= e(isset($_POST['description']) && is_string($_POST['description']) ? $_POST['description'] : '') ?>"></div></div>
    <div><button class="button" type="submit">Add category</button></div>
  </form>
</section>
<section class="admin-panel">
  <h2>All categories</h2>
  <?php if (!$categories): ?><p class="muted">No categories yet.</p><?php else: ?>
    <div class="table-wrap"><table><thead><tr><th>Name</th><th>Slug</th><th>Posts</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($categories as $category): ?><tr><td><?= e($category['name']) ?></td><td><?= e($category['slug']) ?></td><td><?= (int) $category['post_count'] ?></td><td><div class="table-actions"><a href="<?= e(site_url('/admin/categories/edit.php?id=' . (int) $category['id'])) ?>">Edit</a><form method="post" action="<?= e(site_url('/admin/categories/delete.php')) ?>" onsubmit="return confirm('Delete this category? Posts will become uncategorized.');"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $category['id'] ?>"><button class="text-button" type="submit">Delete</button></form></div></td></tr><?php endforeach; ?>
    </tbody></table></div>
  <?php endif; ?>
</section>
<?php admin_footer(); ?>
