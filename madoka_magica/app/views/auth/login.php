<?php
use App\Config\Config;
/**
 * Vista de Inicio de Sesión y Registro de Guardianes
 */
?>

<section class="auth-stage-wrapper">
    <!-- Decorative Cardboard Cutouts Flanking the Login Portal -->
    <div class="auth-cardboard-left" aria-hidden="true">
        <svg viewBox="0 0 180 260" class="cardboard-svg cutout-sway-left">
            <g filter="url(#cardboardShadow)">
                <!-- Hilo de marioneta -->
                <line x1="90" y1="0" x2="90" y2="45" stroke="#fbbf24" stroke-width="2" stroke-dasharray="4 3"/>
                <!-- Figura de Cartón: Silueta de Madoka / Arco de Papel -->
                <polygon points="90,35 155,95 130,225 50,225 25,95" fill="#2a0e3d" stroke="#f8fafc" stroke-width="4" stroke-dasharray="8 4"/>
                <circle cx="90" cy="105" r="28" fill="#ff6bb5" stroke="#fff" stroke-width="3"/>
                <path d="M55 155 Q90 120 125 155 L115 210 L65 210 Z" fill="#ff85c2" stroke="#fff" stroke-width="2.5"/>
                <text x="90" y="248" text-anchor="middle" fill="#ffd166" font-family="serif" font-size="11" letter-spacing="2">✦ LEY DE LOS CICLOS ✦</text>
            </g>
        </svg>
    </div>

    <div class="auth-cardboard-right" aria-hidden="true">
        <svg viewBox="0 0 180 260" class="cardboard-svg cutout-sway-right">
            <g filter="url(#cardboardShadow)">
                <line x1="90" y1="0" x2="90" y2="45" stroke="#e11d48" stroke-width="2" stroke-dasharray="4 3"/>
                <!-- Figura de Cartón: Marioneta de Charlotte / Laberinto -->
                <polygon points="90,35 160,85 140,225 40,225 20,85" fill="#240515" stroke="#fbbf24" stroke-width="4" stroke-dasharray="8 4"/>
                <circle cx="90" cy="105" r="32" fill="#fff1f2" stroke="#e11d48" stroke-width="3"/>
                <circle cx="78" cy="100" r="6" fill="#e11d48"/>
                <circle cx="102" cy="100" r="6" fill="#e11d48"/>
                <path d="M72 118 Q90 132 108 118" fill="none" stroke="#be123c" stroke-width="3"/>
                <path d="M60 155 L120 155 L130 210 L50 210 Z" fill="#db2777" stroke="#fbbf24" stroke-width="2.5"/>
                <text x="90" y="248" text-anchor="middle" fill="#fb7185" font-family="serif" font-size="11" letter-spacing="2">🌑 LABERINTO 🌑</text>
            </g>
        </svg>
    </div>

    <div class="auth-portal-card">
        <div class="auth-portal-header">
            <div class="auth-gem-crest" style="display:flex; align-items:center; justify-content:center; gap:14px;">
                <?= Config::renderCutieEmblemSvg('angel_halo', 54) ?>
                <?= Config::renderSoulGemSvg('Pink', 5, 62) ?>
                <?= Config::renderCutieEmblemSvg('celestial_hourglass', 54) ?>
            </div>
            <span class="kaiten-movie-pill">
                <i class="fas fa-key"></i> UMBRAL PROTEGIDO // VERIFICACIÓN DE SOUL GEM
            </span>
            <h1 class="auth-portal-title">
                Identificación de Portadora
            </h1>
            <p class="auth-portal-subtitle">
                «Solo aquellas cuya alma resuene con una Soul Gem pueden cruzar hacia el Santuario de las Chicas Mágicas o adentrarse en el Laberinto de las Brujas.»
            </p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert-magical alert-magical-danger" style="margin-bottom: 20px;">
                <div>
                    <?php foreach ($errors as $err): ?>
                        <div><i class="fas fa-circle-exclamation"></i> <?= htmlspecialchars($err) ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Selector de Pestaña: Iniciar Sesión vs Nuevo Contrato -->
        <div class="auth-tabs">
            <button type="button" class="auth-tab-btn active" id="tabBtnLogin">
                <i class="fas fa-wand-magic-sparkles"></i> Iniciar Sesión
            </button>
            <button type="button" class="auth-tab-btn" id="tabBtnRegister">
                <i class="fas fa-feather-pointed"></i> Sellar Nuevo Registro
            </button>
        </div>

        <!-- PANEL 1: FORMULARIO DE INICIO DE SESIÓN -->
        <div id="authPanelLogin">
            <!-- Botones de Acceso Rápido con 1 Clic e Insignias Vectoriales -->
            <div class="quick-login-box">
                <div class="quick-login-title">
                    <i class="fas fa-palette"></i> <strong>ELIGE UN ROL PARA INICIAR SESIÓN (Cambia los colores predominantes de toda la interfaz):</strong>
                </div>
                <div class="quick-login-buttons">
                    <button type="button" class="btn-magical btn-quick-soul" data-user="kyubey" data-pass="contrato123" data-role-preview="kyubey" title="Interfaz Blanca, Rosa y Azul Celeste">
                        <?= Config::renderCutieEmblemSvg('lunar_phases', 24) ?> Kyubey (Blanco • Rosa • Azul)
                    </button>
                    <button type="button" class="btn-magical btn-quick-soul" data-user="madoka" data-pass="madoka123" data-role-preview="madoka" title="Interfaz Rosa Sakura, Blanca y Dorada">
                        <?= Config::renderCutieEmblemSvg('angel_halo', 24) ?> Madoka (Rosa • Blanco • Oro)
                    </button>
                    <button type="button" class="btn-magical btn-quick-soul" data-user="homura" data-pass="homura123" data-role-preview="homura" title="Interfaz Violeta Abisal, Plata y Carmesí">
                        <?= Config::renderCutieEmblemSvg('celestial_hourglass', 24) ?> Homura (Violeta • Plata • Carmesí)
                    </button>
                    <button type="button" class="btn-magical btn-quick-soul" data-user="mami" data-pass="mami123" data-role-preview="mami" title="Interfaz Ámbar Dorado y Crema">
                        <?= Config::renderCutieEmblemSvg('sweet_cake', 24) ?> Mami (Oro • Crema • Ámbar)
                    </button>
                    <button type="button" class="btn-magical btn-quick-soul" data-user="sayaka" data-pass="sayaka123" data-role-preview="sayaka" title="Interfaz Azul Zafiro y Celeste">
                        <?= Config::renderCutieEmblemSvg('bandaid_heart', 24) ?> Sayaka (Azul • Celeste • Blanco)
                    </button>
                    <button type="button" class="btn-magical btn-quick-soul" data-user="kyoko" data-pass="kyoko123" data-role-preview="kyoko" title="Interfaz Rojo Carmesí y Rubí">
                        <?= Config::renderCutieEmblemSvg('cherry_jam', 24) ?> Kyoko (Carmesí • Rubí • Ámbar)
                    </button>
                </div>
            </div>

            <form method="POST" action="index.php?action=authenticate" id="loginForm">
                <div class="form-group">
                    <label class="form-label">Identificador de Portadora (Usuario) <span class="req">*</span></label>
                    <input type="text" name="username" id="login_username" class="input-magical" placeholder="Ej. madoka, homura o kyubey" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Clave Arcana (Contraseña) <span class="req">*</span></label>
                    <input type="password" name="password" id="login_password" class="input-magical" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-magical btn-magical-primary" style="width: 100%; padding: 13px; font-size: 0.98rem; margin-top: 8px;">
                    <i class="fas fa-door-open"></i> Sincronizar Soul Gem y Entrar
                </button>
            </form>
        </div>

        <!-- PANEL 2: FORMULARIO DE REGISTRO DE NUEVA PORTADORA -->
        <div id="authPanelRegister" style="display: none;">
            <form method="POST" action="index.php?action=register">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Identificador (Usuario) <span class="req">*</span></label>
                        <input type="text" name="reg_username" class="input-magical" placeholder="Ej. mami_tomoe" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nombre de Portadora <span class="req">*</span></label>
                        <input type="text" name="reg_display_name" class="input-magical" placeholder="Ej. Mami Tomoe" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Título en la Orden</label>
                        <input type="text" name="reg_role_title" class="input-magical" value="Guardiana de Mitakihara">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Color de tu Soul Gem</label>
                        <select name="reg_soul_color" class="input-magical">
                            <?php foreach (Config::getSoulGemColors() as $col): ?>
                                <option value="<?= $col ?>"><?= $col ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Clave Arcana (Contraseña) <span class="req">*</span></label>
                    <input type="password" name="reg_password" class="input-magical" placeholder="Mínimo 4 caracteres" required>
                </div>

                <button type="submit" class="btn-magical btn-magical-gold" style="width: 100%; padding: 13px; font-size: 0.98rem; margin-top: 8px;">
                    <i class="fas fa-wand-sparkles"></i> Forjar Soul Gem e Iniciar Sesión
                </button>
            </form>
        </div>
    </div>
</section>
