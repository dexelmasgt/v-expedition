<?php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tour.php';

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    Tour::delete($id);
}

redirect(ADMIN_URL . '/tours/index.php');