<?php
use App\Config\Config;
/**
 * Vista de Creación de Chica Mágica o Bruja del Laberinto
 */
$colorsList = Config::getSoulGemColors();
$isWitchRealm = ($character->getEntityType() === 'witch');
?>

<div style="margin-bottom: 22px;">
    <a href="index.php?action=index&realm=<?= htmlspecialchars($character->getEntityType()) ?>" class="btn-magical btn-magical-outline">
        <i class="fas fa-arrow-left"></i> Volver a <?= $isWitchRealm ? 'la Sección Brujas' : 'la Sección Chicas Mágicas' ?>
    </a>
</div>

<div class="section-header-block">
    <div>
        <h1 class="section-main-title">
            <i class="fas <?= $isWitchRealm ? 'fa-skull-crossbones' : 'fa-wand-magic-sparkles' ?>" style="color: var(--accent-pink);"></i>
            <span><?= $isWitchRealm ? 'Invocar Nueva Bruja en el Laberinto' : 'Forjar Nuevo Contrato de Chica Mágica' ?></span>
        </h1>
        <p class="section-subtitle">
            <?= $isWitchRealm ? 'MANIFESTACIÓN DE BARRERA, GRIEF SEED Y FAMILIARES DE CARTÓN' : 'SELLADO DE DESEO KÁRMICO Y NACIMIENTO DE UNA NUEVA SOUL GEM' ?>
        </p>
    </div>
</div>

<!-- Preajustes Rápidos para Chicas Mágicas y Brujas -->
<div class="preset-bar-magical">
    <div class="preset-bar-title">
        <i class="fas fa-sparkles"></i> <strong>INVOCACIÓN RÁPIDA CANÓNICA (Haz clic para autocompletar):</strong>
    </div>
    <div class="preset-buttons-wrap">
        <button type="button" class="btn-magical btn-preset-puella"
                data-type="puella_magi"
                data-title="Yachiyo Nanami // Lanza de Agua Absoluta"
                data-real="Yachiyo Nanami"
                data-color="Sapphire Blue"
                data-arc="Magia Record (Kamihama)"
                data-karmic="7900"
                data-corruption="28"
                data-class="Puella Magi Veterana"
                data-wish="¡Quiero sobrevivir y convertirme en una estrella!"
                data-weapon="Alabarda Tridente de Torrente / Multiplicación de Lanzas / Doppel Campanella"
                data-witch="Campanella (Doppel del Boleto de Ida)"
                data-image="assets/img/yachiyo.svg"
                data-status="Active"
                data-bio="Veterana de siete años en la ciudad de Kamihama y mentora de Iroha Tamaki. Investiga los Rumores y el misterio de la salvación de las chicas mágicas.">
            🌸 + Yachiyo Nanami (Chica Mágica)
        </button>

        <button type="button" class="btn-magical btn-preset-puella"
                data-type="puella_magi"
                data-title="Oriko Mikuni // Oráculo Blanco"
                data-real="Oriko Mikuni"
                data-color="Emerald Green"
                data-arc="Serie Original (TV)"
                data-karmic="6400"
                data-corruption="45"
                data-class="Puella Magi Vidente"
                data-wish="¡Quiero conocer el verdadero propósito de mi existencia!"
                data-weapon="Orbes de Precognición / Esferas de Luz / Visión de Líneas Temporales"
                data-witch="Sotria (Bruja del Santuario)"
                data-image="assets/img/oriko.svg"
                data-status="Active"
                data-bio="Portadora del don de la clarividencia que vislumbró el fin del mundo e intentó alterar el destino de Mitakihara junto a Kirika Kure.">
            🌸 + Oriko Mikuni (Chica Mágica)
        </button>

        <button type="button" class="btn-magical btn-preset-puella"
                data-type="witch"
                data-title="Ophelia // La Bruja del Caballo de Guerra"
                data-real="Forma de Bruja de Kyoko (Naturaleza: Abandono)"
                data-color="Crimson Red"
                data-arc="The Rebellion Story"
                data-karmic="15400"
                data-corruption="100"
                data-class="Bruja de la Catedral"
                data-wish="Galopar eternamente entre llamas y vitrales rotos sin volver a confiar en las promesas del mundo."
                data-weapon="Lanza de Fuego de Caballería / Vitrales de Ilusión / Carga Espectral"
                data-witch="Familiares Sombra de Kazamino"
                data-image="assets/img/ophelia.svg"
                data-status="Witch Form"
                data-bio="La bruja con cabeza de vela ardiente que cabalga a través de un laberinto de vitrales góticos y recuerdos familiares fragmentados.">
            🌑 + Ophelia (Bruja)
        </button>

        <button type="button" class="btn-magical btn-preset-puella"
                data-type="witch"
                data-title="Kyubey // Cosechador del Jardín de Plata"
                data-real="Colectivo Incubador (Naturaleza: Entropía)"
                data-color="Pure White"
                data-arc="Walpurgisnacht: Rising"
                data-karmic="50000"
                data-corruption="100"
                data-class="Entidad Subyugada"
                data-wish="Recolectar la energía nacida entre la esperanza y la desesperación para prolongar la vida del universo."
                data-weapon="Forja de Contratos / Absorción de Maldiciones del Mundo Reescrito"
                data-witch="Enjambre de Incubadores"
                data-image="assets/img/kyubey.svg"
                data-status="Subjugated"
                data-bio="Tras la rebelión de Akuma Homura y durante Walpurgisnacht: Rising, los Incubadores permanecen cautivos bajo el Jardín de Plata soportando las maldiciones de la nueva realidad.">
            🌑 + Kyubey Cautivo (Entidad)
        </button>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert-magical alert-magical-danger">
        <div>
            <div style="font-weight: 700; margin-bottom: 6px;">
                <i class="fas fa-triangle-exclamation"></i> Anomalía en el ritual:
            </div>
            <ul style="padding-left: 20px; font-size: 0.92rem;">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

