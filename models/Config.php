<?php

require_once __DIR__ . '/../config/database.php';

class Config {

    public static function getAll() {
        $rows = Database::fetchAll("SELECT clave, valor FROM config");
        $config = [];
        foreach ($rows as $row) {
            $config[$row['clave']] = $row['valor'];
        }
        return $config;
    }

    public static function get($clave, $default = '') {
        $result = Database::fetch("SELECT valor FROM config WHERE clave = ?", [$clave]);
        return $result ? $result['valor'] : $default;
    }

    public static function set($clave, $valor) {
        return Database::insert(
            "INSERT INTO config (clave, valor) VALUES (?, ?) ON DUPLICATE KEY UPDATE valor = ?",
            [$clave, $valor, $valor]
        );
    }

    public static function saveMultiple($data) {
        foreach ($data as $clave => $valor) {
            self::set($clave, $valor);
        }
        return true;
    }
}
