<?php

require_once __DIR__ . '/../config/database.php';

class Categoria {

    public static function getAll() {
        return Database::fetchAll("SELECT * FROM categorias ORDER BY orden ASC, nombre ASC");
    }

    public static function getById($id) {
        return Database::fetch("SELECT * FROM categorias WHERE id = ?", [$id]);
    }

    public static function create($data) {
        if (empty($data['slug'])) {
            $data['slug'] = slugify($data['nombre']);
        }
        return Database::insert(
            "INSERT INTO categorias (nombre, slug, descripcion, orden) VALUES (?, ?, ?, ?)",
            [$data['nombre'], $data['slug'], $data['descripcion'] ?? null, $data['orden'] ?? 0]
        );
    }

    public static function update($id, $data) {
        if (empty($data['slug'])) {
            $data['slug'] = slugify($data['nombre']);
        }
        return Database::update(
            "UPDATE categorias SET nombre=?, slug=?, descripcion=?, orden=? WHERE id=?",
            [$data['nombre'], $data['slug'], $data['descripcion'] ?? null, $data['orden'] ?? 0, $id]
        );
    }

    public static function delete($id) {
        Database::update("UPDATE posts SET categoria_id = NULL WHERE categoria_id = ?", [$id]);
        return Database::delete("DELETE FROM categorias WHERE id = ?", [$id]);
    }

    public static function getPostCount($id) {
        return Database::count("SELECT COUNT(*) FROM posts WHERE categoria_id = ?", [$id]);
    }
}
