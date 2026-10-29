<?php
namespace App\Models;

use App\Config\Database;
use PDO;

/**
 * Modelo de Autenticación y Guardianes del Contrato
 */
class UserModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
        $this->ensureCanonicalRoles();
    }

    /**
     * Asegura que los 6 roles canónicos (Kyubey y el Quinteto Sagrado) estén disponibles
     */
    public function ensureCanonicalRoles(): void {
        try {
            $canonical = [
                ['madoka', 'Madoka Kaname', 'madoka123', 'Diosa de la Ley de los Ciclos', 'Pink'],
                ['homura', 'Homura Akemi', 'homura123', 'Señora del Jardín de Plata', 'Dark Purple'],
                ['kyubey', 'Kyubey (Incubador)', 'contrato123', 'Forjador de Contratos', 'Pure White'],
                ['mami',   'Mami Tomoe', 'mami123', 'Veterana del Salón de Té', 'Gold'],
                ['sayaka', 'Sayaka Miki', 'sayaka123', 'Caballera del Concierto', 'Sapphire Blue'],
                ['kyoko',  'Kyoko Sakura', 'kyoko123', 'Lanza del Vitral Carmesí', 'Crimson Red'],
            ];

            $stmt = $this->db->prepare("
                INSERT IGNORE INTO users (username, display_name, password_hash, role_title, soul_color)
                VALUES (:u, :d, :p, :r, :c)
            ");
            foreach ($canonical as $row) {
                $stmt->execute([
                    ':u' => $row[0],
                    ':d' => $row[1],
                    ':p' => hash('sha256', $row[2]),
                    ':r' => $row[3],
                    ':c' => $row[4],
                ]);
            }
        } catch (\Throwable $e) {
            // Silencioso en caso de reconexión
        }
    }

    /**
     * Obtiene un usuario por su username sin requerir contraseña (para cambio rápido de rol en sesión)
     */
    public function getRoleUserByUsername(string $username): ?array {
        $stmt = $this->db->prepare("SELECT id, username, display_name, role_title, soul_color, created_at FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => trim($username)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Verifica las credenciales de inicio de sesión
     */
    public function authenticate(string $username, string $password): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => trim($username)]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return null;
        }

        $storedHash = $user['password_hash'];
        $isValid = password_verify($password, $storedHash) || hash('sha256', $password) === $storedHash;

        if ($isValid) {
            unset($user['password_hash']);
            return $user;
        }

        return null;
    }

    /**
     * Busca si un nombre de usuario ya está registrado
     */
    public function findByUsername(string $username): ?array {
        $stmt = $this->db->prepare("SELECT id, username, display_name FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => trim($username)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Registra un nuevo guardián / portadora
     */
    public function register(string $username, string $displayName, string $password, string $roleTitle = 'Emisaria de la Ley de los Ciclos', string $soulColor = 'Pink'): bool {
        $stmt = $this->db->prepare("
            INSERT INTO users (username, display_name, password_hash, role_title, soul_color)
            VALUES (:username, :display_name, :password_hash, :role_title, :soul_color)
        ");
        return $stmt->execute([
            ':username'      => trim($username),
            ':display_name'  => trim($displayName),
            ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ':role_title'    => trim($roleTitle),
            ':soul_color'    => trim($soulColor)
        ]);
    }
}
