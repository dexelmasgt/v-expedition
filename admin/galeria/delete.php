<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Galeria.php';

$id = $_GET['id'] ?? 0;
$item = Galeria::getById($id);

if (!$item) {
    redirect(ADMIN_URL . '/galeria/index.php');
}

Galeria::delete($id);
redirect(ADMIN_URL . '/galeria/index.php');
