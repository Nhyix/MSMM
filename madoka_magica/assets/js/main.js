/**
 * MAHOU SHOUJO MADOKA MAGICA // WALPURGISNACHT: RISING (KAITEN)
 * Motor Interactivo de Animaciones, Figuras de Cartón, Audio y Sincronización
 */

const KarmicAudio = {
    ctx: null,
    enabled: true,

    init() {
        if (!this.ctx) {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (AudioCtx) {
                this.ctx = new AudioCtx();
            }
        }
    },

    playCelesta(freq = 659.25, duration = 0.16, type = 'sine') {
        if (!this.enabled) return;
        try {
            this.init();
            if (!this.ctx) return;
            if (this.ctx.state === 'suspended') this.ctx.resume();

            const isWitch = document.documentElement.getAttribute('data-section') === 'witch';
            const now = this.ctx.currentTime;
            const osc = this.ctx.createOscillator();
            const gain = this.ctx.createGain();

            osc.type = isWitch ? 'triangle' : type;
            osc.frequency.setValueAtTime(freq, now);
            if (isWitch) {
                // Ligera desafinación melancólica como una caja musical rota y antigua
                osc.detune.setValueAtTime(-18, now);
            }

            const finalDuration = isWitch ? Math.max(duration, 0.34) : duration;
            gain.gain.setValueAtTime(isWitch ? 0.032 : 0.045, now);
            gain.gain.exponentialRampToValueAtTime(0.0001, now + finalDuration);

            osc.connect(gain);
            gain.connect(this.ctx.destination);

            osc.start(now);
            osc.stop(now + finalDuration);
        } catch (e) {}
    },

    playTimeStopEffect() {
        if (!this.enabled) return;
        try {
            this.init();
            if (!this.ctx) return;
            if (this.ctx.state === 'suspended') this.ctx.resume();

            const now = this.ctx.currentTime;
            [880, 440, 220].forEach((freq, idx) => {
                const osc = this.ctx.createOscillator();
                const gain = this.ctx.createGain();
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(freq, now + idx * 0.11);
                gain.gain.setValueAtTime(0.07, now + idx * 0.11);
                gain.gain.exponentialRampToValueAtTime(0.0001, now + idx * 0.11 + 0.22);
                osc.connect(gain);
                gain.connect(this.ctx.destination);
                osc.start(now + idx * 0.11);
                osc.stop(now + idx * 0.11 + 0.24);
            });
        } catch (e) {}
    },

    playContractArpeggio() {
        if (!this.enabled) return;
        const isWitch = document.documentElement.getAttribute('data-section') === 'witch';
        const notes = isWitch
            ? [329.63, 311.13, 293.66, 246.94, 220.00] // Descenso fúnebre de caja musical rota
            : [440, 523.25, 659.25, 830.61, 880];      // Arpegio cristalino de Puella Magi
        const stepMs = isWitch ? 165 : 80;
        notes.forEach((n, i) => {
            setTimeout(() => this.playCelesta(n, isWitch ? 0.48 : 0.26, 'triangle'), i * stepMs);
        });
    }
};

