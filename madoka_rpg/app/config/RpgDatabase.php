<?php
namespace App\Config;

use PDO;
use PDOException;

/**
 * Conexión Singleton y Sincronizador para Madoka Magica: Labyrinth of Kaiten RPG
 */
class RpgDatabase {
    private static ?PDO $instance = null;

    public const DB_HOST = 'localhost';
    public const DB_USER = 'root';
    public const DB_PASS = '';
    public const DB_NAME = 'madoka_magica';
    public const DB_CHARSET = 'utf8mb4';

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                $dsn = "mysql:host=" . self::DB_HOST . ";dbname=" . self::DB_NAME . ";charset=" . self::DB_CHARSET;
                self::$instance = new PDO($dsn, self::DB_USER, self::DB_PASS, $options);
                self::ensureRpgTables(self::$instance);
            } catch (PDOException $e) {
                $rootDsn = "mysql:host=" . self::DB_HOST . ";charset=" . self::DB_CHARSET;
                $rootPdo = new PDO($rootDsn, self::DB_USER, self::DB_PASS, $options);

                // Si no existe el esquema principal, cargarlo desde ../madoka_magica/database.sql
                $mainSql = dirname(__DIR__, 3) . '/madoka_magica/database.sql';
                if (file_exists($mainSql)) {
                    $rootPdo->exec(file_get_contents($mainSql));
                }

                $rpgSql = dirname(__DIR__, 2) . '/database_rpg.sql';
                if (file_exists($rpgSql)) {
                    $rootPdo->exec(file_get_contents($rpgSql));
                }

                $dsn = "mysql:host=" . self::DB_HOST . ";dbname=" . self::DB_NAME . ";charset=" . self::DB_CHARSET;
                self::$instance = new PDO($dsn, self::DB_USER, self::DB_PASS, $options);
            }
        }
        return self::$instance;
    }

    private static function ensureRpgTables(PDO $pdo): void {
        try {
            $pdo->query("SELECT commander_role FROM rpg_profiles LIMIT 1");
            $pdo->query("SELECT witch_defeated FROM rpg_chronicles LIMIT 1");
        } catch (PDOException $e) {
            $rpgSql = dirname(__DIR__, 2) . '/database_rpg.sql';
            if (file_exists($rpgSql)) {
                $pdo->exec(file_get_contents($rpgSql));
            }
        }
    }
}
