<?php

require_once __DIR__ . '/../config/database.php';

class Testimonio {

    public static function getAll($filters = []) {
        $sql = "SELECT * FROM testimonios WHERE 1=1";
        $params = [];

        if (!empty($filters['estado'])) {
            $sql .= " AND estado = ?";
            $params[] = $filters['estado'];
        }
        if (!empty($filters['destacado'])) {
            $sql .= " AND destacado = 1";
        }

        $sql .= " ORDER BY created_at DESC";
        return Database::fetchAll($sql, $params);
    }

    public static function getById($id) {
        return Database::fetch("SELECT * FROM testimonios WHERE id = ?", [$id]);
    }

    public static function getDestacados($limit = 5) {
        return Database::fetchAll(
            "SELECT * FROM testimonios WHERE estado = 'aprobado' AND destacado = 1 ORDER BY created_at DESC LIMIT ?",
            [$limit]
        );
    }

    public static function create($data) {
        return Database::insert(
            "INSERT INTO testimonios (nombre, pais, tour_realizado, foto, testimonio, calificacion, destacado, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['nombre'], $data['pais'] ?? null, $data['tour_realizado'] ?? null,
                $data['foto'] ?? null, $data['testimonio'], $data['calificacion'] ?? 5,
                $data['destacado'] ?? 0, $data['estado'] ?? 'pendiente'
            ]
        );
    }

    public static function update($id, $data) {
        return Database::update(
            "UPDATE testimonios SET nombre=?, pais=?, tour_realizado=?, foto=?, testimonio=?, calificacion=?, destacado=?, estado=? WHERE id=?",
            [
                $data['nombre'], $data['pais'] ?? null, $data['tour_realizado'] ?? null,
                $data['foto'] ?? null, $data['testimonio'], $data['calificacion'] ?? 5,
                $data['destacado'] ?? 0, $data['estado'] ?? 'pendiente', $id
            ]
        );
    }

    public static function delete($id) {
        return Database::delete("DELETE FROM testimonios WHERE id = ?", [$id]);
    }

    public static function count($estado = null) {
        if ($estado) {
            return Database::count("SELECT COUNT(*) FROM testimonios WHERE estado = ?", [$estado]);
        }
        return Database::count("SELECT COUNT(*) FROM testimonios");
    }

    public static function getPendientesCount() {
        return Database::count("SELECT COUNT(*) FROM testimonios WHERE estado = 'pendiente'");
    }
}
