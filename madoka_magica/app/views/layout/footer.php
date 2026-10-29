<?php
use App\Config\Config;
$currentRealm = $activeRealm ?? ($_SESSION['active_realm'] ?? 'puella_magi');
$isWitchRealm = ($currentRealm === 'witch');
?>
    </main>

    <!-- ==================================================================
         DESFILE ESCÉNICO DE FIGURAS DE CARTÓN RECORTADO E INSIGNIAS VECTORIALES
         ================================================================== -->
    <div class="cardboard-parade-container" aria-hidden="true">
        <div class="cardboard-parade-track <?= $isWitchRealm ? 'funeral-march-slow' : '' ?>">
            <?php for ($loop = 0; $loop < 2; $loop++): ?>
                <?php if (!$isWitchRealm): ?>
                    <!-- Desfile de Cartón: Emblemas Vectoriales del Quinteto Sagrado -->
                    <div class="cardboard-cutout-item cutout-bounce-1">
                        <?= Config::renderCutieEmblemSvg('angel_halo', 32) ?>
                        <span class="cutout-label">Alas de la Ley (Madoka)</span>
                    </div>
                    <div class="cardboard-cutout-item cutout-bounce-2">
                        <?= Config::renderCutieEmblemSvg('celestial_hourglass', 32) ?>
                        <span class="cutout-label">Reloj del Tiempo (Homura)</span>
                    </div>
                    <div class="cardboard-cutout-item cutout-bounce-3">
                        <?= Config::renderCutieEmblemSvg('sweet_cake', 32) ?>
                        <span class="cutout-label">Salón de Té & Tiro Finale (Mami)</span>
                    </div>
                    <div class="cardboard-cutout-item cutout-bounce-1">
                        <?= Config::renderCutieEmblemSvg('bandaid_heart', 32) ?>
                        <span class="cutout-label">Corazón Vendado (Sayaka)</span>
                    </div>
                    <div class="cardboard-cutout-item cutout-bounce-2">
                        <?= Config::renderCutieEmblemSvg('cherry_jam', 32) ?>
                        <span class="cutout-label">Frasco Carmesí (Kyoko)</span>
                    </div>
                    <div class="cardboard-cutout-item cutout-bounce-3">
                        <?= Config::renderCutieEmblemSvg('crystal_wand', 32) ?>
                        <span class="cutout-label">Cetro de Cristal (Puella Magi)</span>
                    </div>
                <?php else: ?>
                    <!-- Cortejo Fúnebre de Recortes de Cartón: Epitafios y Emblemas Yami-Kawaii -->
                    <div class="cardboard-cutout-item cutout-funeral-step">
                        <?= Config::renderCutieEmblemSvg('spades_crown', 32) ?>
                        <span class="cutout-label">«Curé su mano para tocar el violín, pero él jamás miró atrás...» — Oktavia</span>
                    </div>
                    <div class="cardboard-cutout-item cutout-funeral-step-alt">
                        <?= Config::renderCutieEmblemSvg('dripping_cleaver', 32) ?>
                        <span class="cutout-label">«Cien inviernos viendo morir a la única persona que amaba...» — Homulilly</span>
                    </div>
                    <div class="cardboard-cutout-item cutout-funeral-step">
                        <?= Config::renderCutieEmblemSvg('witch_hat_skull', 32) ?>
                        <span class="cutout-label">«Una mesa servida para invitados que nunca volverán...» — Candeloro</span>
                    </div>
                    <div class="cardboard-cutout-item cutout-funeral-step-alt">
                        <?= Config::renderCutieEmblemSvg('pixel_hearts', 32) ?>
                        <span class="cutout-label">«Un deseo por la fe de su padre que destruyó a toda su familia...» — Ophelia</span>
                    </div>
                    <div class="cardboard-cutout-item cutout-funeral-step">
                        <?= Config::renderCutieEmblemSvg('hypno_poison', 32) ?>
                        <span class="cutout-label">«Un postre tardío que ya no pudo salvar la vida de su madre...» — Charlotte</span>
                    </div>
                    <div class="cardboard-cutout-item cutout-funeral-step-alt">
                        <?= Config::renderCutieEmblemSvg('spider_moon', 32) ?>
                        <span class="cutout-label">«Nuestras almas fueron arrancadas; solo somos cadáveres que caminan...»</span>
                    </div>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Modal de Confirmación de Disolución -->
    <div class="modal-overlay" id="deleteConfirmModal">
        <div class="modal-content-magical modal-danger-glow">
            <div class="modal-header">
                <div class="modal-title-danger">
                    <i class="fas fa-heart-crack"></i>
                    <span><?= $isWitchRealm ? 'EXTINGUIR EL LAMENTO DE LA BRUJA' : 'ASCENDER SOUL GEM A LA LEY DE LOS CICLOS' ?></span>
                </div>
                <button type="button" class="modal-close-btn modal-close-trigger">&times;</button>
            </div>
            <div class="modal-body-text">
                <p>¿Deseas poner fin al sufrimiento eterno de <strong id="deleteEntityName" style="color: #fff;"></strong> y disolver su recuerdo en esta línea temporal?</p>
                <p class="modal-warning-box">
                    <i class="fas fa-sparkles"></i> <strong>AVISO:</strong> Una vez que su alma se desvanezca en el vacío, solo podrás restaurarla girando el Escudo Temporal de Homura.
                </p>
            </div>
            <form id="deleteForm" method="POST" action="index.php?action=delete" style="display: flex; justify-content: flex-end; gap: 12px;">
                <input type="hidden" name="id" id="deleteInputId" value="">
                <button type="button" class="btn-magical btn-magical-outline modal-close-trigger">Detener</button>
                <button type="submit" class="btn-magical btn-magical-danger">
                    <i class="fas fa-heart-crack"></i> Conceder el Descanso Final
                </button>
            </form>
        </div>
    </div>

    <!-- Modal de Inspección Rápida -->
    <div class="modal-overlay" id="quickViewModal">
        <div class="modal-content-magical" style="max-width: 720px;">
            <div class="modal-header">
                <div class="modal-title-magical">
                    <i class="fas fa-book-open"></i>
                    <span><?= $isWitchRealm ? 'EPITAFIO DE UNA ESPERANZA ROTA' : 'CRÓNICA DE LA LEY DE LOS CICLOS' ?></span>
                </div>
                <button type="button" class="modal-close-btn modal-close-trigger">&times;</button>
            </div>

            <div class="modal-dossier-grid">
                <div id="modalAvatarImg" class="modal-portrait-box"></div>
                <div>
                    <h3 id="modalTitle" style="color: #fff; font-size: 1.45rem; margin-bottom: 4px;"></h3>
                    <div id="modalRealName" style="font-family: var(--font-mono); color: var(--accent-pink); font-size: 0.9rem; margin-bottom: 12px;"></div>
                    
                    <div style="display: flex; gap: 8px; margin-bottom: 14px; flex-wrap: wrap;">
                        <span id="modalKarmic" class="karmic-badge"></span>
                        <span id="modalColor" class="soulgem-tag-badge"></span>
                        <span id="modalCorruption" class="corruption-tag-badge"></span>
                    </div>

                    <div class="modal-meta-list">
                        <div><strong>ARCO / PELÍCULA:</strong> <span id="modalArc"></span></div>
                        <div><strong>RANGO / NATURALEZA:</strong> <span id="modalClass"></span></div>
                        <div><strong>BRUJA / FAMILIARES:</strong> <span id="modalWitch" style="color: var(--accent-gold);"></span></div>
                        <div><strong>ESTADO EXISTENCIAL:</strong> <span id="modalStatus"></span></div>
                    </div>
                </div>
            </div>

            <div class="modal-wish-box">
                <div class="modal-box-label">
                    <i class="fas fa-quote-left"></i> <?= $isWitchRealm ? 'EL DESEO QUE LA CONDENÓ AL LABERINTO' : 'DESEO DEL CONTRATO' ?>
                </div>
                <div id="modalWish" class="modal-wish-quote"></div>
            </div>

            <div class="modal-weapon-box">
                <div class="modal-box-label" style="color: var(--accent-gold);">
                    <i class="fas fa-wand-magic-sparkles"></i> <?= $isWitchRealm ? 'TORMENTO Y MANIFESTACIÓN DE LA BARRERA' : 'ARMA MÁGICA & PODER' ?>
                </div>
                <div id="modalWeapon" style="font-weight: 600; color: #fff;"></div>
            </div>

            <div class="modal-bio-box">
                <div class="modal-box-label" style="color: var(--text-muted);">
                    <i class="fas fa-scroll"></i> <?= $isWitchRealm ? 'MEMORIAL DE SU TRAGEDIA' : 'HISTORIA EN LAS LÍNEAS TEMPORALES' ?>
                </div>
                <div id="modalBio" style="font-size: 0.92rem; color: #cbd5e1; line-height: 1.55;"></div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px;">
                <a href="#" id="modalFullLink" class="btn-magical btn-magical-outline">
                    <i class="fas fa-expand"></i> Abrir Crónica Completa
                </a>
                <button type="button" class="btn-magical btn-magical-primary modal-close-trigger">Cerrar</button>
            </div>
        </div>
    </div>

    <!-- Pie de Página -->
    <footer class="karmic-footer">
        <div class="container footer-inner">
            <div>
                <span class="footer-brand">MAHOU SHOUJO MADOKA MAGICA // WALPURGISNACHT: RISING (廻天)</span>
                <span style="margin: 0 10px; opacity: 0.3;">✦</span>
                <span><?= $isWitchRealm ? '«LA ESPERANZA Y LA DESESPERACIÓN SUMAN CERO»' : 'SANTUARIO DE LA LEY DE LOS CICLOS' ?></span>
            </div>
            <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
                <a href="index.php?action=index&realm=puella_magi">
                    <i class="fas fa-wand-magic-sparkles"></i> Sección Chicas Mágicas
                </a>
                <span>•</span>
                <a href="index.php?action=witches" style="color: var(--accent-crimson);">
                    <i class="fas fa-heart-crack"></i> Sección Brujas
                </a>
                <span>•</span>
                <a href="index.php?action=walpurgis" style="color: var(--accent-gold);">
                    <i class="fas fa-dharmachakra"></i> Película Walpurgisnacht: Rising
                </a>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
