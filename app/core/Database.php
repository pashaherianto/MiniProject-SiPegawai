<?php
// [A] Koneksi PDO + helper prepared statement.
class Database
{
    private static ?PDO $pdo = null;

    public static function conn(): PDO
    {
        if (self::$pdo === null) {
            $port = defined('DB_PORT') ? DB_PORT : 3306;
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . $port . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$pdo;
    }

    /**
     * Jalankan query dengan parameter binding (WAJIB untuk semua input pengguna).
     * Parameter bisa posisi ([1, 'a']) atau bernama ([':id' => 1]).
     * Integer di-bind sebagai INT, sehingga aman dipakai untuk LIMIT/OFFSET.
     */
    public static function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::conn()->prepare($sql);
        foreach ($params as $k => $v) {
            $tipe = is_int($v) ? PDO::PARAM_INT : (is_null($v) ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $stmt->bindValue(is_int($k) ? $k + 1 : $k, $v, $tipe);
        }
        $stmt->execute();
        return $stmt;
    }

    public static function semua(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function satu(string $sql, array $params = []): ?array
    {
        $baris = self::query($sql, $params)->fetch();
        return $baris === false ? null : $baris;
    }
}
