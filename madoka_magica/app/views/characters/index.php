<?php
use App\Config\Config;
/**
 * Vista Principal con Conmutación de Secciones e Insignias Vectoriales (Cutie Marks):
 * - Sección 1: Santuario de las Chicas Mágicas (puella_magi) -> Kawaii Pastel, Celestial y Luminosa
 * - Sección 2: Laberinto de las Brujas (witch) -> Yami-Kawaii, Fúnebre, Melancólica y Depresiva
 */
$isWitchRealm = ($activeRealm ?? 'puella_magi') === 'witch';
?>

<!-- Dual Realm Switcher Banner (Sección Chicas Mágicas vs Sección Brujas) -->
<section class="dual-realm-banner">
    <a href="index.php?action=index&realm=puella_magi" class="realm-banner-card realm-card-puella <?= !$isWitchRealm ? 'active-realm-card' : '' ?>">
        <div class="realm-card-cutout">
            <?= Config::renderCutieEmblemSvg('crystal_wand', 58) ?>
        </div>
        <div class="realm-card-info">
            <span class="realm-card-kicker">✦ SECCIÓN I • INSIGNIAS DE LUZ Y ESPERANZA</span>
            <h2>Chicas Mágicas (Puella Magi)</h2>
            <p>Portadoras de Esperanza, Soul Gems, cetros de cristal y emisarias de la Ley de los Ciclos.</p>
        </div>
        <div class="realm-card-counter"><?= (int)$stats['count_puella'] ?></div>
    </a>

    <a href="index.php?action=witches" class="realm-banner-card realm-card-witch <?= $isWitchRealm ? 'active-realm-card' : '' ?>">
        <div class="realm-card-cutout">
            <?= Config::renderCutieEmblemSvg('witch_hat_skull', 58) ?>
        </div>
        <div class="realm-card-info">
            <span class="realm-card-kicker">🥀 SECCIÓN II • MEMORIAL DE LAS ESPERANZAS ROTAS</span>
            <h2>Cementerio del Laberinto (Brujas)</h2>
            <p>Donde yacen las promesas que nadie escuchó. Cada Grief Seed es el ataúd de una joven que luchó en soledad hasta quebrarse.</p>
        </div>
        <div class="realm-card-counter"><?= (int)$stats['count_witches'] ?></div>
    </a>
</section>

