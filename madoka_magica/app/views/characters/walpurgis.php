<?php
use App\Config\Config;
/**
 * Vista Especial: Walpurgisnacht: Rising (Kaiten), Cronología & Simulador de Contrato de Kyubey
 */
?>

<div style="margin-bottom: 22px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="index.php?action=index&realm=puella_magi" class="btn-magical btn-magical-outline">
            <i class="fas fa-wand-magic-sparkles"></i> Ir a Sección Chicas Mágicas
        </a>
        <a href="index.php?action=witches" class="btn-magical btn-magical-outline">
            <i class="fas fa-skull-crossbones"></i> Ir a Sección Brujas
        </a>
    </div>
    <a href="index.php?action=create" class="btn-magical btn-magical-primary">
        <i class="fas fa-feather-pointed"></i> Inscribir Nueva Entidad de Kaiten
    </a>
</div>

<!-- Hero Teatral: Walpurgisnacht: Rising -->
<section class="kaiten-showcase-hero">
    <div class="kaiten-gear-backdrop" aria-hidden="true">
        <i class="fas fa-dharmachakra"></i>
    </div>

    <div class="kaiten-hero-content">
        <span class="kaiten-movie-pill">
            <i class="fas fa-film"></i> GEKIDAN INU CURRY // SHAFT • PELÍCULA 4: 劇場版 魔法少女まどか☆マギカ〈ワルプルギスの廻天〉
        </span>
        <h1 class="kaiten-hero-title">
            WALPURGISNACHT: <span class="text-gradient-kaiten">RISING</span>
        </h1>
        <p class="kaiten-hero-lead">
            «Ahora, continuemos con la historia. El jardín de plata que Akuma Homura tejió por amor comienza a fracturarse cuando el teléfono suena en la medianoche y los engranajes de la Noche de Walpurgis vuelven a girar.»
        </p>

        <div class="kaiten-pillars-grid">
            <div class="kaiten-pillar-card">
                <div class="pillar-icon"><?= Config::renderCutieEmblemSvg('angel_halo', 52) ?></div>
                <h3>El Despertar de Madoka</h3>
                <p>Separada de su divinidad como la Ley de los Ciclos al final de <em>Rebellion</em>, Madoka Kaname manifiesta un nuevo traje mágico con encajes carmesí y listones oscuros ante la inminente colisión de ambos universos.</p>
            </div>

            <div class="kaiten-pillar-card">
                <div class="pillar-icon"><?= Config::renderCutieEmblemSvg('tentacle_orb', 52) ?></div>
                <h3>Las Homuras y las Clara Dolls</h3>
                <p>En el mundo reescrito coexisten distintas facetas de Homura Akemi y sus 15 muñecas de cartón (incluyendo a <em>Ai Yo</em>, el Amor), mientras la culpa y el deseo de proteger a Madoka sostienen una realidad inestable.</p>
            </div>

            <div class="kaiten-pillar-card">
                <div class="pillar-icon"><?= Config::renderCutieEmblemSvg('spider_moon', 52) ?></div>
                <h3>El Giro del Escenario (Kaiten)</h3>
                <p>Sayaka Miki aparece con el rostro vendado, Mami Tomoe adopta su armadura de gala dorada y Nagisa/Charlotte alerta del regreso de <strong>Walpurgisnacht</strong>, el conglomerado kármico que el falso mundo no puede borrar.</p>
            </div>
        </div>
    </div>
</section>

