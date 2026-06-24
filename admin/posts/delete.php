<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Post.php';

$id = $_GET['id'] ?? 0;
$post = Post::getById($id);

if (!$post) {
    redirect(ADMIN_URL . '/posts/index.php');
}

Post::delete($id);
redirect(ADMIN_URL . '/posts/index.php');
