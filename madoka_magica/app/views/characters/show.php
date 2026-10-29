<?php
use App\Config\Config;
/**
 * Vista de Crónica Detallada (Chica Mágica o Epitafio Fúnebre de Bruja)
 */
$id = $character->getId();
$isWitchRealm = ($character->getEntityType() === 'witch');
$cStyle = Config::getSoulGemStyle($character->getSoulGemColor());
$stStyle = Config::getStatusStyle($character->getStatus());
$corruption = $character->getSoulCorruption();
$hasImage = !empty($character->getAvatarImage());
$emblemKey = Config::getEmblemKeyForCharacter($character->getMagicalTitle(), $character->getEntityType(), $character->getSoulGemColor());
?>

<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <a href="index.php?action=index&realm=<?= htmlspecialchars($character->getEntityType()) ?>" class="btn-magical btn-magical-outline">
        <i class="fas fa-arrow-left"></i> Volver <?= $isWitchRealm ? 'al Cementerio del Laberinto' : 'al Santuario de Chicas Mágicas' ?>
    </a>
    
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="index.php?action=purify&id=<?= $id ?>&from=show" class="btn-magical" style="border-color: #64748b; color: #cbd5e1;">
            <i class="fas fa-wand-sparkles"></i> <?= $isWitchRealm ? 'Aliviar Lamento (-35%)' : 'Purificar con Grief Seed (-35%)' ?>
        </a>
        <a href="index.php?action=corrupt&id=<?= $id ?>&from=show" class="btn-magical" style="border-color: #881337; color: #fda4af;">
            <i class="fas fa-droplet"></i> <?= $isWitchRealm ? 'Hundir en la Desesperación (+30%)' : 'Invocar Doppel (+30%)' ?>
        </a>
        <a href="index.php?action=edit&id=<?= $id ?>" class="btn-magical btn-magical-gold">
            <i class="fas fa-pen-fancy"></i> Reescribir Destino
        </a>
        <button type="button" 
                class="btn-magical btn-magical-danger btn-open-delete-modal" 
                data-id="<?= $id ?>" 
                data-name="<?= htmlspecialchars($character->getMagicalTitle()) ?>">
            <i class="fas fa-heart-crack"></i> <?= $isWitchRealm ? 'Conceder el Descanso Eterno' : 'Liberar Soul Gem' ?>
        </button>
    </div>
</div>

