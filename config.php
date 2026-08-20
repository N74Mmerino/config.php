<?php

class database
{
    private static $host = "localhost";
    private static $user = "root";
    private static $pass = "";
    private static $db = "tienda_db";
    public static $error = "";

    public static function conexion()
    {
        $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$db;
        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        ];
        try {
            $pdo = new PDO($dsn, self::$user, self::$pass, $opciones);
        } catch (PDOException $e) {
            self::$error=$e->getMessage();
            return self::$error;
        }
        return $pdo;
    }
}
