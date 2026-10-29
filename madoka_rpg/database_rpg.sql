-- =========================================================================
-- MADOKA MAGICA: LABYRINTH OF KAITEN // TACTICAL RPG
-- Esquema de Progreso RPG, Escuadrón, Insignias (Cutie Marks) y Crónicas
-- =========================================================================

CREATE DATABASE IF NOT EXISTS `madoka_magica`
DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `madoka_magica`;

CREATE TABLE IF NOT EXISTS `rpg_profiles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `profile_key` VARCHAR(60) NOT NULL UNIQUE DEFAULT 'main_campaign',
    `commander_role` VARCHAR(40) NOT NULL DEFAULT 'madoka',
    `squad_level` INT UNSIGNED NOT NULL DEFAULT 5,
    `squad_exp` INT UNSIGNED NOT NULL DEFAULT 0,
    `karmic_shards` INT UNSIGNED NOT NULL DEFAULT 1500,
    `grief_seeds` INT UNSIGNED NOT NULL DEFAULT 4,
    `timeline_loop` INT UNSIGNED NOT NULL DEFAULT 1,
    `current_act` INT UNSIGNED NOT NULL DEFAULT 1,
    `unlocked_relics` TEXT DEFAULT NULL,
    `party_state_json` LONGTEXT DEFAULT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `rpg_chronicles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `act_name` VARCHAR(140) NOT NULL,
    `witch_defeated` VARCHAR(140) NOT NULL,
    `turns_taken` INT UNSIGNED NOT NULL DEFAULT 1,
    `commander_role` VARCHAR(50) NOT NULL DEFAULT 'madoka',
    `mvp_puella` VARCHAR(120) NOT NULL DEFAULT 'Madoka Kaname',
    `reward_kp` INT UNSIGNED NOT NULL DEFAULT 500,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `rpg_profiles`
(`profile_key`, `commander_role`, `squad_level`, `squad_exp`, `karmic_shards`, `grief_seeds`, `timeline_loop`, `current_act`, `unlocked_relics`)
VALUES
('main_campaign', 'madoka', 5, 120, 2400, 5, 1, 1, 'angel_halo,crystal_wand,celestial_hourglass,bandaid_heart,sweet_cake,cherry_jam,spider_moon,pixel_hearts');

INSERT INTO `rpg_chronicles` (`act_name`, `witch_defeated`, `turns_taken`, `commander_role`, `mvp_puella`, `reward_kp`)
SELECT 'Prólogo: Hospital de Mitakihara', 'Gertrud // Bruja del Jardín de Rosas', 4, 'mami', 'Mami Tomoe', 650
WHERE NOT EXISTS (SELECT 1 FROM `rpg_chronicles` LIMIT 1);