<!-- Hero Banner Adaptativo con Figuras de Cartón e Insignias Vectoriales -->
<section class="karmic-hero">
    <div class="hero-ornament-banner <?= $isWitchRealm ? 'hero-witch-labyrinth' : 'hero-puella-sanctuary' ?>">
        <div class="hero-text-col">
            <div class="witch-rune-hint" title="Pasa el cursor para descifrar las Runas">
                <?php if ($isWitchRealm): ?>
                    <span class="rune-cipher">🥀 EPITAFIO DEL LABERINTO // NINGÚN MILAGRO ES GRATUITO 🥀</span>
                    <span class="rune-decoded"><i class="fas fa-heart-crack"></i> ÚLTIMO SUSURRO: «YO ERA TAN TONTA... DESEÉ UN MILAGRO Y SOLO QUEDÓ ESTE VACÍO»</span>
                <?php else: ?>
                    <span class="rune-cipher">✦ PUELLA MAGI MADOKA MAGICA // WALPURGISNACHT RISING ✦</span>
                    <span class="rune-decoded"><i class="fas fa-sparkles"></i> RUNAS DESCIFRADAS: «SIEMPRE HABRÁ ESPERANZA MIENTRAS RECUERDES SU NOMBRE»</span>
                <?php endif; ?>
            </div>

            <h1 class="hero-main-title">
                <?php if ($isWitchRealm): ?>
                    Réquiem del <span class="text-gradient-witch">Laberinto de las Brujas</span>
                <?php else: ?>
                    Santuario de las <span class="text-gradient-magical">Chicas Mágicas</span>
                <?php endif; ?>
            </h1>

            <p class="hero-description">
                <?php if ($isWitchRealm): ?>
                    No son monstruos: son los restos de jóvenes que pidieron un deseo por amor y fueron olvidadas en el silencio. Aquí no queda rescate ni consuelo, solo una procesión gris de figuras de cartón e insignias rotas que repiten para siempre el último llanto de su corazón bajo la lluvia de ceniza de <strong>Walpurgisnacht</strong>.
                <?php else: ?>
                    Explora los contratos, deseos, insignias del alma y armas arcanas de las <strong>Puella Magi</strong> a través de las líneas temporales: desde el Quinteto Sagrado de Mitakihara y <em>The Rebellion Story</em> hasta <strong>Walpurgisnacht: Rising (廻天)</strong>.
                <?php endif; ?>
            </p>
        </div>

        <!-- Decoración de Figura de Cartón e Insignia Vectorial dentro del Hero -->
        <div class="hero-cardboard-stage-piece" aria-hidden="true">
            <?php if ($isWitchRealm): ?>
                <div class="cardboard-standee standee-witch">
                    <div class="standee-label">MARCA DE LUTO // #01 & #04</div>
                    <div style="display:flex; align-items:center; justify-content:center; gap:8px; margin: 6px 0;">
                        <?= Config::renderCutieEmblemSvg('dripping_cleaver', 48) ?>
                        <?= Config::renderCutieEmblemSvg('spider_moon', 48) ?>
                    </div>
                    <div class="standee-caption">«Ya no duele nada...»</div>
                </div>
            <?php else: ?>
                <div class="cardboard-standee standee-puella">
                    <div class="standee-label">INSIGNIA ASTRAL // #02 & #24</div>
                    <div style="display:flex; align-items:center; justify-content:center; gap:8px; margin: 6px 0;">
                        <?= Config::renderCutieEmblemSvg('angel_halo', 48) ?>
                        <?= Config::renderCutieEmblemSvg('crystal_wand', 48) ?>
                    </div>
                    <div class="standee-caption">Promesa de Luz</div>
                </div>
            <?php endif; ?>
        </div>

        <div class="hero-actions-col">
            <a href="index.php?action=walpurgis" class="btn-magical btn-magical-gold">
                <i class="fas fa-dharmachakra fa-spin"></i> Especial Walpurgisnacht: Rising
            </a>
            <a href="index.php?action=create&realm=<?= htmlspecialchars($activeRealm) ?>" class="btn-magical btn-magical-primary">
                <i class="fas <?= $isWitchRealm ? 'fa-heart-crack' : 'fa-wand-magic-sparkles' ?>"></i>
                <?= $isWitchRealm ? 'Inscribir Alma Caída' : 'Forjar Nuevo Contrato' ?>
            </a>
        </div>
    </div>

    <!-- Vitrina de Emblemas / Cutie Marks según la Sección Activa -->
    <div class="cutie-marks-showcase-strip <?= $isWitchRealm ? 'cutie-strip-witch' : 'cutie-strip-puella' ?>">
        <div class="cutie-strip-header">
            <span class="pixel-adoptable-banner">
                <?= $isWitchRealm ? '🥀 SELLOS DE TRAGEDIA // WITCH MARKS' : '✦ INSIGNIAS DEL ALMA // MAGICAL MARKS' ?>
            </span>
            <span class="cutie-strip-sub">
                <?= $isWitchRealm ? 'Haz clic en un emblema para buscar su rastro en el laberinto' : 'Haz clic en una insignia para filtrar a su portadora mágica' ?>
            </span>
        </div>

        <div class="cutie-marks-row">
            <?php if ($isWitchRealm): ?>
                <a href="index.php?action=witches&q=Homulilly" class="cutie-mark-pill" title="Buscar rastro de la Guillotina / Homulilly">
                    <span class="pixel-num-tag">1</span>
                    <?= Config::renderCutieEmblemSvg('dripping_cleaver', 46) ?>
                    <span class="cutie-pill-name">Filo del Lamento</span>
                </a>
                <a href="index.php?action=witches&q=Walpurgis" class="cutie-mark-pill" title="Buscar Noche de Walpurgis">
                    <span class="pixel-num-tag">4</span>
                    <?= Config::renderCutieEmblemSvg('spider_moon', 46) ?>
                    <span class="cutie-pill-name">Luna de Telaraña</span>
                </a>
                <a href="index.php?action=witches&q=Gretchen" class="cutie-mark-pill" title="Buscar Kriemhild Gretchen">
                    <span class="pixel-num-tag">5</span>
                    <?= Config::renderCutieEmblemSvg('tentacle_orb', 46) ?>
                    <span class="cutie-pill-name">Orbe del Abismo</span>
                </a>
                <a href="index.php?action=witches&q=Ophelia" class="cutie-mark-pill" title="Buscar Corazones Drenados / Ophelia">
                    <span class="pixel-num-tag">7</span>
                    <?= Config::renderCutieEmblemSvg('pixel_hearts', 46) ?>
                    <span class="cutie-pill-name">Corazón Vaciado</span>
                </a>
                <a href="index.php?action=witches&q=Charlotte" class="cutie-mark-pill" title="Buscar Charlotte / Festín Dulce">
                    <span class="pixel-num-tag">20</span>
                    <?= Config::renderCutieEmblemSvg('hypno_poison', 46) ?>
                    <span class="cutie-pill-name">Veneno Hipnótico</span>
                </a>
                <a href="index.php?action=witches&q=Oktavia" class="cutie-mark-pill" title="Buscar Oktavia von Seckendorff">
                    <span class="pixel-num-tag">21</span>
                    <?= Config::renderCutieEmblemSvg('spades_crown', 46) ?>
                    <span class="cutie-pill-name">Picas del Concierto</span>
                </a>
                <a href="index.php?action=witches&q=Candeloro" class="cutie-mark-pill" title="Buscar Candeloro / Gertrud">
                    <span class="pixel-num-tag">25</span>
                    <?= Config::renderCutieEmblemSvg('witch_hat_skull', 46) ?>
                    <span class="cutie-pill-name">Velo de Bruja</span>
                </a>
            <?php else: ?>
                <a href="index.php?action=index&realm=puella_magi&q=Madoka" class="cutie-mark-pill" title="Filtrar Madoka Kaname / Ley de los Ciclos">
                    <span class="pixel-num-tag">2</span>
                    <?= Config::renderCutieEmblemSvg('angel_halo', 46) ?>
                    <span class="cutie-pill-name">Alas de la Ley</span>
                </a>
                <a href="index.php?action=index&realm=puella_magi&q=Iroha" class="cutie-mark-pill" title="Filtrar Iroha Tamaki / Sueño Lunar">
                    <span class="pixel-num-tag">12</span>
                    <?= Config::renderCutieEmblemSvg('butterfly_moon', 46) ?>
                    <span class="cutie-pill-name">Luna de Mariposa</span>
                </a>
                <a href="index.php?action=index&realm=puella_magi&q=Sayaka" class="cutie-mark-pill" title="Filtrar Sayaka Miki / Promesa de Curación">
                    <span class="pixel-num-tag">13</span>
                    <?= Config::renderCutieEmblemSvg('bandaid_heart', 46) ?>
                    <span class="cutie-pill-name">Corazón Vendado</span>
                </a>
                <a href="index.php?action=index&realm=puella_magi&q=Kyoko" class="cutie-mark-pill" title="Filtrar Kyoko Sakura">
                    <span class="pixel-num-tag">14</span>
                    <?= Config::renderCutieEmblemSvg('cherry_jam', 46) ?>
                    <span class="cutie-pill-name">Frasco Carmesí</span>
                </a>
                <a href="index.php?action=index&realm=puella_magi&q=Mami" class="cutie-mark-pill" title="Filtrar Mami Tomoe & Nagisa">
                    <span class="pixel-num-tag">18</span>
                    <?= Config::renderCutieEmblemSvg('sweet_cake', 46) ?>
                    <span class="cutie-pill-name">Salón de Dulces</span>
                </a>
                <a href="index.php?action=index&realm=puella_magi&q=Homura" class="cutie-mark-pill" title="Filtrar Homura Akemi / Viajera Temporal">
                    <span class="pixel-num-tag">19</span>
                    <?= Config::renderCutieEmblemSvg('celestial_hourglass', 46) ?>
                    <span class="cutie-pill-name">Reloj Astral</span>
                </a>
                <a href="index.php?action=index&realm=puella_magi" class="cutie-mark-pill" title="Ver Todas las Chicas Mágicas">
                    <span class="pixel-num-tag">24</span>
                    <?= Config::renderCutieEmblemSvg('crystal_wand', 46) ?>
                    <span class="cutie-pill-name">Cetro de Cristal</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($isWitchRealm): ?>
    <!-- Muro de los Lamentos: Exclusivo de la Sección de Brujas con Emblemas Yami-Kawaii -->
    <div class="witch-memorial-wall">
        <div class="memorial-wall-header">
            <span><i class="fas fa-water"></i> MURO DE LOS LAMENTOS // ÚLTIMAS PALABRAS ANTES DEL ECLIPSE</span>
            <span class="memorial-wall-tag">MEMORIAL DE CENIZA Y CARTÓN</span>
        </div>
        <div class="memorial-epitaphs-grid">
            <div class="epitaph-note-card">
                <div class="epitaph-card-top">
                    <?= Config::renderCutieEmblemSvg('bandaid_heart', 38) ?>
                    <div class="epitaph-who">🥀 Sayaka Miki <span>→ Oktavia von Seckendorff</span></div>
                </div>
                <p class="epitaph-quote">«Cuando salvas a alguien, tus propios sentimientos quedan atrás... Yo era tan tonta. Tan, tan tonta.»</p>
            </div>
            <div class="epitaph-note-card">
                <div class="epitaph-card-top">
                    <?= Config::renderCutieEmblemSvg('witch_hat_skull', 38) ?>
                    <div class="epitaph-who">🕯️ Mami Tomoe <span>→ Candeloro</span></div>
                </div>
                <p class="epitaph-quote">«Tengo miedo... Ya no quiero fingir que soy fuerte ni pelear sola nunca más. Por favor, no te vayas de este salón.»</p>
            </div>
            <div class="epitaph-note-card">
                <div class="epitaph-card-top">
                    <?= Config::renderCutieEmblemSvg('dripping_cleaver', 38) ?>
                    <div class="epitaph-who">⏳ Homura Akemi <span>→ Homulilly</span></div>
                </div>
                <p class="epitaph-quote">«¿Para qué repetí este mes tantas veces? Si mi promesa solo te trajo sufrimiento, condéname a la guillotina.»</p>
            </div>
            <div class="epitaph-note-card">
                <div class="epitaph-card-top">
                    <?= Config::renderCutieEmblemSvg('pixel_hearts', 38) ?>
                    <div class="epitaph-who">🩸 Kyoko Sakura <span>→ Ophelia</span></div>
                </div>
                <p class="epitaph-quote">«Pedí que escucharan a mi padre y destruí a toda mi familia... Al final, caminar sola bajo la lluvia es lo único que me queda.»</p>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- 4 Tarjetas de Estadísticas Adaptadas a la Sección con Emblemas Vectoriales -->
    <div class="stats-grid">
        <div class="stat-box stat-box-with-emblem">
            <div>
                <div class="stat-label">
                    <span><?= $isWitchRealm ? 'Almas Sepultadas' : 'Chicas Mágicas Inscritas' ?></span>
                </div>
                <div class="stat-value stat-val-pink"><?= number_format((int)$stats['total_entities']) ?></div>
                <div class="stat-foot"><?= $isWitchRealm ? 'Jóvenes consumidas por su propio deseo' : 'Soul Gems resonando en el santuario' ?></div>
            </div>
            <div class="stat-emblem-holder">
                <?= Config::renderCutieEmblemSvg($isWitchRealm ? 'spider_moon' : 'angel_halo', 52) ?>
            </div>
        </div>

        <div class="stat-box stat-box-with-emblem">
            <div>
                <div class="stat-label">
                    <span><?= $isWitchRealm ? 'Peso del Arrepentimiento' : 'Potencial Kármico Total' ?></span>
                </div>
                <div class="stat-value stat-val-gold"><?= number_format((int)$stats['total_karmic']) ?> <small style="font-size:0.85rem;">KP</small></div>
                <div class="stat-foot"><?= $isWitchRealm ? 'Dolor condensado en Grief Seeds' : 'Fuerza del destino entrelazado' ?></div>
            </div>
            <div class="stat-emblem-holder">
                <?= Config::renderCutieEmblemSvg($isWitchRealm ? 'pixel_hearts' : 'crystal_wand', 52) ?>
            </div>
        </div>

        <div class="stat-box stat-box-with-emblem">
            <div>
                <div class="stat-label">
                    <span><?= $isWitchRealm ? 'Abismo Emocional' : 'Impureza Media de Gema' ?></span>
                </div>
                <div class="stat-value stat-val-purple"><?= htmlspecialchars((string)$stats['avg_corruption']) ?>%</div>
                <div class="stat-foot"><?= $isWitchRealm ? 'Desesperación irreversible del corazón' : 'Nivel promedio de sombra emocional' ?></div>
            </div>
            <div class="stat-emblem-holder">
                <?= Config::renderCutieEmblemSvg($isWitchRealm ? 'tentacle_orb' : 'bandaid_heart', 52) ?>
            </div>
        </div>

        <div class="stat-box stat-box-with-emblem">
            <div>
                <div class="stat-label">
                    <span><?= $isWitchRealm ? 'Ecos en Kaiten' : 'Presencia en Kaiten' ?></span>
                </div>
                <div class="stat-value stat-val-crimson"><?= number_format((int)$stats['total_kaiten']) ?></div>
                <div class="stat-foot"><?= $isWitchRealm ? 'Atadas al ciclo eterno de Walpurgisnacht' : 'Vinculadas a Walpurgisnacht: Rising' ?></div>
            </div>
            <div class="stat-emblem-holder">
                <?= Config::renderCutieEmblemSvg($isWitchRealm ? 'lunar_phases' : 'celestial_hourglass', 52) ?>
            </div>
        </div>
    </div>