<!-- Crónica Principal -->
<div class="form-card dossier-main-card" style="border-color: <?= $isWitchRealm ? 'rgba(148, 163, 184, 0.35)' : $cStyle['border'] ?>; box-shadow: 0 0 42px <?= $isWitchRealm ? 'rgba(0, 0, 0, 0.9)' : $cStyle['glow'] ?>;">
    
    <div class="dossier-split-grid">
        <div>
            <div class="dossier-portrait-frame" style="border-color: <?= $isWitchRealm ? 'rgba(136, 19, 55, 0.65)' : $cStyle['border'] ?>; box-shadow: 0 0 25px <?= $isWitchRealm ? 'rgba(0, 0, 0, 0.85)' : $cStyle['glow'] ?>; <?= $hasImage ? "background-image: url('" . htmlspecialchars($character->getAvatarImage()) . "');" : "" ?>">
                <div style="position: absolute; top: 14px; left: 14px; z-index: 2;">
                    <span class="karmic-badge">
                        <i class="fas <?= $isWitchRealm ? 'fa-droplet' : 'fa-sparkles' ?>"></i> <?= number_format($character->getKarmicPotential()) ?> KP
                    </span>
                </div>

                <div style="position: absolute; top: 14px; right: 14px; z-index: 2;">
                    <span class="soulgem-color-badge" style="background: <?= $cStyle['badge_bg'] ?>; color: <?= $cStyle['text'] ?>;">
                        <?= htmlspecialchars($character->getSoulGemColor()) ?>
                    </span>
                </div>

                <div class="dossier-portrait-footer">
                    <?= $isWitchRealm ? 'EPITAFIO DE CENIZA' : 'SELLO DE LA LEY DE LOS CICLOS' ?> #<?= str_pad((string)$id, 4, '0', STR_PAD_LEFT) ?> // <?= strtoupper(htmlspecialchars($character->getArcEra())) ?>
                </div>
            </div>

            <!-- Pedestal de la Soul Gem / Grief Seed -->
            <div class="soulgem-pedestal-box" style="margin-bottom: 12px;">
                <div>
                    <?= Config::renderSoulGemSvg($character->getSoulGemColor(), $corruption, 64) ?>
                </div>
                <div>
                    <div style="font-family: var(--font-mono); font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">
                        <?= $isWitchRealm ? 'Ataúd del Corazón (Grief Seed)' : 'Resonancia de Gema del Alma' ?>
                    </div>
                    <div style="font-family: var(--font-heading); font-size: 1.05rem; color: <?= $cStyle['hex'] ?>; font-weight: 700;">
                        <?= htmlspecialchars($cStyle['label']) ?>
                    </div>
                    <div style="font-size: 0.82rem; color: #cbd5e1; margin-top: 2px;">
                        <?= ($isWitchRealm || $corruption >= 85) ? '🥀 Sin retorno: la esperanza que pidió su deseo se ha extinguido' : '✦ Luz armónica con la Ley de los Ciclos' ?>
                    </div>
                </div>
            </div>

            <!-- Pedestal de Insignia Personal (Cutie Mark / Sello del Laberinto) -->
            <div class="soulgem-pedestal-box cutie-pedestal-box">
                <div>
                    <?= Config::renderCutieEmblemSvg($emblemKey, 60) ?>
                </div>
                <div>
                    <div style="font-family: var(--font-mono); font-size: 0.72rem; color: var(--accent-gold); text-transform: uppercase;">
                        <?= $isWitchRealm ? 'Marca Fúnebre del Laberinto' : 'Insignia Personal (Magical Mark)' ?>
                    </div>
                    <div style="font-family: var(--font-heading); font-size: 0.95rem; color: #fff; font-weight: 700;">
                        <?= $isWitchRealm ? 'Sello de Desesperación' : 'Emblema de Contrato' ?>
                    </div>
                    <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 2px;">
                        <?= $isWitchRealm ? 'Representación simbólica de su lamento eterno' : 'Símbolo astral manifestado al sellar su deseo' ?>
                    </div>
                </div>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 8px; flex-wrap: wrap;">
                    <h1 style="font-size: 2.1rem; color: #fff; margin: 0;">
                        <?= htmlspecialchars($character->getMagicalTitle()) ?>
                    </h1>

                    <span class="status-pill" style="background: <?= $stStyle['bg'] ?>; color: <?= $stStyle['color'] ?>; border-color: <?= $stStyle['border'] ?>; font-size: 0.85rem; padding: 5px 14px;">
                        <i class="fas <?= $stStyle['icon'] ?>"></i>
                        <?= htmlspecialchars($stStyle['label']) ?>
                    </span>
                </div>

                <div style="font-family: var(--font-mono); font-size: 1.05rem; color: var(--text-muted); margin-bottom: 22px;">
                    <i class="fas <?= $isWitchRealm ? 'fa-heart-crack' : 'fa-feather' ?>" style="color: <?= $cStyle['hex'] ?>; margin-right: 6px;"></i>
                    <?= $isWitchRealm ? 'Naturaleza del Dolor & Quién Fue en Vida:' : 'Identidad Verdadera:' ?> <strong style="color: #fff;"><?= htmlspecialchars($character->getRealName()) ?></strong>
                </div>

                <!-- Deseo del Contrato o Lamento del Laberinto -->
                <div class="dossier-wish-banner" style="border-color: <?= $isWitchRealm ? 'rgba(136, 19, 55, 0.7)' : $cStyle['border'] ?>;">
                    <div class="dossier-wish-header" style="color: <?= $isWitchRealm ? '#fda4af' : $cStyle['hex'] ?>;">
                        <i class="fas fa-quote-left"></i> <?= $isWitchRealm ? 'ÚLTIMO LAMENTO QUE REPITE EN SOLEDAD DENTRO DE SU BARRERA' : 'DESEO DEL CONTRATO SELLADO CON KYUBEY' ?>
                    </div>
                    <blockquote class="dossier-wish-text">
                        “<?= htmlspecialchars($character->getContractWish()) ?>”
                    </blockquote>
                </div>

                <div class="dossier-specs-grid">
                    <div class="dossier-spec-item" style="border-left-color: var(--accent-pink);">
                        <div class="meta-item-label">Arco / Película</div>
                        <div class="dossier-spec-val"><?= htmlspecialchars($character->getArcEra()) ?></div>
                    </div>

                    <div class="dossier-spec-item" style="border-left-color: var(--accent-purple);">
                        <div class="meta-item-label"><?= $isWitchRealm ? 'Condena Existencial' : 'Rango Existencial' ?></div>
                        <div class="dossier-spec-val"><?= htmlspecialchars($character->getEntityClass()) ?></div>
                    </div>

                    <div class="dossier-spec-item" style="border-left-color: var(--accent-gold);">
                        <div class="meta-item-label"><?= $isWitchRealm ? 'Testigos del Cortejo Fúnebre' : 'Forma de Bruja / Doppel' ?></div>
                        <div class="dossier-spec-val" style="color: var(--accent-gold);"><?= htmlspecialchars($character->getWitchDoppelName()) ?></div>
                    </div>
                </div>

                <div class="dossier-meter-box">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <span style="font-family: var(--font-mono); font-size: 0.85rem; color: <?= $isWitchRealm ? '#fda4af' : $cStyle['hex'] ?>; font-weight: 700;">
                            <i class="fas <?= $isWitchRealm ? 'fa-heart-crack' : 'fa-gem' ?>"></i> <?= $isWitchRealm ? 'PESO DEL ARREPENTIMIENTO EN LA GRIEF SEED' : 'ÍNDICE DE IMPUREZA DE SOUL GEM' ?>
                        </span>
                        <span style="font-family: var(--font-heading); font-size: 1.25rem; color: #fff; font-weight: 800;">
                            <?= $corruption ?>%
                        </span>
                    </div>
                    <div class="corruption-progress-bar" style="height: 12px;">
                        <div class="corruption-progress-fill" style="width: <?= max($corruption, 4) ?>%; background: <?= $isWitchRealm ? 'linear-gradient(90deg, #334155, #4c0519, #881337)' : 'linear-gradient(90deg, ' . $cStyle['hex'] . ', #9333ea, #e11d48)' ?>;"></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-family: var(--font-mono); font-size: 0.74rem; color: var(--text-muted); margin-top: 6px;">
                        <span>0% (Recuerdo lejano de su sonrisa)</span>
                        <span>100% (Abismo absoluto sin retorno)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="dossier-section-panel" style="border-color: rgba(148, 163, 184, 0.25); background: rgba(15, 23, 42, 0.35);">
        <h3 style="font-size: 1.05rem; color: var(--accent-gold); margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
            <i class="fas <?= $isWitchRealm ? 'fa-skull' : 'fa-wand-magic-sparkles' ?>"></i> <?= $isWitchRealm ? 'PRISIÓN DEL LABERINTO Y MANIFESTACIÓN DE SU TRAGEDIA' : 'ARMAMENTO MÁGICO & HABILIDADES ARCANAS' ?>
        </h3>
        <p style="font-size: 1.1rem; color: #fff; font-weight: 600;">
            <?= htmlspecialchars($character->getWeaponMagic()) ?>
        </p>
    </div>

    <div class="dossier-section-panel" style="margin-bottom: 0;">
        <h3 style="font-size: 1.05rem; color: var(--accent-pink); margin-bottom: 10px; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-book-open"></i> <?= $isWitchRealm ? 'MEMORIA FÚNEBRE Y ECO EN WALPURGISNACHT: RISING (廻天)' : 'CRÓNICA EN EL MULTIVERSO & WALPURGISNACHT: RISING (廻天)' ?>
        </h3>
        <p style="font-size: 1rem; color: #e2e8f0; line-height: 1.75;">
            <?= nl2br(htmlspecialchars($character->getBio() ?: 'Sin registros adicionales en los anales de la Ley de los Ciclos.')) ?>
        </p>
    </div>
</div>