document.addEventListener('DOMContentLoaded', () => {
    let isTimeStopped = false;

    /* ======================================================================
       0. ANCLAJE DINÁMICO DE LAS FIGURAS COLGANTES BAJO EL MENÚ SUPERIOR
       ====================================================================== */
    const syncHangingPuppetsOffset = () => {
        const navEl = document.querySelector('.karmic-nav');
        const tickerEl = document.querySelector('.rune-ticker-bar');
        const roleBarEl = document.querySelector('.role-theme-bar');

        let bottomEdge = 64;
        if (navEl) {
            bottomEdge = Math.max(bottomEdge, navEl.getBoundingClientRect().bottom);
        }
        if (roleBarEl) {
            const rb = roleBarEl.getBoundingClientRect().bottom;
            if (rb > 0) bottomEdge = Math.max(bottomEdge, rb);
        }
        if (tickerEl) {
            const tb = tickerEl.getBoundingClientRect().bottom;
            if (tb > 0) bottomEdge = Math.max(bottomEdge, tb);
        }
        document.documentElement.style.setProperty('--puppet-top', `${Math.round(bottomEdge)}px`);
    };

    syncHangingPuppetsOffset();
    window.addEventListener('resize', syncHangingPuppetsOffset, { passive: true });
    window.addEventListener('scroll', syncHangingPuppetsOffset, { passive: true });

    /* ======================================================================
       1. PESTAÑAS DE INICIO DE SESIÓN Y ACCESO RÁPIDO CANÓNICO
       ====================================================================== */
    const tabBtnLogin = document.getElementById('tabBtnLogin');
    const tabBtnRegister = document.getElementById('tabBtnRegister');
    const authPanelLogin = document.getElementById('authPanelLogin');
    const authPanelRegister = document.getElementById('authPanelRegister');

    if (tabBtnLogin && tabBtnRegister) {
        tabBtnLogin.addEventListener('click', () => {
            tabBtnLogin.classList.add('active');
            tabBtnRegister.classList.remove('active');
            authPanelLogin.style.display = 'block';
            authPanelRegister.style.display = 'none';
            KarmicAudio.playCelesta(659.25, 0.12);
        });

        tabBtnRegister.addEventListener('click', () => {
            tabBtnRegister.classList.add('active');
            tabBtnLogin.classList.remove('active');
            authPanelRegister.style.display = 'block';
            authPanelLogin.style.display = 'none';
            KarmicAudio.playCelesta(783.99, 0.12);
        });
    }

    document.querySelectorAll('.btn-quick-soul').forEach(btn => {
        btn.addEventListener('mouseenter', function () {
            const previewRole = this.getAttribute('data-role-preview');
            if (previewRole) {
                document.documentElement.setAttribute('data-role', previewRole);
            }
        });

        btn.addEventListener('click', function () {
            const u = this.getAttribute('data-user');
            const p = this.getAttribute('data-pass');
            const uInput = document.getElementById('login_username');
            const pInput = document.getElementById('login_password');
            const form = document.getElementById('loginForm');

            if (uInput && pInput) {
                uInput.value = u;
                pInput.value = p;
                KarmicAudio.playContractArpeggio();
                if (form) form.submit();
            }
        });
    });

    /* ======================================================================
       2. CANVAS DE PARTÍCULAS ADAPTATIVO (POR ROL Y SECCIÓN)
       ====================================================================== */
    const canvas = document.getElementById('labyrinthCanvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        let width = (canvas.width = window.innerWidth);
        let height = (canvas.height = window.innerHeight);

        window.addEventListener('resize', () => {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
        });

        const particles = Array.from({ length: 58 }, () => ({
            x: Math.random() * width,
            y: Math.random() * height,
            r: Math.random() * 3.2 + 1.4,
            vx: (Math.random() - 0.5) * 0.45,
            vy: Math.random() * 0.65 + 0.25,
            rainSpeed: Math.random() * 2.4 + 1.3,
            angle: Math.random() * Math.PI * 2,
            spin: (Math.random() - 0.5) * 0.02,
            kind: Math.random() > 0.45 ? 'primary' : 'secondary'
        }));

        const roleParticleColors = {
            kyubey: ['#ff6bb5', '#38bdf8'],
            madoka: ['#ff85c2', '#fde047'],
            homura: ['#c084fc', '#e11d48'],
            mami:   ['#fbbf24', '#fef3c7'],
            sayaka: ['#38bdf8', '#67e8f9'],
            kyoko:  ['#f43f5e', '#fb923c']
        };

        function renderCanvas() {
            ctx.clearRect(0, 0, width, height);
            const isWitch = document.documentElement.getAttribute('data-section') === 'witch';
            const activeRole = document.documentElement.getAttribute('data-role') || 'madoka';
            const pColors = roleParticleColors[activeRole] || roleParticleColors.madoka;

            particles.forEach(p => {
                if (!isTimeStopped) {
                    if (isWitch) {
                        // En Sección Brujas: Lluvia negra y ceniza gris que cae pesadamente hacia el abismo
                        p.x += p.vx * 0.35;
                        p.y += p.kind === 'primary' ? p.rainSpeed : p.vy * 1.1;
                        p.angle += p.spin * 0.4;

                        if (p.y > height + 30) {
                            p.y = -25;
                            p.x = Math.random() * width;
                        }
                    } else {
                        // En Sección Chicas Mágicas: Plumas y destellos que ascienden hacia el cielo
                        p.x += p.vx;
                        p.y -= p.vy;
                        p.angle += p.spin;

                        if (p.y < -25) {
                            p.y = height + 25;
                            p.x = Math.random() * width;
                        }
                    }
                    if (p.x < -25) p.x = width + 25;
                    if (p.x > width + 25) p.x = -25;
                }

                ctx.save();
                ctx.translate(p.x, p.y);

                if (isWitch) {
                    ctx.globalAlpha = isTimeStopped ? 0.65 : 0.38;
                    if (p.kind === 'primary') {
                        // Lágrima / Lluvia cayendo verticalmente teñida por el color del rol activo
                        ctx.strokeStyle = pColors[0];
                        ctx.lineWidth = 1.3;
                        ctx.beginPath();
                        ctx.moveTo(0, -p.r * 3.2);
                        ctx.lineTo(0, p.r * 3.2);
                        ctx.stroke();
                    } else {
                        // Copo de ceniza fúnebre teñido por el segundo color del rol activo
                        ctx.rotate(p.angle);
                        ctx.fillStyle = pColors[1];
                        ctx.beginPath();
                        ctx.arc(0, 0, p.r * 1.05, 0, Math.PI * 2);
                        ctx.fill();
                    }
                } else if (activeRole === 'kyubey') {
                    // En Rol Kyubey: Anillos blancos/azules y cristales rosas
                    ctx.rotate(p.angle);
                    ctx.globalAlpha = isTimeStopped ? 0.85 : 0.65;
                    if (p.kind === 'primary') {
                        ctx.strokeStyle = '#ff6bb5';
                        ctx.lineWidth = 1.8;
                        ctx.beginPath();
                        ctx.arc(0, 0, p.r * 1.7, 0, Math.PI * 2);
                        ctx.stroke();
                    } else {
                        ctx.fillStyle = '#38bdf8';
                        ctx.beginPath();
                        ctx.arc(0, 0, p.r * 1.2, 0, Math.PI * 2);
                        ctx.fill();
                    }
                } else {
                    // En Sección Chicas Mágicas: Plumas luminosas con los colores del rol activo
                    ctx.rotate(p.angle);
                    ctx.globalAlpha = isTimeStopped ? 0.85 : 0.6;
                    ctx.fillStyle = p.kind === 'primary' ? pColors[0] : pColors[1];
                    ctx.beginPath();
                    ctx.ellipse(0, 0, p.r * 2.5, p.r * 0.85, 0, 0, Math.PI * 2);
                    ctx.fill();
                }
                ctx.restore();
            });

            requestAnimationFrame(renderCanvas);
        }
        renderCanvas();
    }

    /* ======================================================================
       3. BOTÓN ¡DETENER EL TIEMPO! (ESCUDO DE HOMURA)
       ====================================================================== */
    const timeStopBtn = document.getElementById('timeStopBtn');
    if (timeStopBtn) {
        timeStopBtn.addEventListener('click', () => {
            isTimeStopped = !isTimeStopped;
            document.body.classList.toggle('timestop-active', isTimeStopped);
            KarmicAudio.playTimeStopEffect();

            timeStopBtn.innerHTML = isTimeStopped
                ? '<i class="fas fa-play"></i> REANUDAR TIEMPO'
                : '<i class="fas fa-hourglass-half"></i> ¡DETENER TIEMPO!';

            const ripple = document.createElement('div');
            ripple.style.cssText = 'position:fixed;inset:0;background:radial-gradient(circle, rgba(192,132,252,0.45), transparent 70%);z-index:99998;pointer-events:none;transition:opacity 0.65s ease;';
            document.body.appendChild(ripple);
            setTimeout(() => {
                ripple.style.opacity = '0';
                setTimeout(() => ripple.remove(), 650);
            }, 90);
        });
    }

    /* ======================================================================
       4. CAJA MUSICAL & EFECTOS SONOROS
       ====================================================================== */
    const soundToggle = document.getElementById('soundToggle');
    const soundLabel = document.getElementById('soundToggleLabel');
    if (soundToggle) {
        soundToggle.addEventListener('click', () => {
            KarmicAudio.enabled = !KarmicAudio.enabled;
            if (soundLabel) {
                soundLabel.textContent = KarmicAudio.enabled ? 'AUDIO: ON' : 'AUDIO: OFF';
            }
            if (KarmicAudio.enabled) KarmicAudio.playCelesta(783.99, 0.15);
        });
    }

    const puellaNotes = [523.25, 587.33, 659.25, 783.99, 880, 1046.5];
    const witchMourningNotes = [220.00, 233.08, 261.63, 293.66, 311.13, 246.94];
    document.querySelectorAll('.btn-magical, .nav-item-link, .stat-box, .realm-banner-card, .epitaph-note-card').forEach((el, idx) => {
        el.addEventListener('mouseenter', () => {
            const isWitch = document.documentElement.getAttribute('data-section') === 'witch';
            const note = isWitch
                ? witchMourningNotes[idx % witchMourningNotes.length]
                : puellaNotes[idx % puellaNotes.length];
            KarmicAudio.playCelesta(note, isWitch ? 0.36 : 0.08, isWitch ? 'triangle' : 'sine');
        });
    });

    /* ======================================================================
       5. MODALES DE LECTURA RÁPIDA Y LIBERACIÓN
       ====================================================================== */
    const deleteModal = document.getElementById('deleteConfirmModal');
    const deleteEntityName = document.getElementById('deleteEntityName');
    const deleteInputId = document.getElementById('deleteInputId');
    const deleteForm = document.getElementById('deleteForm');

    document.querySelectorAll('.btn-open-delete-modal').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');

            if (deleteEntityName) deleteEntityName.textContent = name;
            if (deleteInputId) deleteInputId.value = id;
            if (deleteForm) deleteForm.action = 'index.php?action=delete&id=' + id;

            if (deleteModal) {
                deleteModal.classList.add('active');
                KarmicAudio.playCelesta(311.13, 0.25, 'sawtooth');
            }
        });
    });

    const quickViewModal = document.getElementById('quickViewModal');
    if (quickViewModal) {
        document.querySelectorAll('.btn-quick-view').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const card = this.closest('.puella-card');
                if (!card) return;

                const id = card.getAttribute('data-id') || '';
                document.getElementById('modalTitle').textContent = card.getAttribute('data-title') || '';
                document.getElementById('modalRealName').textContent = card.getAttribute('data-real-name') || '';
                document.getElementById('modalKarmic').textContent = (card.getAttribute('data-karmic') || '0') + ' KP';
                document.getElementById('modalColor').textContent = 'Gema: ' + (card.getAttribute('data-color') || '');
                document.getElementById('modalCorruption').textContent = 'Sombra: ' + (card.getAttribute('data-corruption') || '0') + '%';
                document.getElementById('modalArc').textContent = card.getAttribute('data-arc') || '';
                document.getElementById('modalClass').textContent = card.getAttribute('data-class') || '';
                document.getElementById('modalWitch').textContent = card.getAttribute('data-witch') || '';
                document.getElementById('modalStatus').textContent = card.getAttribute('data-status') || '';
                document.getElementById('modalWish').textContent = '“' + (card.getAttribute('data-wish') || '') + '”';
                document.getElementById('modalWeapon').textContent = card.getAttribute('data-weapon') || '';
                document.getElementById('modalBio').textContent = card.getAttribute('data-bio') || '';

                const fullLink = document.getElementById('modalFullLink');
                if (fullLink) fullLink.href = 'index.php?action=show&id=' + id;

                const imgBox = document.getElementById('modalAvatarImg');
                const imgUrl = card.getAttribute('data-image') || '';
                if (imgBox) {
                    imgBox.style.backgroundImage = imgUrl ? `url('${imgUrl}')` : 'none';
                }

                quickViewModal.classList.add('active');
                KarmicAudio.playContractArpeggio();
            });
        });
    }

    document.querySelectorAll('.modal-close-trigger').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.modal-overlay').forEach(m => m.classList.remove('active'));
        });
    });

    window.addEventListener('click', e => {
        if (e.target.classList.contains('modal-overlay')) {
            e.target.classList.remove('active');
        }
    });

    /* ======================================================================
       6. SINCRONIZADOR EN VIVO DEL FORMULARIO Y CAMBIO DE PALETA
       ====================================================================== */
    const inputTitle = document.getElementById('input_magical_title');
    if (inputTitle) {
        const inputType = document.getElementById('input_entity_type');
        const inputReal = document.getElementById('input_real_name');
        const inputColor = document.getElementById('input_soul_gem_color');
        const inputArc = document.getElementById('input_arc_era');
        const inputKarmic = document.getElementById('input_karmic_potential');
        const inputCorruption = document.getElementById('input_soul_corruption');
        const inputClass = document.getElementById('input_entity_class');
        const inputStatus = document.getElementById('input_status');
        const inputWish = document.getElementById('input_contract_wish');
        const inputWeapon = document.getElementById('input_weapon_magic');
        const inputWitch = document.getElementById('input_witch_doppel_name');
        const inputImage = document.getElementById('input_avatar_image');
        const inputBio = document.getElementById('input_bio');

        const corrDisplay = document.getElementById('corruption_val_display');

        if (inputType) {
            inputType.addEventListener('change', () => {
                const isW = inputType.value === 'witch';
                document.documentElement.setAttribute('data-section', isW ? 'witch' : 'puella_magi');
                document.body.className = isW ? 'realm-witch-body' : 'realm-puella-body';
                KarmicAudio.playContractArpeggio();
            });
        }

        const colorStyles = {
            'pink': { border: '#ff85c2', glow: 'rgba(255, 107, 181, 0.55)', badge: '#db2777', text: '#fff' },
            'dark purple': { border: '#a855f7', glow: 'rgba(168, 85, 247, 0.65)', badge: '#6b21a8', text: '#fff' },
            'gold': { border: '#fcd34d', glow: 'rgba(251, 191, 36, 0.55)', badge: '#d97706', text: '#fff' },
            'sapphire blue': { border: '#60a5fa', glow: 'rgba(56, 189, 248, 0.55)', badge: '#0284c7', text: '#fff' },
            'crimson red': { border: '#f43f5e', glow: 'rgba(244, 63, 94, 0.6)', badge: '#be123c', text: '#fff' },
            'cheese yellow': { border: '#fbbf24', glow: 'rgba(245, 158, 11, 0.55)', badge: '#d97706', text: '#fff' },
            'void black': { border: '#f43f5e', glow: 'rgba(225, 29, 72, 0.65)', badge: '#31102f', text: '#fda4af' },
            'pure white': { border: '#cbd5e1', glow: 'rgba(248, 250, 252, 0.5)', badge: '#64748b', text: '#fff' },
            'rose pink': { border: '#f9a8d4', glow: 'rgba(244, 114, 182, 0.55)', badge: '#be185d', text: '#fff' },
            'emerald green': { border: '#6ee7b7', glow: 'rgba(52, 211, 153, 0.55)', badge: '#059669', text: '#fff' }
        };

        function syncPreview() {
            const titleVal = inputTitle.value || 'Nombre Mágico';
            const realVal = inputReal.value || 'Identidad';
            const classVal = inputClass ? inputClass.value : 'Puella Magi';
            const karmicVal = parseInt(inputKarmic.value) || 0;
            const corrVal = parseInt(inputCorruption.value) || 0;
            const colorKey = (inputColor.value || 'Pink').toLowerCase();
            const cStyle = colorStyles[colorKey] || colorStyles['pink'];

            if (corrDisplay) corrDisplay.textContent = corrVal + '%';

            const prevTitle = document.getElementById('prev_title');
            const prevReal = document.getElementById('prev_real_name');
            const prevKarmic = document.getElementById('prev_karmic');
            const prevColor = document.getElementById('prev_color_badge');
            const prevArc = document.getElementById('prev_arc');
            const prevStatus = document.getElementById('prev_status');
            const prevWish = document.getElementById('prev_wish');
            const prevWeapon = document.getElementById('prev_weapon');
            const prevWitch = document.getElementById('prev_witch');
            const prevCorrText = document.getElementById('prev_corruption_text');
            const prevCorrBar = document.getElementById('prev_corruption_bar');
            const prevImg = document.getElementById('prev_avatar_img');
            const prevCard = document.getElementById('prev_card');

            if (prevTitle) prevTitle.textContent = titleVal;
            if (prevReal) prevReal.textContent = `${realVal} • ${classVal}`;
            if (prevKarmic) prevKarmic.innerHTML = `<i class="fas fa-sparkles"></i> ${karmicVal.toLocaleString()} KP`;
            if (prevArc) prevArc.textContent = inputArc.value || 'Walpurgisnacht: Rising';
            if (prevStatus) prevStatus.textContent = inputStatus.value || 'Active';
            if (prevWish) prevWish.textContent = `“${inputWish.value || 'Formula tu deseo...'}”`;
            if (prevWeapon) prevWeapon.textContent = inputWeapon.value || 'Arma Mágica';
            if (prevWitch) prevWitch.textContent = inputWitch.value || 'Forma Oculta';
            if (prevCorrText) prevCorrText.textContent = corrVal + '%';
            if (prevCorrBar) prevCorrBar.style.width = Math.max(corrVal, 4) + '%';

            if (prevColor) {
                prevColor.textContent = inputColor.value;
                prevColor.style.background = cStyle.badge;
                prevColor.style.color = cStyle.text;
            }
            if (prevCard) {
                prevCard.style.borderColor = cStyle.border;
                prevCard.style.boxShadow = `0 8px 28px ${cStyle.glow}`;
            }
            if (prevImg) {
                const url = inputImage.value.trim();
                prevImg.style.backgroundImage = url ? `url('${url}')` : "url('assets/img/madoka.svg')";
            }
        }

        [inputTitle, inputReal, inputColor, inputArc, inputKarmic, inputCorruption, inputClass, inputStatus, inputWish, inputWeapon, inputWitch, inputImage].forEach(el => {
            if (el) {
                el.addEventListener('input', syncPreview);
                el.addEventListener('change', syncPreview);
            }
        });

        document.querySelectorAll('.btn-preset-puella').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const typeVal = this.getAttribute('data-type') || 'puella_magi';
                if (inputType) {
                    inputType.value = typeVal;
                    document.documentElement.setAttribute('data-section', typeVal);
                    document.body.className = typeVal === 'witch' ? 'realm-witch-body' : 'realm-puella-body';
                }
                inputTitle.value = this.getAttribute('data-title') || '';
                inputReal.value = this.getAttribute('data-real') || '';
                inputColor.value = this.getAttribute('data-color') || 'Pink';
                inputArc.value = this.getAttribute('data-arc') || 'Walpurgisnacht: Rising';
                inputKarmic.value = this.getAttribute('data-karmic') || '7000';
                inputCorruption.value = this.getAttribute('data-corruption') || '20';
                if (inputClass) inputClass.value = this.getAttribute('data-class') || 'Puella Magi';
                if (inputStatus) inputStatus.value = this.getAttribute('data-status') || 'Active';
                inputWish.value = this.getAttribute('data-wish') || '';
                inputWeapon.value = this.getAttribute('data-weapon') || '';
                inputWitch.value = this.getAttribute('data-witch') || '';
                inputImage.value = this.getAttribute('data-image') || 'assets/img/madoka.svg';
                if (inputBio) inputBio.value = this.getAttribute('data-bio') || '';

                syncPreview();
                KarmicAudio.playContractArpeggio();
            });
        });

        syncPreview();
    }

    /* ======================================================================
       7. SIMULADOR INTERACTIVO DE CONTRATO DE KYUBEY
       ====================================================================== */
    const btnCalc = document.getElementById('btnCalculateContract');
    if (btnCalc) {
        btnCalc.addEventListener('click', () => {
            const rawName = (document.getElementById('sim_name').value || '').trim() || 'Portadora Anónima';
            const emotion = document.getElementById('sim_emotion').value;
            const rawWish = (document.getElementById('sim_wish').value || '').trim() || 'Reescribir el destino de esta línea temporal antes de que despierte Walpurgisnacht.';

            const profiles = {
                hope: {
                    realm: 'puella_magi',
                    color: 'Pink',
                    karmic: 85000 + Math.floor(Math.random() * 14999),
                    weapon: 'Arco Astral de Luz Rosada & Flechas de Purificación',
                    witch: 'Kriemhild Stella',
                    suffix: ' // Portadora de la Luz'
                },
                love: {
                    realm: 'puella_magi',
                    color: 'Dark Purple',
                    karmic: 78000 + Math.floor(Math.random() * 16000),
                    weapon: 'Escudo de Engranajes Temporales & Alas del Jardín de Plata',
                    witch: 'Homulilly Nocturne',
                    suffix: ' // Viajera del Abismo'
                },
                justice: {
                    realm: 'puella_magi',
                    color: 'Sapphire Blue',
                    karmic: 7200 + Math.floor(Math.random() * 2500),
                    weapon: 'Sables Armónicos de Concierto & Curación Acelerada',
                    witch: 'Cecilia von Seckendorff',
                    suffix: ' // Caballera del Concierto'
                },
                survival: {
                    realm: 'puella_magi',
                    color: 'Gold',
                    karmic: 8100 + Math.floor(Math.random() * 2500),
                    weapon: 'Mosquetes Dorados Infinitos & Listones de Restricción',
                    witch: 'Candeloro Regina',
                    suffix: ' // Artillera de Gala'
                },
                faith: {
                    realm: 'puella_magi',
                    color: 'Crimson Red',
                    karmic: 7600 + Math.floor(Math.random() * 2500),
                    weapon: 'Lanza Articulada de Fuego Carmesí & Barreras de Vitral',
                    witch: 'Ophelia Ignis',
                    suffix: ' // Lanza Carmesí'
                },
                theater: {
                    realm: 'witch',
                    color: 'Void Black',
                    karmic: 92000 + Math.floor(Math.random() * 7999),
                    weapon: 'Engranajes Colosales de Kaiten & Hilos del Telón Carmesí',
                    witch: 'Marionetas del Carnaval',
                    suffix: ' // Bruja del Carnaval'
                }
            };

            const prof = profiles[emotion] || profiles.hope;
            const fullTitle = rawName + prof.suffix;

            document.getElementById('simOutTitle').textContent = fullTitle;
            document.getElementById('simOutKarmic').textContent = prof.karmic.toLocaleString();
            document.getElementById('simOutColor').textContent = prof.color;
            document.getElementById('simOutWitch').textContent = prof.witch;
            document.getElementById('simOutWeapon').textContent = prof.weapon;

            const params = new URLSearchParams({
                action: 'create',
                realm: prof.realm,
                title: fullTitle,
                name: rawName,
                color: prof.color,
                arc: 'Walpurgisnacht: Rising',
                karmic: prof.karmic,
                wish: rawWish,
                weapon: prof.weapon,
                witch: prof.witch
            });

            const exportBtn = document.getElementById('simExportBtn');
            if (exportBtn) {
                exportBtn.href = 'index.php?' + params.toString();
            }

            const resBox = document.getElementById('simResultBox');
            if (resBox) resBox.style.display = 'block';

            KarmicAudio.playContractArpeggio();
        });
    }
});
