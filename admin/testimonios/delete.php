<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Testimonio.php';

$id = $_GET['id'] ?? 0;
$testimonio = Testimonio::getById($id);

if (!$testimonio) {
    redirect(ADMIN_URL . '/testimonios/index.php');
}

Testimonio::delete($id);
redirect(ADMIN_URL . '/testimonios/index.php');