<!-- Cronología Interactiva de la Saga -->
<section style="margin-bottom: 45px;">
    <div class="section-header-block">
        <div>
            <h2 class="section-main-title">
                <?= Config::renderCutieEmblemSvg('celestial_hourglass', 38) ?>
                <span>Cronología Kármica // De la Serie Original a Walpurgisnacht: Rising</span>
            </h2>
            <p class="section-subtitle">EVOLUCIÓN DE LAS LEYES DEL UNIVERSO A TRAVÉS DE LAS CUATRO ERAS</p>
        </div>
    </div>

    <div class="timeline-kaiten-grid">
        <div class="timeline-step-card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                <span class="timeline-era-badge" style="margin-bottom:0;">ERA I • SERIE ORIGINAL (EP. 1–11)</span>
                <?= Config::renderCutieEmblemSvg('celestial_hourglass', 36) ?>
            </div>
            <h3>La Espiral de los 100 Bucles</h3>
            <p>Kyubey otorga deseos a cambio de convertir almas en <strong>Soul Gems</strong> que inevitablemente germinan en <strong>Grief Seeds</strong>. Homura Akemi retrocede en el tiempo casi cien veces intentando evitar que Madoka haga un contrato o muera ante Walpurgisnacht, acumulando un potencial kármico infinito sobre Madoka.</p>
        </div>

        <div class="timeline-step-card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                <span class="timeline-era-badge" style="border-color: var(--accent-pink); color: var(--accent-pink); margin-bottom:0;">ERA II • LEY DE LOS CICLOS (EP. 12 / ETERNAL)</span>
                <?= Config::renderCutieEmblemSvg('angel_halo', 36) ?>
            </div>
            <h3>El Deseo de Ultimate Madoka</h3>
            <p>Madoka pide destruir a todas las brujas en el pasado, presente y futuro antes de que nazcan. Se convierte en un concepto cósmico (la <strong>Ley de los Ciclos</strong>), reescribiendo el universo donde las Puella Magi ya no se vuelven brujas, sino que son guiadas al cielo al agotarse sus gemas.</p>
        </div>

        <div class="timeline-step-card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                <span class="timeline-era-badge" style="border-color: var(--accent-purple); color: var(--accent-purple); margin-bottom:0;">ERA III • THE REBELLION STORY</span>
                <?= Config::renderCutieEmblemSvg('dripping_cleaver', 36) ?>
            </div>
            <h3>El Jardín de Plata y Akuma Homura</h3>
            <p>Los Incubadores aíslan la Soul Gem de Homura creando el laberinto de <strong>Homulilly</strong>. Cuando Ultimate Madoka desciende junto a Sayaka y Nagisa para salvarla, Homura divide a la Diosa en dos, usurpa su poder mediante la fuerza de su <strong>Amor</strong> y somete a Kyubey para cargar con las maldiciones del mundo.</p>
        </div>

        <div class="timeline-step-card timeline-step-active">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                <span class="timeline-era-badge" style="border-color: var(--accent-gold); color: var(--accent-gold); margin-bottom:0;">ERA IV • WALPURGISNACHT: RISING (廻天)</span>
                <?= Config::renderCutieEmblemSvg('spider_moon', 36) ?>
            </div>
            <h3>El Telón de la Noche de Walpurgis</h3>
            <p>El paraíso artificial de Homura comienza a resquebrajarse. Un teléfono antiguo repica en la oscuridad, las Clara Dolls cobran autonomía, el Quinteto Sagrado despierta entre vendas y recuerdos prohibidos, y el gran engranaje de <strong>Walpurgisnacht</strong> se alza para reclamar el destino pendiente.</p>
        </div>
    </div>
</section>

