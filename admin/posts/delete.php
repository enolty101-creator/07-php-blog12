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
    flash('error', 'Invalid post.');
    redirect('/admin/posts/');
}
$get = db()->prepare('SELECT cover_image FROM posts WHERE id = :id');
$get->execute(['id' => $id]);
$cover = $get->fetchColumn();
$delete = db()->prepare('DELETE FROM posts WHERE id = :id');
$delete->execute(['id' => $id]);
if ($delete->rowCount() > 0) {
    if (is_string($cover) && $cover !== '') {
        $file = APP_ROOT . '/uploads/' . basename($cover);
        if (is_file($file)) {
            unlink($file);
        }
    }
    flash('success', 'Post deleted.');
} else {
    flash('error', 'Post not found.');
}
redirect('/admin/posts/');
