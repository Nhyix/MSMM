<?php
/**
 * ==============================================================================
 * MAHOU SHOUJO MADOKA MAGICA // CONEXIÓN A BASE DE DATOS (PDO SINGLETON)
 * ==============================================================================
 */

declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;

class Database {
    private static ?PDO $instance = null;

    private const HOST = 'localhost';
    private const DBNAME = 'madoka_magica_db';
    private const USER = 'root';
    private const PASS = '';

    private function __construct() {}
    private function __clone() {}

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            try {
                $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::DBNAME . ';charset=utf8mb4';
                self::$instance = new PDO($dsn, self::USER, self::PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                // TODO [FASE 1]: Manejo de error o inicialización guiada
                die('Error al conectar con la base de datos: ' . htmlspecialchars($e->getMessage()));
            }
        }
        return self::$instance;
    }
}