</section>

<!-- Buscador y Filtros de la Sección -->
<section class="filter-card">
    <form method="GET" action="index.php" class="filter-form">
        <input type="hidden" name="action" value="index">
        <input type="hidden" name="realm" value="<?= htmlspecialchars($activeRealm) ?>">

        <div>
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" class="input-magical" 
                   placeholder="<?= $isWitchRealm ? '🥀 Buscar Alma Caída, Lamento, Naturaleza o Cortejo Fúnebre...' : '🔍 Buscar Chica Mágica, Deseo, Arma o Forma de Bruja...' ?>">
        </div>

        <div>
            <select name="arc" class="input-magical">
                <option value="">-- Todos los Arcos / Películas --</option>
                <?php foreach ($arcs as $a): ?>
                    <option value="<?= htmlspecialchars($a) ?>" <?= ($filterArc === $a) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($a) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <select name="color" class="input-magical">
                <option value="">-- <?= $isWitchRealm ? 'Tono de Grief Seed' : 'Color de Soul Gem' ?> --</option>
                <?php foreach ($colorsList as $col): ?>
                    <option value="<?= htmlspecialchars($col) ?>" <?= ($filterColor === $col) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($col) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <select name="status" class="input-magical">
                <option value="">-- Todo Estado Existencial --</option>
                <option value="Active" <?= ($filterStatus === 'Active') ? 'selected' : '' ?>>Puella Magi Activa</option>
                <option value="Law of Cycles" <?= ($filterStatus === 'Law of Cycles') ? 'selected' : '' ?>>Ley de los Ciclos (Diosa)</option>
                <option value="Ascended Demon" <?= ($filterStatus === 'Ascended Demon') ? 'selected' : '' ?>>Demonio del Amor (Akuma)</option>
                <option value="Witch Form" <?= ($filterStatus === 'Witch Form') ? 'selected' : '' ?>>Forma de Bruja (Laberinto)</option>
                <option value="Missing in Kaiten" <?= ($filterStatus === 'Missing in Kaiten') ? 'selected' : '' ?>>Anomalía // Kaiten</option>
            </select>
        </div>

        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn-magical">
                <i class="fas fa-filter"></i> Filtrar
            </button>
            <?php if ($search !== '' || $filterArc !== '' || $filterColor !== '' || $filterStatus !== ''): ?>
                <a href="index.php?action=index&realm=<?= htmlspecialchars($activeRealm) ?>" class="btn-magical btn-magical-outline" title="Restablecer Filtros">
                    <i class="fas fa-rotate-left"></i>
                </a>
            <?php endif; ?>
        </div>
    </form>
