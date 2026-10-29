-- =========================================================================
-- MAHOU SHOUJO MADOKA MAGICA // WALPURGISNACHT: RISING (KAITEN)
-- Esquema de Usuarios ( Guardianes del Contrato )
-- y Entidades ( Sección Chicas Mágicas & Sección Laberinto de las Brujas )
-- =========================================================================

CREATE DATABASE IF NOT EXISTS `madoka_magica`
DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `madoka_magica`;

DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `characters`;

CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(60) NOT NULL UNIQUE,
    `display_name` VARCHAR(100) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `role_title` VARCHAR(100) NOT NULL DEFAULT 'Emisaria de la Ley de los Ciclos',
    `soul_color` VARCHAR(50) NOT NULL DEFAULT 'Pink',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`username`, `display_name`, `password_hash`, `role_title`, `soul_color`) VALUES
('madoka', 'Madoka Kaname', SHA2('madoka123', 256), 'Diosa de la Ley de los Ciclos', 'Pink'),
('homura', 'Homura Akemi', SHA2('homura123', 256), 'Señora del Jardín de Plata', 'Dark Purple'),
('kyubey', 'Kyubey (Incubador)', SHA2('contrato123', 256), 'Forjador de Contratos', 'Pure White'),
('mami', 'Mami Tomoe', SHA2('mami123', 256), 'Veterana del Salón de Té', 'Gold'),
('sayaka', 'Sayaka Miki', SHA2('sayaka123', 256), 'Caballera del Concierto', 'Sapphire Blue'),
('kyoko', 'Kyoko Sakura', SHA2('kyoko123', 256), 'Lanza del Vitral Carmesí', 'Crimson Red');

CREATE TABLE `characters` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `entity_type` ENUM('puella_magi', 'witch') NOT NULL DEFAULT 'puella_magi',
    `magical_title` VARCHAR(120) NOT NULL,
    `real_name` VARCHAR(100) NOT NULL,
    `soul_gem_color` ENUM('Pink', 'Dark Purple', 'Gold', 'Sapphire Blue', 'Crimson Red', 'Cheese Yellow', 'Void Black', 'Pure White', 'Rose Pink', 'Emerald Green') NOT NULL DEFAULT 'Pink',
    `arc_era` VARCHAR(100) NOT NULL DEFAULT 'Walpurgisnacht: Rising',
    `karmic_potential` INT UNSIGNED NOT NULL DEFAULT 5000,
    `soul_corruption` TINYINT UNSIGNED NOT NULL DEFAULT 15,
    `contract_wish` TEXT NOT NULL,
    `weapon_magic` VARCHAR(255) NOT NULL,
    `witch_doppel_name` VARCHAR(150) NOT NULL DEFAULT 'Forma Oculta',
    `entity_class` VARCHAR(100) NOT NULL DEFAULT 'Puella Magi',
    `avatar_image` TEXT DEFAULT NULL,
    `status` ENUM('Active', 'Law of Cycles', 'Ascended Demon', 'Witch Form', 'Subjugated', 'Missing in Kaiten') NOT NULL DEFAULT 'Active',
    `bio` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================================
-- SECCIÓN 1: CHICAS MÁGICAS (PUELLA MAGI)
-- =========================================================================

