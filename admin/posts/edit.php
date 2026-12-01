<?php
declare(strict_types=1);
$postId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
require __DIR__ . '/form.php';
