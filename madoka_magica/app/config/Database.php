<?php
namespace App\Config;

use PDO;
use PDOException;
use Exception;

/**
 * Conexión Singleton para el Sistema
 */
class Database {
    private static ?PDO $instance = null;

    private function __construct() {}
    private function __clone() {}

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $dsn = "mysql:host=" . Config::DB_HOST . ";dbname=" . Config::DB_NAME . ";charset=" . Config::DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, Config::DB_USER, Config::DB_PASS, $options);
                // Verificar que existan las estructuras de usuarios y secciones (entity_type)
                self::$instance->query("SELECT entity_type FROM characters LIMIT 1");
                self::$instance->query("SELECT username FROM users LIMIT 1");
            } catch (PDOException $e) {
                try {
                    $rootDsn = "mysql:host=" . Config::DB_HOST . ";charset=" . Config::DB_CHARSET;
                    $rootPdo = new PDO($rootDsn, Config::DB_USER, Config::DB_PASS, $options);
                    $sqlFile = dirname(__DIR__, 2) . '/database.sql';
                    if (file_exists($sqlFile)) {
                        $sql = file_get_contents($sqlFile);
                        $rootPdo->exec($sql);
                        self::$instance = new PDO($dsn, Config::DB_USER, Config::DB_PASS, $options);
                    } else {
                        throw new Exception("Archivo de origen no encontrado.");
                    }
                } catch (Exception $inner) {
                    die("<div style='background:#0c0517;color:#ff6bb5;padding:35px;font-family:serif;border:2px solid #c084fc;border-radius:12px;max-width:700px;margin:40px auto;text-align:center;'>
                        <h2 style='margin-top:0;color:#fff;'>✦ [EL LABERINTO ESTÁ SELLADO TEMPORALMENTE] ✦</h2>
                        <p>No fue posible sincronizar con la Ley de los Ciclos en este instante.</p>
                    </div>");
                }
            }
        }
        return self::$instance;
    }
}
