<?php
namespace App\Models;

use App\Config\Database;
use PDO;

/**
 * Modelo de Acceso a Datos para Chicas Mágicas y Brujas
 */
class CharacterModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene las entidades de una sección ('puella_magi' o 'witch') con filtros opcionales
     * @return Character[]
     */
    public function findAll(string $entityType = 'puella_magi', string $search = '', string $arc = '', string $color = '', string $status = ''): array {
        $sql = "SELECT * FROM characters WHERE entity_type = :etype";
        $params = [':etype' => ($entityType === 'witch') ? 'witch' : 'puella_magi'];

        if ($search !== '') {
            $sql .= " AND (magical_title LIKE :s1 OR real_name LIKE :s2 OR contract_wish LIKE :s3 OR weapon_magic LIKE :s4 OR witch_doppel_name LIKE :s5)";
            $params[':s1'] = "%$search%";
            $params[':s2'] = "%$search%";
            $params[':s3'] = "%$search%";
            $params[':s4'] = "%$search%";
            $params[':s5'] = "%$search%";
        }

        if ($arc !== '') {
            $sql .= " AND arc_era = :arc";
            $params[':arc'] = $arc;
        }

        if ($color !== '') {
            $sql .= " AND soul_gem_color = :color";
            $params[':color'] = $color;
        }

        if ($status !== '') {
            $sql .= " AND status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY karmic_potential DESC, id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $characters = [];
        foreach ($rows as $row) {
            $characters[] = new Character($row);
        }
        return $characters;
    }

    /**
     * Busca una entidad por su identificador
     */
    public function findById(int $id): ?Character {
        $stmt = $this->db->prepare("SELECT * FROM characters WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new Character($row) : null;
    }

    /**
     * Registra una nueva Chica Mágica o Bruja
     */
    public function create(Character $character): bool {
        $sql = "INSERT INTO characters (
                    entity_type, magical_title, real_name, soul_gem_color, arc_era,
                    karmic_potential, soul_corruption, contract_wish, weapon_magic,
                    witch_doppel_name, entity_class, avatar_image, status, bio
                ) VALUES (
                    :entity_type, :magical_title, :real_name, :soul_gem_color, :arc_era,
                    :karmic_potential, :soul_corruption, :contract_wish, :weapon_magic,
                    :witch_doppel_name, :entity_class, :avatar_image, :status, :bio
                )";

        $stmt = $this->db->prepare($sql);
        $res = $stmt->execute([
            ':entity_type'       => $character->getEntityType(),
            ':magical_title'     => $character->getMagicalTitle(),
            ':real_name'         => $character->getRealName(),
            ':soul_gem_color'    => $character->getSoulGemColor(),
            ':arc_era'           => $character->getArcEra(),
            ':karmic_potential'  => $character->getKarmicPotential(),
            ':soul_corruption'   => $character->getSoulCorruption(),
            ':contract_wish'     => $character->getContractWish(),
            ':weapon_magic'      => $character->getWeaponMagic(),
            ':witch_doppel_name' => $character->getWitchDoppelName(),
            ':entity_class'      => $character->getEntityClass(),
            ':avatar_image'      => $character->getAvatarImage(),
            ':status'            => $character->getStatus(),
            ':bio'               => $character->getBio()
        ]);

        if ($res) {
            $character->setId((int)$this->db->lastInsertId());
            return true;
        }
        return false;
    }

    /**
     * Actualiza los datos de una Chica Mágica o Bruja
     */
    public function update(Character $character): bool {
        $sql = "UPDATE characters SET
                    entity_type = :entity_type,
                    magical_title = :magical_title,
                    real_name = :real_name,
                    soul_gem_color = :soul_gem_color,
                    arc_era = :arc_era,
                    karmic_potential = :karmic_potential,
                    soul_corruption = :soul_corruption,
                    contract_wish = :contract_wish,
                    weapon_magic = :weapon_magic,
                    witch_doppel_name = :witch_doppel_name,
                    entity_class = :entity_class,
                    avatar_image = :avatar_image,
                    status = :status,
                    bio = :bio
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':entity_type'       => $character->getEntityType(),
            ':magical_title'     => $character->getMagicalTitle(),
            ':real_name'         => $character->getRealName(),
            ':soul_gem_color'    => $character->getSoulGemColor(),
            ':arc_era'           => $character->getArcEra(),
            ':karmic_potential'  => $character->getKarmicPotential(),
            ':soul_corruption'   => $character->getSoulCorruption(),
            ':contract_wish'     => $character->getContractWish(),
            ':weapon_magic'      => $character->getWeaponMagic(),
            ':witch_doppel_name' => $character->getWitchDoppelName(),
            ':entity_class'      => $character->getEntityClass(),
            ':avatar_image'      => $character->getAvatarImage(),
            ':status'            => $character->getStatus(),
            ':bio'               => $character->getBio(),
            ':id'                => $character->getId()
        ]);
    }

    /**
     * Elimina una entidad por su identificador
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM characters WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Purifica la Soul Gem con una Grief Seed (-35% de impureza)
     */
    public function purifySoulGem(int $id): bool {
        $char = $this->findById($id);
        if (!$char) {
            return false;
        }
        $newCorruption = max(0, $char->getSoulCorruption() - 35);
        $newStatus = $char->getStatus();
        if ($newStatus === 'Witch Form' && $char->getEntityType() === 'puella_magi' && $newCorruption < 80) {
            $newStatus = 'Active';
        }
        $stmt = $this->db->prepare("UPDATE characters SET soul_corruption = :corr, status = :st WHERE id = :id");
        return $stmt->execute([
            ':corr' => $newCorruption,
            ':st'   => $newStatus,
            ':id'   => $id
        ]);
    }

    /**
     * Incrementa la sombra de desesperación (+30% de impureza)
     */
    public function corruptSoulGem(int $id): bool {
        $char = $this->findById($id);
        if (!$char) {
            return false;
        }
        $newCorruption = min(100, $char->getSoulCorruption() + 30);
        $newStatus = $char->getStatus();
        if ($newCorruption >= 100 && $newStatus === 'Active') {
            $newStatus = 'Witch Form';
        }
        $stmt = $this->db->prepare("UPDATE characters SET soul_corruption = :corr, status = :st WHERE id = :id");
        return $stmt->execute([
            ':corr' => $newCorruption,
            ':st'   => $newStatus,
            ':id'   => $id
        ]);
    }

    /**
     * Estadísticas de la sección actual y conteos de ambas dimensiones
     */
    public function getStatistics(string $entityType = 'puella_magi'): array {
        $etype = ($entityType === 'witch') ? 'witch' : 'puella_magi';
        $stmt = $this->db->prepare("
            SELECT 
                COUNT(*) as total_entities,
                COALESCE(SUM(karmic_potential), 0) as total_karmic,
                COALESCE(ROUND(AVG(soul_corruption), 1), 0) as avg_corruption,
                SUM(CASE WHEN arc_era = 'Walpurgisnacht: Rising' THEN 1 ELSE 0 END) as total_kaiten
            FROM characters
            WHERE entity_type = :etype
        ");
        $stmt->execute([':etype' => $etype]);
        $stats = $stmt->fetch(PDO::FETCH_ASSOC) ?: [
            'total_entities' => 0,
            'total_karmic' => 0,
            'avg_corruption' => 0,
            'total_kaiten' => 0
        ];

        $counts = $this->db->query("
            SELECT 
                SUM(CASE WHEN entity_type = 'puella_magi' THEN 1 ELSE 0 END) as count_puella,
                SUM(CASE WHEN entity_type = 'witch' THEN 1 ELSE 0 END) as count_witches
            FROM characters
        ")->fetch(PDO::FETCH_ASSOC);

        $stats['count_puella']  = (int)($counts['count_puella'] ?? 0);
        $stats['count_witches'] = (int)($counts['count_witches'] ?? 0);

        return $stats;
    }

    /**
     * Lista única de arcos/películas
     */
    public function getArcs(): array {
        $dbArcs = $this->db->query("SELECT DISTINCT arc_era FROM characters ORDER BY arc_era ASC")->fetchAll(PDO::FETCH_COLUMN) ?: [];
        $defaultArcs = [
            'Walpurgisnacht: Rising',
            'The Rebellion Story',
            'Serie Original (TV)',
            'Magia Record (Kamihama)'
        ];
        return array_values(array_unique(array_merge($defaultArcs, $dbArcs)));
    }
}