<!-- Simulador Interactivo de Contrato de Kyubey -->
<section class="kyubey-simulator-card">
    <div class="kyubey-sim-header">
        <div style="display: flex; align-items: center; gap: 15px;">
            <img src="assets/img/kyubey.svg" alt="Kyubey" style="width: 68px; height: 68px; border-radius: 50%; object-fit: cover; border: 2px solid #f43f5e; box-shadow: 0 0 18px rgba(244,63,94,0.5);">
            <div>
                <h2 style="font-size: 1.45rem; color: #fff; margin: 0;">
                    «¿Harás un contrato conmigo y te convertirás en una Puella Magi?»
                </h2>
                <p style="font-family: var(--font-mono); font-size: 0.85rem; color: var(--accent-pink); margin-top: 4px;">
                    ORÁCULO DE CONTRATOS // FORJA TU PROPIA SOUL GEM
                </p>
            </div>
        </div>
    </div>

    <div class="kyubey-sim-body">
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Nombre de la Candidata</label>
                <input type="text" id="sim_name" class="input-magical" placeholder="Ej. Hikari, Elena, Akari...">
            </div>

            <div class="form-group">
                <label class="form-label">Naturaleza Emocional de tu Deseo</label>
                <select id="sim_emotion" class="input-magical">
                    <option value="hope">Esperanza Universal & Salvación (Afinidad Rosa Estelar)</option>
                    <option value="love">Amor Obsesivo & Protección Temporal (Afinidad Violeta Abisal)</option>
                    <option value="justice">Heroísmo, Música & Sacrificio (Afinidad Azul Zafiro)</option>
                    <option value="survival">Supervivencia & Elegancia Táctica (Afinidad Ámbar Dorado)</option>
                    <option value="faith">Fe, Fuego & Redención Familiar (Afinidad Rojo Carmesí)</option>
                    <option value="theater">Revolución del Escenario & Destino (Afinidad Walpurgis / Kaiten)</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Formula tu Deseo ante el Incubador</label>
            <input type="text" id="sim_wish" class="input-magical" placeholder="Ej. Deseo proteger este mundo sin importar cuántas líneas temporales deba cruzar...">
        </div>

        <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <button type="button" id="btnCalculateContract" class="btn-magical btn-magical-primary">
                <i class="fas fa-wand-magic-sparkles"></i> Calcular Potencial Kármico & Forjar Soul Gem
            </button>
        </div>

        <div id="simResultBox" class="sim-result-panel" style="display: none;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                <div>
                    <div style="font-family: var(--font-mono); font-size: 0.78rem; color: var(--accent-gold);">
                        ✦ VEREDICTO DE KYUBEY:
                    </div>
                    <h3 id="simOutTitle" style="font-size: 1.35rem; color: #fff; margin: 4px 0;"></h3>
                    <div style="font-size: 0.92rem; color: #cbd5e1;">
                        <strong>Potencial Kármico:</strong> <span id="simOutKarmic" style="color: var(--accent-pink); font-weight: 700;"></span> KP •
                        <strong>Soul Gem:</strong> <span id="simOutColor"></span> •
                        <strong>Bruja / Doppel Latente:</strong> <span id="simOutWitch" style="color: var(--accent-gold);"></span>
                    </div>
                    <div style="font-size: 0.88rem; color: #94a3b8; margin-top: 4px;">
                        <strong>Arma Arcana Otorgada:</strong> <span id="simOutWeapon"></span>
                    </div>
                </div>

                <div>
                    <a href="index.php?action=create" id="simExportBtn" class="btn-magical btn-magical-gold">
                        <i class="fas fa-wand-sparkles"></i> Sellar e Inscribir este Contrato
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Protagonistas de Walpurgisnacht: Rising -->
<section style="margin-top: 45px;">
    <div class="section-header-block">
        <div>
            <h2 class="section-main-title">
                <i class="fas fa-dharmachakra fa-spin" style="color: var(--accent-pink);"></i>
                <span>Almas y Brujas presentes en «Walpurgisnacht: Rising» (<?= count($characters) ?>)</span>
            </h2>
            <p class="section-subtitle">PROTAGONISTAS DEL DESPERTAR EN EL FALSO MITAKIHARA</p>
        </div>
    </div>

    <div class="puella-grid">
        <?php foreach ($characters as $char): 
            $cStyle = Config::getSoulGemStyle($char->getSoulGemColor());
            $corruption = $char->getSoulCorruption();
        ?>
            <article class="puella-card" style="border-color: <?= $cStyle['border'] ?>; box-shadow: 0 6px 24px <?= $cStyle['glow'] ?>;">
                <div class="puella-card-header" style="height: 155px; background-image: url('<?= htmlspecialchars($char->getAvatarImage() ?? 'assets/img/madoka.svg') ?>');">
                    <div class="header-badges-top">
                        <span class="karmic-badge"><i class="fas fa-sparkles"></i> <?= number_format($char->getKarmicPotential()) ?> KP</span>
                        <span class="soulgem-color-badge" style="background: <?= $cStyle['badge_bg'] ?>; color: <?= $cStyle['text'] ?>;">
                            <?= htmlspecialchars($char->getSoulGemColor()) ?>
                        </span>
                    </div>
                    <div class="floating-soulgem-badge">
                        <?= Config::renderSoulGemSvg($char->getSoulGemColor(), $corruption, 42) ?>
                    </div>
                </div>
                <div class="puella-card-body">
                    <div>
                        <h3 class="puella-title" style="font-size: 1.15rem;">
                            <a href="index.php?action=show&id=<?= $char->getId() ?>"><?= htmlspecialchars($char->getMagicalTitle()) ?></a>
                        </h3>
                        <div class="puella-realname" style="margin-bottom: 10px;"><?= htmlspecialchars($char->getRealName()) ?></div>
                        <p style="font-size: 0.86rem; color: #cbd5e1; line-height: 1.5; margin-bottom: 14px;">
                            <?= htmlspecialchars(mb_strimwidth($char->getBio() ?? '', 0, 175, '...')) ?>
                        </p>
                    </div>
                    <div class="puella-card-actions">
                        <a href="index.php?action=show&id=<?= $char->getId() ?>" class="btn-magical">
                            <i class="fas fa-eye"></i> Ver Crónica
                        </a>
                        <a href="index.php?action=edit&id=<?= $char->getId() ?>" class="btn-magical">
                            <i class="fas fa-pen-fancy"></i> Editar
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
