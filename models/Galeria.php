<?php

require_once __DIR__ . '/../config/database.php';

class Galeria {

    public static function getAll($filters = []) {
        $sql = "SELECT g.*, t.titulo as tour_nombre FROM galeria g LEFT JOIN tours t ON g.tour_id = t.id WHERE 1=1";
        $params = [];

        if (!empty($filters['categoria'])) {
            $sql .= " AND g.categoria = ?";
            $params[] = $filters['categoria'];
        }
        if (!empty($filters['tour_id'])) {
            $sql .= " AND g.tour_id = ?";
            $params[] = $filters['tour_id'];
        }
        if (!empty($filters['destacado'])) {
            $sql .= " AND g.destacado = 1";
        }

        $sql .= " ORDER BY g.orden ASC, g.created_at DESC";
        return Database::fetchAll($sql, $params);
    }

    public static function getById($id) {
        return Database::fetch("SELECT * FROM galeria WHERE id = ?", [$id]);
    }

    public static function create($data) {
        return Database::insert(
            "INSERT INTO galeria (titulo, descripcion, imagen, categoria, tour_id, destacado, orden) VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $data['titulo'] ?? null, $data['descripcion'] ?? null,
                $data['imagen'], $data['categoria'] ?? null,
                $data['tour_id'] ?? null, $data['destacado'] ?? 0,
                $data['orden'] ?? 0
            ]
        );
    }

    public static function update($id, $data) {
        return Database::update(
            "UPDATE galeria SET titulo=?, descripcion=?, imagen=?, categoria=?, tour_id=?, destacado=?, orden=? WHERE id=?",
            [
                $data['titulo'] ?? null, $data['descripcion'] ?? null,
                $data['imagen'], $data['categoria'] ?? null,
                $data['tour_id'] ?? null, $data['destacado'] ?? 0,
                $data['orden'] ?? 0, $id
            ]
        );
    }

    public static function delete($id) {
        $item = self::getById($id);
        if ($item && $item['imagen']) {
            $filePath = __DIR__ . '/../uploads/gallery/' . $item['imagen'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        return Database::delete("DELETE FROM galeria WHERE id = ?", [$id]);
    }

    public static function count() {
        return Database::count("SELECT COUNT(*) FROM galeria");
    }
}