INSERT INTO `characters` (
    `entity_type`, `magical_title`, `real_name`, `soul_gem_color`, `arc_era`,
    `karmic_potential`, `soul_corruption`, `contract_wish`, `weapon_magic`,
    `witch_doppel_name`, `entity_class`, `avatar_image`, `status`, `bio`
) VALUES
(
    'puella_magi',
    'Ultimate Madoka // Luz de los Ciclos',
    'Madoka Kaname',
    'Pink',
    'Walpurgisnacht: Rising',
    99999,
    0,
    'Deseo borrar a todas las brujas antes de que nazcan. A todas las brujas en todos los universos, tanto en el pasado como en el futuro, con mis propias manos.',
    'Arco de Rosa Cósmico / Flechas de Luz Infinita / Purificación Omnipresente',
    'Kriemhild Gretchen',
    'Concepto Cósmico / Diosa',
    'assets/img/madoka.svg',
    'Law of Cycles',
    'Al converger en ella el destino de casi cien líneas temporales repetidas por Homura, Madoka reescribió las leyes del universo convirtiéndose en la Ley de los Ciclos. En Walpurgisnacht: Rising, su nuevo vestido de batalla carmesí y rosa despierta ante el colapso del falso Mitakihara.'
),
(
    'puella_magi',
    'Akuma Homura // Señora del Jardín de Plata',
    'Homura Akemi',
    'Dark Purple',
    'Walpurgisnacht: Rising',
    95000,
    88,
    'Deseo volver a conocer a la Srta. Kaname. Pero esta vez, en lugar de que ella me proteja, ¡quiero ser lo suficientemente fuerte para protegerla!',
    'Orbe del Amor Oscuro / Escudo de Arena Temporal / Alas del Abismo / Clara Dolls',
    'Homulilly',
    'Viajera Temporal / Demonio del Amor',
    'assets/img/homura.svg',
    'Ascended Demon',
    'Tras repetir casi cien bucles temporales para salvar a Madoka de Walpurgisnacht, Homura tiñó su Soul Gem con una emoción más intensa que la desesperación: el Amor. En Walpurgisnacht: Rising intenta sostener su mundo reescrito mientras el teléfono del destino repica en la medianoche.'
),
(
    'puella_magi',
    'Mami Tomoe // Tiro Finale',
    'Mami Tomoe',
    'Gold',
    'Walpurgisnacht: Rising',
    8400,
    22,
    '¡Conéctame a la vida! ¡No quiero morir sola en este lugar!',
    'Mosquetes Infinitos de Chispa / Listones Dorados de Restricción / Tiro Finale',
    'Candeloro',
    'Puella Magi Veterana',
    'assets/img/mami.svg',
    'Active',
    'Veterana del Quinteto Sagrado de Mitakihara y maestra absoluta en tácticas con listones dorados y artillería mágica. En Walpurgisnacht: Rising viste su nuevo atuendo de gala vendado mientras lidera la defensa frente al despertar del gran engranaje.'
),
(
    'puella_magi',
    'Sayaka Miki // Melodía de Justicia',
    'Sayaka Miki',
    'Sapphire Blue',
    'Walpurgisnacht: Rising',
    7600,
    58,
    'Quiero que cures la mano de Kyousuke Kamijou para que pueda volver a tocar el violín.',
    'Sables Curvos Musicales Infinitos / Regeneración Acelerada / Armonía de Oktavia',
    'Oktavia von Seckendorff',
    'Emisaria de la Ley de los Ciclos',
    'assets/img/sayaka.svg',
    'Active',
    'Caballera de la justicia y escolta de Ultimate Madoka. En Walpurgisnacht: Rising aparece con el rostro parcialmente vendado desafiando la distorsión de la memoria impuesta sobre Mitakihara.'
),
(
    'puella_magi',
    'Kyoko Sakura // Lanza de Rosso Fantasma',
    'Kyoko Sakura',
    'Crimson Red',
    'Walpurgisnacht: Rising',
    7900,
    30,
    'Quiero que las personas escuchen las enseñanzas de mi padre con el corazón abierto.',
    'Lanza Articulada de Cadena / Barreras de Celosía Gótica / Rosso Fantasma',
    'Ophelia',
    'Puella Magi de Asalto',
    'assets/img/kyoko.svg',
    'Active',
    'Guerrera indomable procedente de Kazamino. En Walpurgisnacht: Rising despliega su lanza articulada y barreras de vitral rojo para proteger a Sayaka y enfrentar las anomalías del mundo reescrito.'
),
(
    'puella_magi',
    'Nagisa Momoe // Trompeta de Burbujas',
    'Nagisa Momoe (Bebe)',
    'Cheese Yellow',
    'Walpurgisnacht: Rising',
    6900,
    18,
    'Solo quiero un pastel de queso más para compartir con mi madre.',
    'Trompeta de Burbujas Explosivas / Metamorfosis en Charlotte / Festín Dulce',
    'Charlotte',
    'Emisaria de la Ley de los Ciclos',
    'assets/img/nagisa.svg',
    'Active',
    'Emisaria de la Ley de los Ciclos capaz de alternar libremente entre su forma de Puella Magi y la bruja Charlotte. En Walpurgisnacht: Rising percibe antes que nadie el crujir de los engranajes de la Noche de Walpurgis.'
),
(
    'puella_magi',
    'Iroha Tamaki // Strada Futuro',
    'Iroha Tamaki',
    'Rose Pink',
    'Magia Record (Kamihama)',
    6700,
    34,
    'Por favor, cura la enfermedad de mi hermana menor, Ui Tamaki.',
    'Ballesta Luminosa / Magia de Restauración / Invocación de Doppel',
    'Giovanna (Doppel del Silencio)',
    'Líder de Mikazuki Villa',
    'assets/img/iroha.svg',
    'Active',
    'Protagonista de la singularidad de Kamihama, donde las chicas mágicas liberan la sombra de sus Soul Gems mediante la manifestación de Doppels.'
),
(
    'puella_magi',
    'Homura (Kaiten) // Espectro del Teléfono',
    'Fragmento Temporal de Homura',
    'Dark Purple',
    'Walpurgisnacht: Rising',
    19500,
    82,
    'Que el telón de este jardín efímero nunca caiga antes de que comience el carnaval.',
    'Hilos Carmesí del Destino / Relojes Fracturados / Teatro de Sombras',
    'Ai Yo & las 15 Clara Dolls',
    'Anomalía Temporal // Kaiten',
    'assets/img/homura_kaiten.svg',
    'Missing in Kaiten',
    'Manifestación revelada en Walpurgisnacht: Rising. Múltiples iteraciones de Homura y sus muñecas de cartón coexisten en la ciudad mientras el teléfono antiguo anuncia el juicio final.'
),