<div class="form-layout-split">
    <!-- Columna Izquierda: Formulario -->
    <div class="form-card">
        <form method="POST" action="index.php?action=store" id="puellaForm">
            <div class="form-group">
                <label class="form-label">Sección / Dimensión de Destino <span class="req">*</span></label>
                <select name="entity_type" id="input_entity_type" class="input-magical">
                    <option value="puella_magi" <?= ($character->getEntityType() === 'puella_magi') ? 'selected' : '' ?>>🌸 Sección I: Chicas Mágicas (Santuario Puella Magi)</option>
                    <option value="witch" <?= ($character->getEntityType() === 'witch') ? 'selected' : '' ?>>🌑 Sección II: Laberinto de las Brujas (Gekidan Inu Curry)</option>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">
                        Nombre Mágico o Título de la Bruja <span class="req">*</span>
                    </label>
                    <input type="text" name="magical_title" id="input_magical_title" 
                           class="input-magical" value="<?= htmlspecialchars($character->getMagicalTitle()) ?>" 
                           placeholder="Ej. Ultimate Madoka // Walpurgisnacht..." required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Nombre Real o Naturaleza de la Bruja <span class="req">*</span>
                    </label>
                    <input type="text" name="real_name" id="input_real_name" 
                           class="input-magical" value="<?= htmlspecialchars($character->getRealName()) ?>" 
                           placeholder="Ej. Madoka Kaname o Naturaleza: Desamparo" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Color de Soul Gem / Grief Seed</label>
                    <select name="soul_gem_color" id="input_soul_gem_color" class="input-magical">
                        <?php 
                        $selectedColor = $character->getSoulGemColor();
                        foreach ($colorsList as $col): ?>
                            <option value="<?= $col ?>" <?= ($selectedColor === $col) ? 'selected' : '' ?>><?= $col ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Arco / Película de la Serie</label>
                    <input type="text" name="arc_era" id="input_arc_era" 
                           class="input-magical" value="<?= htmlspecialchars($character->getArcEra()) ?>" 
                           list="arc_suggestions">
                    <datalist id="arc_suggestions">
                        <option value="Walpurgisnacht: Rising">
                        <option value="The Rebellion Story">
                        <option value="Serie Original (TV)">
                        <option value="Magia Record (Kamihama)">
                    </datalist>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Potencial Kármico (KP) <span class="req">*</span></label>
                    <input type="number" name="karmic_potential" id="input_karmic_potential" 
                           class="input-magical" min="0" max="999999" value="<?= (int)($character->getKarmicPotential() ?: 6500) ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Nivel de Impureza / Oscuridad (0% – 100%) <span class="req">*</span></label>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <input type="range" name="soul_corruption" id="input_soul_corruption" 
                               min="0" max="100" value="<?= (int)$character->getSoulCorruption() ?>" style="flex: 1; accent-color: var(--accent-pink);">
                        <span id="corruption_val_display" class="karmic-badge" style="min-width: 58px; justify-content: center;">
                            <?= (int)$character->getSoulCorruption() ?>%
                        </span>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Rango / Clase Existencial</label>
                    <input type="text" name="entity_class" id="input_entity_class" 
                           class="input-magical" value="<?= htmlspecialchars($character->getEntityClass()) ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Estado en la Línea Temporal</label>
                    <select name="status" id="input_status" class="input-magical">
                        <option value="Active" <?= ($character->getStatus() === 'Active') ? 'selected' : '' ?>>Puella Magi Activa</option>
                        <option value="Law of Cycles" <?= ($character->getStatus() === 'Law of Cycles') ? 'selected' : '' ?>>Ley de los Ciclos (Divinidad)</option>
                        <option value="Ascended Demon" <?= ($character->getStatus() === 'Ascended Demon') ? 'selected' : '' ?>>Demonio del Amor (Akuma)</option>
                        <option value="Witch Form" <?= ($character->getStatus() === 'Witch Form') ? 'selected' : '' ?>>Forma de Bruja (Laberinto Activo)</option>
                        <option value="Missing in Kaiten" <?= ($character->getStatus() === 'Missing in Kaiten') ? 'selected' : '' ?>>Anomalía // Walpurgisnacht: Rising</option>
                        <option value="Subjugated" <?= ($character->getStatus() === 'Subjugated') ? 'selected' : '' ?>>Subyugado en el Jardín de Plata</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">
                    Deseo del Contrato o Maldición del Laberinto <span class="req">*</span>
                </label>
                <textarea name="contract_wish" id="input_contract_wish" class="input-magical" style="min-height: 75px;" 
                          placeholder="«Deseo borrar a todas las brujas antes de que nazcan...»" required><?= htmlspecialchars($character->getContractWish()) ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">
                        Arma Mágica o Poder del Laberinto <span class="req">*</span>
                    </label>
                    <input type="text" name="weapon_magic" id="input_weapon_magic" 
                           class="input-magical" value="<?= htmlspecialchars($character->getWeaponMagic()) ?>" 
                           placeholder="Ej. Arco de Rosa Cósmico, Engranajes Colosales..." required>
                </div>

                <div class="form-group">
                    <label class="form-label">Forma de Bruja / Familiares del Cortejo</label>
                    <input type="text" name="witch_doppel_name" id="input_witch_doppel_name" 
                           class="input-magical" value="<?= htmlspecialchars($character->getWitchDoppelName()) ?>" 
                           placeholder="Ej. Kriemhild Gretchen, Clara Dolls, Anthony...">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Ilustración / Retrato</label>
                <input type="text" name="avatar_image" id="input_avatar_image" 
                       class="input-magical" value="<?= htmlspecialchars($character->getAvatarImage() ?? 'assets/img/madoka.svg') ?>" 
                       list="image_suggestions">
                <datalist id="image_suggestions">
                    <option value="assets/img/madoka.svg">Ultimate Madoka</option>
                    <option value="assets/img/homura.svg">Akuma Homura</option>
                    <option value="assets/img/mami.svg">Mami Tomoe</option>
                    <option value="assets/img/sayaka.svg">Sayaka Miki</option>
                    <option value="assets/img/kyoko.svg">Kyoko Sakura</option>
                    <option value="assets/img/nagisa.svg">Nagisa Momoe</option>
                    <option value="assets/img/walpurgis.svg">Walpurgisnacht</option>
                    <option value="assets/img/gretchen.svg">Kriemhild Gretchen</option>
                    <option value="assets/img/homulilly.svg">Homulilly</option>
                    <option value="assets/img/oktavia.svg">Oktavia von Seckendorff</option>
                    <option value="assets/img/charlotte.svg">Charlotte</option>
                    <option value="assets/img/candeloro.svg">Candeloro</option>
                    <option value="assets/img/ophelia.svg">Ophelia</option>
                    <option value="assets/img/gertrud.svg">Gertrud</option>
                    <option value="assets/img/yachiyo.svg">Yachiyo Nanami</option>
                    <option value="assets/img/oriko.svg">Oriko Mikuni</option>
                </datalist>
            </div>

            <div class="form-group">
                <label class="form-label">Crónica e Historia hasta Walpurgisnacht: Rising</label>
                <textarea name="bio" id="input_bio" class="input-magical" placeholder="Relata su historia a través de las líneas temporales..."><?= htmlspecialchars($character->getBio() ?? '') ?></textarea>
            </div>

            <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 25px;">
                <a href="index.php?action=index&realm=<?= htmlspecialchars($character->getEntityType()) ?>" class="btn-magical btn-magical-outline">Cancelar</a>
                <button type="submit" class="btn-magical btn-magical-primary" style="padding: 12px 28px;">
                    <i class="fas fa-gem"></i> Sellar e Inscribir Destino
                </button>
            </div>
        </form>
    </div>

    <!-- Columna Derecha: Vista Previa en Vivo -->
    <div>
        <div class="preview-sticky">
            <div class="preview-header-tag">
                <span><i class="fas fa-eye"></i> PROYECCIÓN KÁRMICA EN VIVO</span>
                <span class="kaiten-tag">ESPEJO MÁGICO</span>
            </div>

            <article class="puella-card" id="prev_card">
                <div class="puella-card-header" id="prev_avatar_img" style="background-image: url('<?= htmlspecialchars($character->getAvatarImage() ?? 'assets/img/madoka.svg') ?>');">
                    <div class="header-badges-top">
                        <span class="karmic-badge" id="prev_karmic">
                            <i class="fas fa-sparkles"></i> 6,500 KP
                        </span>
                        <span class="soulgem-color-badge" id="prev_color_badge">
                            Pink
                        </span>
                    </div>
                </div>

                <div class="puella-card-body">
                    <div>
                        <div class="card-tags-row">
                            <span class="arc-pill arc-pill-kaiten" id="prev_arc">
                                <i class="fas fa-dharmachakra fa-spin"></i> Walpurgisnacht: Rising
                            </span>
                            <span class="status-pill" id="prev_status">Active</span>
                        </div>

                        <h2 class="puella-title" id="prev_title">Nombre Mágico</h2>
                        <div class="puella-realname" id="prev_real_name">Identidad • Clase</div>

                        <div class="wish-snippet-box" id="prev_wish_box">
                            <div class="wish-snippet-label">
                                <i class="fas fa-feather-pointed"></i> Deseo / Maldición
                            </div>
                            <p class="wish-snippet-text" id="prev_wish">“Formula tu deseo...”</p>
                        </div>

                        <div class="puella-meta-grid">
                            <div>
                                <div class="meta-item-label">Arma / Poder</div>
                                <div class="meta-item-val" id="prev_weapon">Arma Arcana</div>
                            </div>
                            <div>
                                <div class="meta-item-label">Bruja / Familiares</div>
                                <div class="meta-item-val" id="prev_witch" style="color: var(--accent-gold);">Forma Oculta</div>
                            </div>
                        </div>

                        <div class="corruption-meter-container">
                            <div class="corruption-meter-header">
                                <span><i class="fas fa-gem"></i> RESONANCIA DE SOMBRA</span>
                                <strong id="prev_corruption_text">10%</strong>
                            </div>
                            <div class="corruption-progress-bar">
                                <div class="corruption-progress-fill" id="prev_corruption_bar" style="width: 10%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </div>
</div>
