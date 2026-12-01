<?php
declare(strict_types=1);
require dirname(__DIR__, 2) . '/app/bootstrap.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    flash('error', 'Invalid category.');
    redirect('/admin/categories/');
}
$delete = db()->prepare('DELETE FROM categories WHERE id = :id');
$delete->execute(['id' => $id]);
flash('success', $delete->rowCount() > 0 ? 'Category deleted. Its posts are now uncategorized.' : 'Category not found.');
redirect('/admin/categories/');