-- =========================================================================
-- SECCIÓN 2: LABERINTO DE LAS BRUJAS (WITCHES)
-- =========================================================================

(
    'witch',
    'Walpurgisnacht // La Bruja del Escenario',
    'BühneHexe (Naturaleza: Desamparo)',
    'Void Black',
    'Walpurgisnacht: Rising',
    98000,
    100,
    'Gira y gira por todo el mundo hasta que toda esta era se convierta en una gran obra de teatro.',
    'Engranajes Colosales / Inversión Gravitatoria / Tormenta Supercelda / Fuego de Telón',
    'Familiares Payasos y Marionetas de Escenario',
    'Super-Bruja / Calamidad Teatral',
    'assets/img/walpurgis.svg',
    'Witch Form',
    'La bruja suprema nacida de la fusión de innumerables almas. No necesita ocultarse en un laberinto, apareciendo como una catástrofe física que voltea ciudades enteras. Es el eje central de la película Walpurgisnacht: Rising (Kaiten).'
),
(
    'witch',
    'Kriemhild Gretchen // Bruja de la Salvación',
    'Forma de Bruja de Madoka (Naturaleza: Misericordia)',
    'Pink',
    'Walpurgisnacht: Rising',
    99999,
    100,
    'Absorber toda la vida y el sufrimiento de la Tierra dentro de un paraíso celestial sin dolor.',
    'Ramas de Vitral Infinitas / Diluvio de Compasión / Coloso Planetario',
    'Sombras de la Salvación',
    'Bruja del Fin del Mundo',
    'assets/img/gretchen.svg',
    'Witch Form',
    'La bruja nacida de la sobrecarga kármica de Madoka Kaname en las líneas temporales previas. Su poder es tan inconmensurable que puede extinguir toda la civilización humana en diez días para llevarla a su cielo.'
),
(
    'witch',
    'Homulilly // La Bruja Cascanueces',
    'Forma de Bruja de Homura (Naturaleza: Autosuficiencia)',
    'Dark Purple',
    'The Rebellion Story',
    89000,
    100,
    'Ejecutar su propia condena eterna en una procesión fúnebre hacia la guillotina antes de entregar a Madoka.',
    'Procesión de la Guillotina / Dientes de Cascanueces / Lirios de Araña Rojos',
    'Clara Dolls, Lotte, Liese & Lilia',
    'Bruja del Sello del Incubador',
    'assets/img/homulilly.svg',
    'Witch Form',
    'La bruja nacida dentro de la Soul Gem aislada de Homura Akemi en The Rebellion Story. Su laberinto es una ciudad de marionetas de cartón, soldados de plomo y flores de infierno que marchan hacia su propia ejecución.'
),
(
    'witch',
    'Oktavia von Seckendorff // La Bruja Sirena',
    'Forma de Bruja de Sayaka (Naturaleza: Enamoramiento)',
    'Sapphire Blue',
    'Walpurgisnacht: Rising',
    16500,
    100,
    'Que la sinfonía de aquel salón de conciertos resuene por toda la eternidad sin admitir jamás el presente.',
    'Rueda de Concierto Ardiente / Espadas Gigantes de Caballera / Sinfonía de Cuerdas',
    'Holger (Director de Orquesta) & Klarissa',
    'Bruja del Salón de Conciertos',
    'assets/img/oktavia.svg',
    'Witch Form',
    'La Bruja Sirena revestida en armadura de caballera que gira sobre ruedas de engranes y partituras. En Rebellion y Walpurgisnacht: Rising responde al llamado de Sayaka Miki para derribar barreras colosales.'
),
(
    'witch',
    'Charlotte // La Bruja de los Dulces',
    'Forma de Bruja de Nagisa (Naturaleza: Tenacidad)',
    'Cheese Yellow',
    'Walpurgisnacht: Rising',
    14200,
    100,
    'Crear infinitos postres y montañas de dulces aunque jamás logre engendrar su amado queso.',
    'Fauces Serpentinas Gigantes / Lluvia de Caramelos / Ilusión de Muñeca de Tela',
    'Pyotr & Polina (Familiares Ratón y Enfermera)',
    'Bruja del Banquete Dulce',
    'assets/img/charlotte.svg',
    'Witch Form',
    'Aparenta ser una pequeña muñeca de trapo inofensiva antes de revelar su verdadera forma voraz y serpentina. Su laberinto es un festín surrealista de pasteles de cartón, cuchillos y tazas de té.'
),
(
    'witch',
    'Candeloro // La Bruja del Vestido de Gala',
    'Forma de Bruja de Mami (Naturaleza: Invitación)',
    'Gold',
    'The Rebellion Story',
    15800,
    100,
    'Retener a sus invitados para siempre en su salón de té de recortes de papel para no volver a quedarse sola.',
    'Listones Dorados de Prisión / Cúpula de Taza de Té / Cañones de Gala',
    'oulette & Familiares de Papel Recortado',
    'Bruja del Salón de Té',
    'assets/img/candeloro.svg',
    'Witch Form',
    'Bruja de corazón gentil pero posesivo cuyo laberinto parece una casa de muñecas recortada en cartón brillante. Nunca permite que quienes entran a su fiesta del té se marchen.'
),
(
    'witch',
    'Gertrud // La Bruja del Jardín de Rosas',
    'Naturaleza: Desconfianza',
    'Emerald Green',
    'Serie Original (TV)',
    11500,
    100,
    'Proteger su santuario de rosas perfectas aniquilando a cualquier intruso que ose pisar sus pétalos.',
    'Enredaderas de Espinas / Tijeras de Jardinería Gigantes / Alas de Mariposa Imperial',
    'Anthony (Bigotes con Tijeras) & Adelbert',
    'Bruja del Laberinto Botánico',
    'assets/img/gertrud.svg',
    'Witch Form',
    'La primera gran bruja enfrentada en Mitakihara. Su laberinto es un collage surrealista de recortes de flores y familiares con bigotes blancos que podan incansablemente los rosales.'
);
