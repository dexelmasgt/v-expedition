<?php

require_once __DIR__ . '/../config/database.php';

class User {

    public static function login($email, $password) {
        $user = Database::fetch(
            "SELECT * FROM users WHERE email = ? AND activo = 1",
            [$email]
        );

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nombre'] = $user['nombre'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_rol'] = $user['rol'];
            return true;
        }
        return false;
    }

    public static function logout() {
        session_destroy();
    }

    public static function getById($id) {
        return Database::fetch("SELECT * FROM users WHERE id = ?", [$id]);
    }

    public static function getAll() {
        return Database::fetchAll("SELECT id, nombre, email, rol, activo, created_at FROM users ORDER BY created_at DESC");
    }

    public static function create($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return Database::insert(
            "INSERT INTO users (nombre, email, password, rol, activo) VALUES (?, ?, ?, ?, ?)",
            [$data['nombre'], $data['email'], $data['password'], $data['rol'] ?? 'editor', $data['activo'] ?? 1]
        );
    }

    public static function updatePassword($id, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        return Database::update("UPDATE users SET password = ? WHERE id = ?", [$hash, $id]);
    }
}
