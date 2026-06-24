<?php

require_once __DIR__ . '/../config/database.php';

class Reserva {

    public static function getAll($filters = []) {
        $sql = "SELECT r.*, t.titulo as tour_nombre FROM reservas r LEFT JOIN tours t ON r.tour_id = t.id WHERE 1=1";
        $params = [];

        if (!empty($filters['estado'])) {
            $sql .= " AND r.estado = ?";
            $params[] = $filters['estado'];
        }
        if (!empty($filters['fecha_desde'])) {
            $sql .= " AND r.fecha_tour >= ?";
            $params[] = $filters['fecha_desde'];
        }
        if (!empty($filters['fecha_hasta'])) {
            $sql .= " AND r.fecha_tour <= ?";
            $params[] = $filters['fecha_hasta'];
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (r.nombre_cliente LIKE ? OR r.email_cliente LIKE ? OR r.codigo LIKE ?)";
            $params[] = "%{$filters['search']}%";
            $params[] = "%{$filters['search']}%";
            $params[] = "%{$filters['search']}%";
        }

        $sql .= " ORDER BY r.created_at DESC";
        return Database::fetchAll($sql, $params);
    }

    public static function getById($id) {
        return Database::fetch(
            "SELECT r.*, t.titulo as tour_nombre FROM reservas r LEFT JOIN tours t ON r.tour_id = t.id WHERE r.id = ?",
            [$id]
        );
    }

    public static function create($data) {
        if (empty($data['codigo'])) {
            $data['codigo'] = 'RES-' . strtoupper(uniqid());
        }
        return Database::insert(
            "INSERT INTO reservas (codigo, lead_id, tour_id, nombre_cliente, email_cliente, telefono_cliente, num_personas, fecha_tour, hora_tour, precio_unitario, precio_total, metodo_pago, estado, notas) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['codigo'], $data['lead_id'] ?? null, $data['tour_id'],
                $data['nombre_cliente'], $data['email_cliente'] ?? null,
                $data['telefono_cliente'] ?? null, $data['num_personas'] ?? 1,
                $data['fecha_tour'] ?? null, $data['hora_tour'] ?? null,
                $data['precio_unitario'] ?? null, $data['precio_total'] ?? null,
                $data['metodo_pago'] ?? null, $data['estado'] ?? 'pendiente',
                $data['notas'] ?? null
            ]
        );
    }

    public static function update($id, $data) {
        return Database::update(
            "UPDATE reservas SET lead_id=?, tour_id=?, nombre_cliente=?, email_cliente=?, telefono_cliente=?, num_personas=?, fecha_tour=?, hora_tour=?, precio_unitario=?, precio_total=?, metodo_pago=?, estado=?, notas=? WHERE id=?",
            [
                $data['lead_id'] ?? null, $data['tour_id'], $data['nombre_cliente'],
                $data['email_cliente'] ?? null, $data['telefono_cliente'] ?? null,
                $data['num_personas'] ?? 1, $data['fecha_tour'] ?? null,
                $data['hora_tour'] ?? null, $data['precio_unitario'] ?? null,
                $data['precio_total'] ?? null, $data['metodo_pago'] ?? null,
                $data['estado'] ?? 'pendiente', $data['notas'] ?? null, $id
            ]
        );
    }

    public static function delete($id) {
        return Database::delete("DELETE FROM reservas WHERE id = ?", [$id]);
    }

    public static function getEstadisticas() {
        $porEstado = Database::fetchAll(
            "SELECT estado, COUNT(*) as cantidad, COALESCE(SUM(precio_total), 0) as total FROM reservas GROUP BY estado"
        );
        $total = Database::count("SELECT COUNT(*) FROM reservas");
        $ingresosTotal = Database::count("SELECT COALESCE(SUM(precio_total), 0) FROM reservas WHERE estado IN ('confirmada', 'completada')");

        $result = [
            'total' => $total,
            'ingresos_total' => $ingresosTotal,
            'por_estado' => []
        ];

        foreach ($porEstado as $row) {
            $result['por_estado'][$row['estado']] = [
                'cantidad' => $row['cantidad'],
                'total' => $row['total']
            ];
        }

        return $result;
    }
}
