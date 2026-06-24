<?php

require_once __DIR__ . '/../config/database.php';

class Lead {

    public static function getAll($filters = []) {
        $sql = "SELECT * FROM leads WHERE 1=1";
        $params = [];

        if (!empty($filters['estado'])) {
            $sql .= " AND estado = ?";
            $params[] = $filters['estado'];
        }
        if (!empty($filters['fuente'])) {
            $sql .= " AND fuente = ?";
            $params[] = $filters['fuente'];
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (nombre LIKE ? OR email LIKE ? OR telefono LIKE ?)";
            $params[] = "%{$filters['search']}%";
            $params[] = "%{$filters['search']}%";
            $params[] = "%{$filters['search']}%";
        }

        $sql .= " ORDER BY created_at DESC";
        return Database::fetchAll($sql, $params);
    }

    public static function getById($id) {
        return Database::fetch("SELECT * FROM leads WHERE id = ?", [$id]);
    }

    public static function getNewCount() {
        return Database::count("SELECT COUNT(*) FROM leads WHERE estado = 'nuevo'");
    }

    public static function create($data) {
        return Database::insert(
            "INSERT INTO leads (nombre, email, telefono, pais, tour_interes, mensaje, fuente, estado, notas) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['nombre'], $data['email'] ?? null, $data['telefono'] ?? null,
                $data['pais'] ?? null, $data['tour_interes'] ?? null,
                $data['mensaje'] ?? null, $data['fuente'] ?? 'web',
                $data['estado'] ?? 'nuevo', $data['notas'] ?? null
            ]
        );
    }

    public static function update($id, $data) {
        return Database::update(
            "UPDATE leads SET nombre=?, email=?, telefono=?, pais=?, tour_interes=?, mensaje=?, fuente=?, estado=?, notas=? WHERE id=?",
            [
                $data['nombre'], $data['email'] ?? null, $data['telefono'] ?? null,
                $data['pais'] ?? null, $data['tour_interes'] ?? null,
                $data['mensaje'] ?? null, $data['fuente'] ?? 'web',
                $data['estado'] ?? 'nuevo', $data['notas'] ?? null, $id
            ]
        );
    }

    public static function delete($id) {
        return Database::delete("DELETE FROM leads WHERE id = ?", [$id]);
    }

    public static function countByEstado() {
        return Database::fetchAll(
            "SELECT estado, COUNT(*) as cantidad FROM leads GROUP BY estado ORDER BY cantidad DESC"
        );
    }
}