</section>

<!-- Galería de Tarjetas de la Sección -->
<?php if (empty($characters)): ?>
    <div class="empty-labyrinth-box">
        <div style="margin-bottom: 12px;">
            <?= Config::renderCutieEmblemSvg($isWitchRealm ? 'pixel_hearts' : 'butterfly_moon', 72) ?>
        </div>
        <h3><?= $isWitchRealm ? 'Solo el silencio y la ceniza responden en este rincón del laberinto' : 'No se hallaron Soul Gems en este sendero' ?></h3>
        <p><?= $isWitchRealm ? 'Ningún lamento coincide con tu búsqueda. Puedes volver al memorial completo o inscribir otra alma caída.' : 'Puedes restablecer la búsqueda o inscribir una nueva entidad en esta dimensión.' ?></p>
        <div style="display: flex; justify-content: center; gap: 12px; margin-top: 18px;">
            <a href="index.php?action=index&realm=<?= htmlspecialchars($activeRealm) ?>" class="btn-magical btn-magical-outline">
                <i class="fas fa-rotate-left"></i> Ver Todas
            </a>
            <a href="index.php?action=create&realm=<?= htmlspecialchars($activeRealm) ?>" class="btn-magical btn-magical-primary">
                <i class="fas <?= $isWitchRealm ? 'fa-heart-crack' : 'fa-wand-magic-sparkles' ?>"></i> <?= $isWitchRealm ? 'Inscribir Alma Caída' : 'Forjar Nuevo Contrato' ?>
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="puella-grid">
        <?php foreach ($characters as $char): 
            $cStyle = Config::getSoulGemStyle($char->getSoulGemColor());
            $stStyle = Config::getStatusStyle($char->getStatus());
            $corruption = $char->getSoulCorruption();
            $hasImage = !empty($char->getAvatarImage());
            $isKaiten = stripos($char->getArcEra(), 'Walpurgisnacht') !== false;
            $emblemKey = Config::getEmblemKeyForCharacter($char->getMagicalTitle(), $char->getEntityType(), $char->getSoulGemColor());
        ?>
            <article class="puella-card <?= ($isWitchRealm || $corruption >= 85) ? 'card-corrupted witch-cutout-card' : 'puella-sanctuary-card' ?>" 
                     style="border-color: <?= $isWitchRealm ? 'rgba(148, 163, 184, 0.35)' : $cStyle['border'] ?>; box-shadow: 0 10px 32px <?= $isWitchRealm ? 'rgba(0, 0, 0, 0.85)' : $cStyle['glow'] ?>;"
                     data-id="<?= $char->getId() ?>"
                     data-title="<?= htmlspecialchars($char->getMagicalTitle()) ?>"
                     data-real-name="<?= htmlspecialchars($char->getRealName()) ?>"
                     data-color="<?= htmlspecialchars($char->getSoulGemColor()) ?>"
                     data-arc="<?= htmlspecialchars($char->getArcEra()) ?>"
                     data-karmic="<?= number_format($char->getKarmicPotential()) ?>"
                     data-corruption="<?= $corruption ?>"
                     data-wish="<?= htmlspecialchars($char->getContractWish()) ?>"
                     data-weapon="<?= htmlspecialchars($char->getWeaponMagic()) ?>"
                     data-witch="<?= htmlspecialchars($char->getWitchDoppelName()) ?>"
                     data-class="<?= htmlspecialchars($char->getEntityClass()) ?>"
                     data-status="<?= htmlspecialchars($stStyle['label']) ?>"
                     data-bio="<?= htmlspecialchars($char->getBio() ?? '') ?>"
                     data-image="<?= htmlspecialchars($char->getAvatarImage() ?? '') ?>">

                <!-- Sello de Cartón Recortado Decorativo en la Esquina -->
                <div class="cardboard-corner-stamp" aria-hidden="true">
                    <?= $isWitchRealm ? '🥀 EPITAFIO // ALMA ROTA' : '✦ CONTRATO' ?>
                </div>

                <!-- Encabezado con Ilustración, Cutie Mark Emblem y Gema -->
                <div class="puella-card-header" style="<?= $hasImage ? "background-image: url('" . htmlspecialchars($char->getAvatarImage()) . "');" : "background-color: #160a26;" ?>">
                    <div class="header-badges-top">
                        <span class="karmic-badge" title="<?= $isWitchRealm ? 'Peso del Arrepentimiento' : 'Potencial Kármico' ?>">
                            <i class="fas <?= $isWitchRealm ? 'fa-droplet' : 'fa-sparkles' ?>"></i> <?= number_format($char->getKarmicPotential()) ?> KP
                        </span>

                        <span class="soulgem-color-badge" style="background: <?= $cStyle['badge_bg'] ?>; color: <?= $cStyle['text'] ?>; border: 1px solid <?= $cStyle['border'] ?>;">
                            <?= htmlspecialchars($char->getSoulGemColor()) ?>
                        </span>
                    </div>

                    <!-- Sticker de Insignia Personal (Cutie Mark) + Soul Gem -->
                    <div class="floating-emblem-pair">
                        <div class="card-cutie-mark-sticker" title="Insignia Personal">
                            <?= Config::renderCutieEmblemSvg($emblemKey, 44) ?>
                        </div>
                        <div class="floating-soulgem-badge" title="Impureza: <?= $corruption ?>%">
                            <?= Config::renderSoulGemSvg($char->getSoulGemColor(), $corruption, 46) ?>
                        </div>
                    </div>
                </div>

                <!-- Cuerpo de la Tarjeta -->
                <div class="puella-card-body">
                    <div>
                        <div class="card-tags-row">
                            <span class="arc-pill <?= $isKaiten ? 'arc-pill-kaiten' : '' ?>">
                                <i class="fas <?= $isKaiten ? 'fa-dharmachakra fa-spin' : 'fa-film' ?>"></i>
                                <?= htmlspecialchars($char->getArcEra()) ?>
                            </span>
                            <span class="status-pill" style="background: <?= $stStyle['bg'] ?>; color: <?= $stStyle['color'] ?>; border-color: <?= $stStyle['border'] ?>;">
                                <i class="fas <?= $stStyle['icon'] ?>"></i>
                                <?= htmlspecialchars($char->getStatus()) ?>
                            </span>
                        </div>

                        <h2 class="puella-title">
                            <a href="index.php?action=show&id=<?= $char->getId() ?>">
                                <?= htmlspecialchars($char->getMagicalTitle()) ?>
                            </a>
                        </h2>
                        <div class="puella-realname">
                            <i class="fas <?= $isWitchRealm ? 'fa-heart-crack' : 'fa-signature' ?>" style="color: <?= $cStyle['hex'] ?>;"></i>
                            <?= htmlspecialchars($char->getRealName()) ?>
                            <span style="opacity:0.45;">•</span>
                            <span><?= htmlspecialchars($char->getEntityClass()) ?></span>
                        </div>

                        <!-- Deseo del Contrato o Lamento del Laberinto -->
                        <div class="wish-snippet-box" style="border-left-color: <?= $isWitchRealm ? '#881337' : $cStyle['hex'] ?>;">
                            <div class="wish-snippet-label">
                                <i class="fas <?= $isWitchRealm ? 'fa-heart-crack' : 'fa-feather-pointed' ?>"></i>
                                <?= $isWitchRealm ? 'Último Lamento / Deseo que la Destruyó' : 'Deseo del Contrato' ?>
                            </div>
                            <p class="wish-snippet-text">
                                “<?= htmlspecialchars($char->getContractWish()) ?>”
                            </p>
                        </div>

                        <!-- Arma/Poder y Bruja/Familiares -->
                        <div class="puella-meta-grid">
                            <div>
                                <div class="meta-item-label"><?= $isWitchRealm ? 'Prisión del Laberinto' : 'Arma / Magia' ?></div>
                                <div class="meta-item-val" title="<?= htmlspecialchars($char->getWeaponMagic()) ?>">
                                    <?= htmlspecialchars($char->getWeaponMagic()) ?>
                                </div>
                            </div>
                            <div>
                                <div class="meta-item-label"><?= $isWitchRealm ? 'Cortejo Fúnebre' : 'Bruja / Doppel' ?></div>
                                <div class="meta-item-val" style="color: var(--accent-gold);" title="<?= htmlspecialchars($char->getWitchDoppelName()) ?>">
                                    <?= htmlspecialchars($char->getWitchDoppelName()) ?>
                                </div>
                            </div>
                        </div>

                        <!-- Barra de Impureza / Oscuridad -->
                        <div class="corruption-meter-container">
                            <div class="corruption-meter-header">
                                <span>
                                    <i class="fas <?= ($corruption >= 85) ? 'fa-heart-crack' : 'fa-gem' ?>" style="color: <?= $cStyle['hex'] ?>;"></i>
                                    <?= $isWitchRealm ? 'DOLOR EN LA GRIEF SEED' : 'IMPUREZA DE SOUL GEM' ?>
                                </span>
                                <div class="corruption-quick-actions">
                                    <strong style="color: <?= ($corruption >= 80) ? '#fda4af' : '#fff' ?>;"><?= $corruption ?>%</strong>
                                    <a href="index.php?action=purify&id=<?= $char->getId() ?>" class="mini-gem-btn purify-btn" title="Aliviar Dolor (-35%)">
                                        <i class="fas fa-wand-sparkles"></i> <?= $isWitchRealm ? 'Consolar' : 'Purificar' ?>
                                    </a>
                                    <a href="index.php?action=corrupt&id=<?= $char->getId() ?>" class="mini-gem-btn corrupt-btn" title="Hundir en el Llanto (+30%)">
                                        <i class="fas fa-droplet"></i> <?= $isWitchRealm ? 'Lamento' : 'Doppel' ?>
                                    </a>
                                </div>
                            </div>
                            <div class="corruption-progress-bar">
                                <div class="corruption-progress-fill" 
                                     style="width: <?= max($corruption, 4) ?>%; background: <?= $isWitchRealm ? 'linear-gradient(90deg, #334155, #4c0519, #881337)' : 'linear-gradient(90deg, ' . $cStyle['hex'] . ', #9333ea, #e11d48)' ?>;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="puella-card-actions">
                        <button type="button" class="btn-magical btn-quick-view" title="Lectura Rápida">
                            <i class="fas fa-book-open"></i> <?= $isWitchRealm ? 'Epitafio' : 'Crónica' ?>
                        </button>
                        <a href="index.php?action=show&id=<?= $char->getId() ?>" class="btn-magical" title="Ver Crónica Completa">
                            <i class="fas fa-eye"></i> <?= $isWitchRealm ? 'Velar' : 'Ver' ?>
                        </a>
                        <a href="index.php?action=edit&id=<?= $char->getId() ?>" class="btn-magical" title="Reescribir Destino">
                            <i class="fas fa-pen-fancy"></i> Editar
                        </a>
                        <button type="button" 
                                class="btn-magical btn-magical-danger btn-open-delete-modal" 
                                data-id="<?= $char->getId() ?>" 
                                data-name="<?= htmlspecialchars($char->getMagicalTitle()) ?>"
                                title="Liberar / Disolver">
                            <i class="fas fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
