<?php

require_once __DIR__ . '/../config/database.php';

class Post {

    public static function getAll($filters = []) {
        $sql = "SELECT p.*, c.nombre as categoria_nombre FROM posts p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE 1=1";
        $params = [];

        if (!empty($filters['estado'])) {
            $sql .= " AND p.estado = ?";
            $params[] = $filters['estado'];
        }
        if (!empty($filters['categoria_id'])) {
            $sql .= " AND p.categoria_id = ?";
            $params[] = $filters['categoria_id'];
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (p.titulo LIKE ? OR p.resumen LIKE ?)";
            $params[] = "%{$filters['search']}%";
            $params[] = "%{$filters['search']}%";
        }

        $sql .= " ORDER BY p.created_at DESC";
        return Database::fetchAll($sql, $params);
    }

    public static function getById($id) {
        return Database::fetch(
            "SELECT p.*, c.nombre as categoria_nombre FROM posts p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE p.id = ?",
            [$id]
        );
    }

    public static function getPublished($limit = 10) {
        return Database::fetchAll(
            "SELECT p.*, c.nombre as categoria_nombre FROM posts p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE p.estado = 'publicado' ORDER BY p.fecha_publicacion DESC LIMIT ?",
            [$limit]
        );
    }

    public static function getDestacados($limit = 3) {
        return Database::fetchAll(
            "SELECT p.*, c.nombre as categoria_nombre FROM posts p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE p.estado = 'publicado' AND p.destacado = 1 ORDER BY p.fecha_publicacion DESC LIMIT ?",
            [$limit]
        );
    }

    public static function create($data) {
        if (empty($data['slug'])) {
            $data['slug'] = slugify($data['titulo']);
        }
        return Database::insert(
            "INSERT INTO posts (titulo, slug, resumen, contenido, imagen_destacada, categoria_id, autor, destacado, estado, meta_titulo, meta_descripcion, fecha_publicacion) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['titulo'], $data['slug'], $data['resumen'] ?? null,
                $data['contenido'] ?? null, $data['imagen_destacada'] ?? null,
                $data['categoria_id'] ?? null, $data['autor'] ?? 'V-Expedition',
                $data['destacado'] ?? 0, $data['estado'] ?? 'borrador',
                $data['meta_titulo'] ?? null, $data['meta_descripcion'] ?? null,
                $data['fecha_publicacion'] ?? null
            ]
        );
    }

    public static function update($id, $data) {
        if (empty($data['slug'])) {
            $data['slug'] = slugify($data['titulo']);
        }
        return Database::update(
            "UPDATE posts SET titulo=?, slug=?, resumen=?, contenido=?, imagen_destacada=?, categoria_id=?, autor=?, destacado=?, estado=?, meta_titulo=?, meta_descripcion=?, fecha_publicacion=? WHERE id=?",
            [
                $data['titulo'], $data['slug'], $data['resumen'] ?? null,
                $data['contenido'] ?? null, $data['imagen_destacada'] ?? null,
                $data['categoria_id'] ?? null, $data['autor'] ?? 'V-Expedition',
                $data['destacado'] ?? 0, $data['estado'] ?? 'borrador',
                $data['meta_titulo'] ?? null, $data['meta_descripcion'] ?? null,
                $data['fecha_publicacion'] ?? null, $id
            ]
        );
    }

    public static function delete($id) {
        Database::delete("DELETE FROM posts_tags WHERE post_id = ?", [$id]);
        return Database::delete("DELETE FROM posts WHERE id = ?", [$id]);
    }

    public static function count($estado = null) {
        if ($estado) {
            return Database::count("SELECT COUNT(*) FROM posts WHERE estado = ?", [$estado]);
        }
        return Database::count("SELECT COUNT(*) FROM posts");
    }

    public static function setTags($postId, $tagIds) {
        Database::delete("DELETE FROM posts_tags WHERE post_id = ?", [$postId]);
        foreach ($tagIds as $tagId) {
            Database::insert("INSERT INTO posts_tags (post_id, tag_id) VALUES (?, ?)", [$postId, $tagId]);
        }
    }

    public static function getTags($postId) {
        return Database::fetchAll(
            "SELECT t.* FROM tags t INNER JOIN posts_tags pt ON t.id = pt.tag_id WHERE pt.post_id = ?",
            [$postId]
        );
    }
}
