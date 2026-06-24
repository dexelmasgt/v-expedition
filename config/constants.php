<?php

define('BASE_URL', 'https://www.kreatiflab.com/v-expedition');
define('ADMIN_URL', BASE_URL . '/admin');
define('PUBLIC_URL', BASE_URL . '/public');

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', BASE_URL . '/uploads/');

session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_rol']) && $_SESSION['user_rol'] === 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function assets($path) {
    return BASE_URL . '/assets/' . ltrim($path, '/');
}

function formatCurrency($amount, $currency = 'USD') {
    $symbols = ['USD' => '$', 'GTQ' => 'Q'];
    $symbol = $symbols[$currency] ?? $currency;
    return $symbol . number_format($amount, 2);
}

function slugify($text) {
    $text = preg_replace('/[^\p{L}\p{N}]+/u', '-', $text);
    $text = trim($text, '-');
    $text = strtolower($text);
    return $text;
}

function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function limitText($text, $limit = 100) {
    if (mb_strlen($text) <= $limit) return $text;
    return mb_substr($text, 0, $limit) . '...';
}

function formatDate($date, $format = 'd/m/Y') {
    return $date ? date($format, strtotime($date)) : '-';
}
