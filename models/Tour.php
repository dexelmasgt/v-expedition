<?php

require_once __DIR__ . '/../config/database.php';

class Tour {

    public static function getAll($filters = []) {
        $sql = "SELECT * FROM tours WHERE 1=1";
        $params = [];

        if (!empty($filters['estado'])) {
            $sql .= " AND estado = ?";
            $params[] = $filters['estado'];
        }
        if (!empty($filters['categoria'])) {
            $sql .= " AND categoria = ?";
            $params[] = $filters['categoria'];
        }
        if (!empty($filters['destacado'])) {
            $sql .= " AND destacado = 1";
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (titulo LIKE ? OR descripcion_corta LIKE ?)";
            $params[] = "%{$filters['search']}%";
            $params[] = "%{$filters['search']}%";
        }

        $sql .= " ORDER BY orden ASC, created_at DESC";
        return Database::fetchAll($sql, $params);
    }

    public static function getDestacados($limit = 6) {
        return Database::fetchAll(
            "SELECT * FROM tours WHERE destacado = 1 AND estado = 'activo' ORDER BY orden ASC LIMIT ?",
            [$limit]
        );
    }

    public static function getById($id) {
        return Database::fetch("SELECT * FROM tours WHERE id = ?", [$id]);
    }

    public static function getBySlug($slug) {
        return Database::fetch("SELECT * FROM tours WHERE slug = ?", [$slug]);
    }

    public static function create($data) {
        if (empty($data['slug'])) {
            $data['slug'] = slugify($data['titulo']);
        }
        return Database::insert(
            "INSERT INTO tours (titulo, slug, descripcion_corta, descripcion_completa, precio, precio_oferta, moneda, duracion, dias, incluye, no_incluye, itinerario, que_llevar, punto_salida, imagen_principal, imagenes_galeria, video_url, destino, categoria, dificultad, disponible, destacado, estado, orden, meta_titulo, meta_descripcion) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['titulo'], $data['slug'], $data['descripcion_corta'] ?? null,
                $data['descripcion_completa'] ?? null, $data['precio'] ?? 0,
                $data['precio_oferta'] ?? null, $data['moneda'] ?? 'USD',
                $data['duracion'] ?? null, $data['dias'] ?? 1,
                $data['incluye'] ?? null, $data['no_incluye'] ?? null,
                $data['itinerario'] ?? null, $data['que_llevar'] ?? null,
                $data['punto_salida'] ?? null, $data['imagen_principal'] ?? null,
                $data['imagenes_galeria'] ?? null, $data['video_url'] ?? null,
                $data['destino'] ?? null, $data['categoria'] ?? null,
                $data['dificultad'] ?? 'facil', $data['disponible'] ?? 1,
                $data['destacado'] ?? 0, $data['estado'] ?? 'activo',
                $data['orden'] ?? 0, $data['meta_titulo'] ?? null,
                $data['meta_descripcion'] ?? null
            ]
        );
    }

    public static function update($id, $data) {
        if (empty($data['slug'])) {
            $data['slug'] = slugify($data['titulo']);
        }
        return Database::update(
            "UPDATE tours SET titulo=?, slug=?, descripcion_corta=?, descripcion_completa=?, precio=?, precio_oferta=?, moneda=?, duracion=?, dias=?, incluye=?, no_incluye=?, itinerario=?, que_llevar=?, punto_salida=?, imagen_principal=?, imagenes_galeria=?, video_url=?, destino=?, categoria=?, dificultad=?, disponible=?, destacado=?, estado=?, orden=?, meta_titulo=?, meta_descripcion=? WHERE id=?",
            [
                $data['titulo'], $data['slug'], $data['descripcion_corta'] ?? null,
                $data['descripcion_completa'] ?? null, $data['precio'] ?? 0,
                $data['precio_oferta'] ?? null, $data['moneda'] ?? 'USD',
                $data['duracion'] ?? null, $data['dias'] ?? 1,
                $data['incluye'] ?? null, $data['no_incluye'] ?? null,
                $data['itinerario'] ?? null, $data['que_llevar'] ?? null,
                $data['punto_salida'] ?? null, $data['imagen_principal'] ?? null,
                $data['imagenes_galeria'] ?? null, $data['video_url'] ?? null,
                $data['destino'] ?? null, $data['categoria'] ?? null,
                $data['dificultad'] ?? 'facil', $data['disponible'] ?? 1,
                $data['destacado'] ?? 0, $data['estado'] ?? 'activo',
                $data['orden'] ?? 0, $data['meta_titulo'] ?? null,
                $data['meta_descripcion'] ?? null, $id
            ]
        );
    }

    public static function delete($id) {
        return Database::delete("DELETE FROM tours WHERE id = ?", [$id]);
    }

    public static function count($estado = null) {
        if ($estado) {
            return Database::count("SELECT COUNT(*) FROM tours WHERE estado = ?", [$estado]);
        }
        return Database::count("SELECT COUNT(*) FROM tours");
    }
}
