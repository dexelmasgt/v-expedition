<?php

class Database {
    private static $host = 'vuxmysql13';
    private static $db = 'v_expedition';
    private static $user = 'vexpedition';
    private static $pass = 'Vexpedition2026@';
    private static $charset = 'utf8mb4';

    private static $pdo = null;

    public static function getConnection() {
        if (self::$pdo === null) {
            try {
                $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$db . ";charset=" . self::$charset;
                self::$pdo = new PDO($dsn, self::$user, self::$pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                die('Error de conexión: ' . $e->getMessage());
            }
        }
        return self::$pdo;
    }

    public static function query($sql, $params = []) {
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetch($sql, $params = []) {
        return self::query($sql, $params)->fetch();
    }

    public static function fetchAll($sql, $params = []) {
        return self::query($sql, $params)->fetchAll();
    }

    public static function insert($sql, $params = []) {
        self::query($sql, $params);
        return self::getConnection()->lastInsertId();
    }

    public static function update($sql, $params = []) {
        return self::query($sql, $params)->rowCount();
    }

    public static function delete($sql, $params = []) {
        return self::query($sql, $params)->rowCount();
    }

    public static function count($sql, $params = []) {
        return self::query($sql, $params)->fetchColumn();
    }
}
