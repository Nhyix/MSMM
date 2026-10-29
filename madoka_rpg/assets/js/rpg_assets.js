/* ==========================================================================
   MADOKA MAGICA · CRÓNICAS DEL LABERINTO
   Módulo de assets: carga, personalización (subida desde el juego) y audio.
   ========================================================================== */
(function () {
    'use strict';

    const API = window.RPG_API || 'index.php?action=api';

    /* ----------------------------------------------------------------------
       ASSET STORE
       ---------------------------------------------------------------------- */
    const AssetStore = {
        slots: {},
        order: [],
        loaded: {},        // id -> HTMLImageElement | HTMLAudioElement
        listeners: [],

        setSlots(list) {
            this.slots = {};
            this.order = [];
            list.forEach(s => { this.slots[s.id] = s; this.order.push(s.id); });
        },

        /** URL efectiva: personalizada > por defecto > null */
        url(id) {
            const s = this.slots[id];
            if (!s) return null;
            return s.custom || s.default || null;
        },

        isCustom(id) { return !!(this.slots[id] && this.slots[id].custom); },

        onChange(fn) { this.listeners.push(fn); },
        emit(id) { this.listeners.forEach(fn => { try { fn(id); } catch (e) { console.warn(e); } }); },

        _loadOne(id) {
            const s = this.slots[id];
            const url = this.url(id);
            if (!s || !url) return Promise.resolve(null);
            return new Promise(resolve => {
                const done = (el) => { this.loaded[id] = el; resolve(el); };
                if (s.category === 'audio') {
                    const a = new Audio();
                    a.preload = 'auto';
                    let finished = false;
                    const fin = (ok) => { if (!finished) { finished = true; done(ok ? a : null); } };
                    a.addEventListener('canplaythrough', () => fin(true), { once: true });
                    a.addEventListener('loadeddata', () => fin(true), { once: true });
                    a.addEventListener('error', () => fin(false), { once: true });
                    setTimeout(() => fin(false), 5000);
                    a.src = url;
                    a.load();
                } else {
                    const img = new Image();
                    img.onload = () => done(img);
                    img.onerror = () => { delete this.loaded[id]; resolve(null); };
                    img.src = url;
                }
            });
        },

        /** Precarga todos los assets con URL válida y reporta el progreso */
        async preloadAll(onProgress) {
            const ids = this.order.filter(id => this.url(id));
            let n = 0;
            const total = ids.length || 1;
            const tick = (id) => {
                n++;
                if (onProgress) onProgress(n / total, id, this.isCustom(id));
            };
            // Lotes de 6 en paralelo
            for (let i = 0; i < ids.length; i += 6) {
                await Promise.all(ids.slice(i, i + 6).map(id => this._loadOne(id).then(() => tick(id))));
            }
            if (!ids.length && onProgress) onProgress(1, null, false);
        },

        async refreshFromServer() {
            const r = await fetch(API + '&op=assets');
            const j = await r.json();
            if (j.ok) {
                const prev = { ...this.slots };
                this.setSlots(j.slots);
                for (const id of this.order) {
                    if ((prev[id] || {}).custom !== this.slots[id].custom) {
                        delete this.loaded[id];
                        await this._loadOne(id);
                        this.emit(id);
                    }
                }
            }
            return j;
        },

        async upload(id, file) {
            const fd = new FormData();
            fd.append('op', 'upload_asset');
            fd.append('slot', id);
            fd.append('file', file);
            const r = await fetch(API, { method: 'POST', body: fd });
            const j = await r.json();
            if (j.ok) {
                this.slots[id].custom = j.custom;
                delete this.loaded[id];
                await this._loadOne(id);
                this.emit(id);
            }
            return j;
        },

        async reset(id) {
            const fd = new FormData();
            fd.append('op', 'delete_asset');
            fd.append('slot', id);
            const r = await fetch(API, { method: 'POST', body: fd });
            const j = await r.json();
            if (j.ok) {
                this.slots[id].custom = null;
                delete this.loaded[id];
                await this._loadOne(id);
                this.emit(id);
            }
            return j;
        }
    };

    /* ----------------------------------------------------------------------
       SISTEMA DE AUDIO (archivos personalizados o síntesis procedural)
       ---------------------------------------------------------------------- */
    const Sound = {
        ctx: null,
        master: null,
        musicVol: 0.55,
        sfxVol: 0.8,
        muted: false,
        unlocked: false,
        pendingBgm: null,
        current: null,       // { name, el?, stop? }

        init() {
            if (this.ctx) return;
            const AC = window.AudioContext || window.webkitAudioContext;
            if (!AC) return;
            this.ctx = new AC();
            this.master = this.ctx.createGain();
            this.master.gain.value = 1;
            this.master.connect(this.ctx.destination);
        },

        unlock() {
            if (this.unlocked) return;
            this.unlocked = true;
            this.init();
            if (this.ctx && this.ctx.state === 'suspended') this.ctx.resume();
            if (this.pendingBgm) { const n = this.pendingBgm; this.pendingBgm = null; this.playBgm(n); }
        },

        setMuted(m) {
            this.muted = m;
            if (this.current && this.current.el) this.current.el.volume = m ? 0 : this.musicVol;
            if (this.current && this.current.gain) this.current.gain.gain.value = m ? 0 : this.musicVol;
        },

        setMusicVol(v) {
            this.musicVol = v;
            if (this.current && this.current.el) this.current.el.volume = this.muted ? 0 : v;
            if (this.current && this.current.gain) this.current.gain.gain.value = this.muted ? 0 : v;
        },

        /* ---------- Efectos de sonido ---------- */
        _tone(freq, dur, type = 'sine', vol = 0.15, when = 0, slideTo = null) {
            if (!this.ctx) return;
            const t = this.ctx.currentTime + when;
            const o = this.ctx.createOscillator();
            const g = this.ctx.createGain();
            o.type = type;
            o.frequency.setValueAtTime(freq, t);
            if (slideTo) o.frequency.exponentialRampToValueAtTime(slideTo, t + dur);
            g.gain.setValueAtTime(vol * this.sfxVol, t);
            g.gain.exponentialRampToValueAtTime(0.0001, t + dur);
            o.connect(g); g.connect(this.master);
            o.start(t); o.stop(t + dur + 0.02);
        },

        _noise(dur, vol = 0.2, when = 0, hp = 800) {
            if (!this.ctx) return;
            const t = this.ctx.currentTime + when;
            const len = Math.floor(this.ctx.sampleRate * dur);
            const buf = this.ctx.createBuffer(1, len, this.ctx.sampleRate);
            const d = buf.getChannelData(0);
            for (let i = 0; i < len; i++) d[i] = (Math.random() * 2 - 1) * (1 - i / len);
            const s = this.ctx.createBufferSource();
            s.buffer = buf;
            const f = this.ctx.createBiquadFilter();
            f.type = 'highpass'; f.frequency.value = hp;
            const g = this.ctx.createGain();
            g.gain.value = vol * this.sfxVol;
            s.connect(f); f.connect(g); g.connect(this.master);
            s.start(t);
        },

        sfx(name) {
            if (this.muted) return;
            const custom = AssetStore.loaded['sfx_' + name];
            if (custom && AssetStore.isCustom('sfx_' + name)) {
                try {
                    const c = custom.cloneNode();
                    c.volume = this.sfxVol;
                    c.play().catch(() => {});
                    return;
                } catch (e) { /* cae al sintetizador */ }
            }
            this.init();
            if (!this.ctx) return;
            if (this.ctx.state === 'suspended') this.ctx.resume();
            switch (name) {
                case 'cursor':  this._tone(920, 0.05, 'square', 0.05); break;
                case 'confirm': this._tone(660, 0.07, 'triangle', 0.12); this._tone(990, 0.1, 'triangle', 0.12, 0.07); break;
                case 'cancel':  this._tone(420, 0.09, 'triangle', 0.1); this._tone(300, 0.1, 'triangle', 0.1, 0.07); break;
                case 'hit':     this._noise(0.16, 0.28, 0, 500); this._tone(160, 0.14, 'sawtooth', 0.18, 0, 60); break;
                case 'magic':
                    [523, 659, 784, 1046, 1318].forEach((f, i) => this._tone(f, 0.22, 'sine', 0.11, i * 0.055));
                    this._tone(300, 0.5, 'triangle', 0.08, 0, 900); break;
                case 'heal':
                    [523, 659, 784, 1046].forEach((f, i) => this._tone(f, 0.3, 'sine', 0.1, i * 0.09)); break;
                case 'doppel':
                    this._tone(80, 1.1, 'sawtooth', 0.16, 0, 400);
                    [262, 330, 392, 523, 659, 784].forEach((f, i) => this._tone(f, 0.7, 'triangle', 0.1, 0.1 + i * 0.07));
                    this._noise(0.7, 0.18, 0.2, 300); break;
                case 'levelup':
                    [523, 659, 784, 1046, 784, 1046, 1318].forEach((f, i) => this._tone(f, 0.18, 'square', 0.08, i * 0.1)); break;
                case 'encounter':
                    this._tone(900, 0.5, 'sawtooth', 0.12, 0, 120); this._noise(0.5, 0.2, 0, 200); break;
                case 'chest':
                    [784, 988, 1175, 1568].forEach((f, i) => this._tone(f, 0.15, 'triangle', 0.1, i * 0.07)); break;
                case 'ko':      this._tone(330, 0.6, 'sawtooth', 0.12, 0, 60); break;
                default: break;
            }
        },

        /* ---------- Música ---------- */
        _fadeOut(el) {
            if (!el) return;
            const iv = setInterval(() => {
                el.volume = Math.max(0, el.volume - 0.08);
                if (el.volume <= 0.01) { clearInterval(iv); el.pause(); }
            }, 60);
        },

        stopBgm() {
            const c = this.current;
            this.current = null;
            if (!c) return;
            if (c.el) this._fadeOut(c.el);
            if (c.stop) c.stop();
        },

        playBgm(name, loop = true) {
            if (!this.unlocked) { this.pendingBgm = name; return; }
            if (this.current && this.current.name === name) return;
            this.stopBgm();
            const id = 'bgm_' + name;
            const custom = AssetStore.loaded[id];
            if (custom && AssetStore.isCustom(id)) {
                try {
                    const el = custom.cloneNode();
                    el.loop = loop;
                    el.volume = this.muted ? 0 : this.musicVol;
                    el.play().catch(() => {});
                    this.current = { name, el };
                    return;
                } catch (e) { /* procedural */ }
            }
            this.init();
            if (!this.ctx) return;
            this.current = Object.assign({ name }, this._procedural(name, loop));
        },

        _procedural(name, loop) {
            const P = {
                title:   { bpm: 84,  wave: 'triangle', bass: 'sine',     chords: [[261.6, 329.6, 392, 493.9], [220, 261.6, 329.6, 392], [174.6, 220, 261.6, 329.6], [196, 246.9, 293.7, 392]], div: 2 },
                hub:     { bpm: 96,  wave: 'sine',     bass: 'triangle', chords: [[293.7, 370, 440, 554], [246.9, 293.7, 370, 440], [196, 246.9, 293.7, 370], [220, 277, 329.6, 440]], div: 2 },
                field:   { bpm: 70,  wave: 'triangle', bass: 'sawtooth', chords: [[220, 261.6, 329.6, 440], [207.7, 246.9, 311, 415], [174.6, 220, 261.6, 349], [164.8, 207.7, 246.9, 329.6]], div: 2, dark: true },
                battle:  { bpm: 148, wave: 'square',   bass: 'sawtooth', chords: [[220, 261.6, 329.6, 440], [174.6, 220, 261.6, 349], [196, 246.9, 293.7, 392], [164.8, 207.7, 246.9, 329.6]], div: 1, drums: true },
                boss:    { bpm: 162, wave: 'sawtooth', bass: 'square',   chords: [[146.8, 174.6, 207.7, 293.7], [138.6, 164.8, 207.7, 277.2], [130.8, 155.6, 196, 261.6], [138.6, 164.8, 207.7, 277.2]], div: 1, drums: true, dark: true },
                victory: { bpm: 132, wave: 'square',   bass: 'triangle', chords: [[392, 493.9, 587.3, 784], [440, 523.3, 659.3, 880], [493.9, 587.3, 740, 987.8], [523.3, 659.3, 784, 1046.5]], div: 1, once: true },
            };
            const p = P[name] || P.field;
            const gain = this.ctx.createGain();
            gain.gain.value = this.muted ? 0 : this.musicVol;
            gain.connect(this.master);
            const stepMs = 60000 / p.bpm / 2;
            let step = 0;
            const play = (freq, dur, type, vol, when = 0) => {
                const t = this.ctx.currentTime + when;
                const o = this.ctx.createOscillator();
                const g = this.ctx.createGain();
                o.type = type; o.frequency.value = freq;
                g.gain.setValueAtTime(vol, t);
                g.gain.exponentialRampToValueAtTime(0.0001, t + dur);
                o.connect(g); g.connect(gain);
                o.start(t); o.stop(t + dur + 0.02);
            };
            const tick = () => {
                if (!this.ctx) return;
                const bar = Math.floor(step / 8) % p.chords.length;
                const chord = p.chords[bar];
                const i = step % 8;
                const arp = chord[(i % 2 === 0 ? i / 2 : (i + 3) / 2) % chord.length | 0] * (p.div === 1 ? 2 : 1);
                play(arp, stepMs / 1000 * (p.dark ? 2.6 : 1.5), p.wave, p.once ? 0.14 : 0.07);
                if (i % 4 === 0) play(chord[0] / 2, stepMs / 1000 * 3.4, p.bass, 0.11);
                if (p.dark && i === 0) play(chord[0] / 4, stepMs / 1000 * 8, 'sine', 0.12);
                if (p.drums) {
                    if (i % 4 === 0) this._kick(gain, 0.22);
                    if (i % 2 === 1) this._hat(gain, 0.05);
                    if (i % 8 === 4) this._hat(gain, 0.12, 2200);
                }
                step++;
                if (p.once && step >= 8 * p.chords.length) { this.stopBgm(); }
            };
            const iv = setInterval(tick, stepMs);
            tick();
            return { gain, stop: () => { clearInterval(iv); try { gain.gain.value = 0; gain.disconnect(); } catch (e) {} } };
        },

        _kick(dest, vol) {
            const t = this.ctx.currentTime;
            const o = this.ctx.createOscillator();
            const g = this.ctx.createGain();
            o.frequency.setValueAtTime(140, t);
            o.frequency.exponentialRampToValueAtTime(40, t + 0.14);
            g.gain.setValueAtTime(vol, t);
            g.gain.exponentialRampToValueAtTime(0.0001, t + 0.16);
            o.connect(g); g.connect(dest);
            o.start(t); o.stop(t + 0.18);
        },

        _hat(dest, vol, hp = 6000) {
            const t = this.ctx.currentTime;
            const len = Math.floor(this.ctx.sampleRate * 0.05);
            const buf = this.ctx.createBuffer(1, len, this.ctx.sampleRate);
            const d = buf.getChannelData(0);
            for (let i = 0; i < len; i++) d[i] = (Math.random() * 2 - 1) * (1 - i / len);
            const s = this.ctx.createBufferSource();
            s.buffer = buf;
            const f = this.ctx.createBiquadFilter();
            f.type = 'highpass'; f.frequency.value = hp;
            const g = this.ctx.createGain();
            g.gain.value = vol;
            s.connect(f); f.connect(g); g.connect(dest);
            s.start(t);
        }
    };

    /* ----------------------------------------------------------------------
       GESTOR DE ASSETS (UI)
       ---------------------------------------------------------------------- */
    const AssetManager = {
        tab: 'sprites',
        root: null,

        mount(root) {
            this.root = root;
            this.render();
        },

        esc(s) {
            return String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        },

        render() {
            const tabs = [
                ['sprites', 'Sprites y retratos', 'fa-user-astronaut'],
                ['backgrounds', 'Fondos', 'fa-image'],
                ['audio', 'Música y SFX', 'fa-music']
            ];
            const slots = AssetStore.order.map(id => AssetStore.slots[id]).filter(s => s.category === this.tab);
            const customCount = AssetStore.order.filter(id => AssetStore.isCustom(id)).length;

            this.root.innerHTML = `
                <div class="am-top">
                    <div class="am-drop" id="amDrop">
                        <i class="fas fa-cloud-arrow-up"></i>
                        <div>
                            <strong>Arrastra aquí tus archivos</strong>
                            <span>Se asignan automáticamente por nombre (ej. <code>battler_madoka.png</code>, <code>bg_battle_2.jpg</code>, <code>bgm_battle.mp3</code>)</span>
                        </div>
                        <button class="btn-ff small" id="amBulk"><i class="fas fa-folder-open"></i> Elegir archivos</button>
                        <button class="btn-ff small" id="amRescan"><i class="fas fa-rotate"></i> Re-escanear carpeta</button>
                        <input type="file" id="amBulkInput" multiple hidden>
                    </div>
                    <div class="am-info">
                        Carpeta del servidor: <code>madoka_rpg/assets/custom/{sprites|backgrounds|audio}/</code> ·
                        Personalizados activos: <strong>${customCount}</strong> / ${AssetStore.order.length}
                    </div>
                </div>
                <div class="am-tabs">
                    ${tabs.map(t => `<button class="am-tab ${t[0] === this.tab ? 'active' : ''}" data-tab="${t[0]}"><i class="fas ${t[2]}"></i> ${t[1]}</button>`).join('')}
                </div>
                <div class="am-grid">
                    ${slots.map(s => this.card(s)).join('')}
                </div>
                <div class="am-log" id="amLog"></div>`;
            this.wire();
        },

        card(s) {
            const url = AssetStore.url(s.id);
            const custom = AssetStore.isCustom(s.id);
            let preview;
            if (s.category === 'audio') {
                preview = url
                    ? `<audio controls preload="none" src="${this.esc(url)}"></audio>`
                    : `<div class="am-empty"><i class="fas fa-wave-square"></i> Sintetizador integrado</div>`;
            } else if (url) {
                preview = `<img src="${this.esc(url)}" alt="">`;
            } else {
                preview = `<div class="am-empty"><i class="fas fa-image"></i> Procedural</div>`;
            }
            return `
            <div class="am-card ${custom ? 'is-custom' : ''}" data-slot="${s.id}">
                <div class="am-preview ${s.category}">${preview}</div>
                <div class="am-meta">
                    <div class="am-label">${this.esc(s.label)}</div>
                    <div class="am-id"><code>${s.id}</code> · ${this.esc(s.hint || '')}</div>
                    <span class="am-badge ${custom ? 'on' : ''}">${custom ? 'Personalizado' : 'Por defecto'}</span>
                </div>
                <div class="am-actions">
                    <button class="btn-ff small am-up" data-slot="${s.id}"><i class="fas fa-upload"></i> Cargar</button>
                    <button class="btn-ff small am-reset" data-slot="${s.id}" ${custom ? '' : 'disabled'}><i class="fas fa-rotate-left"></i></button>
                </div>
            </div>`;
        },

        log(msg, ok = true) {
            const el = this.root && this.root.querySelector('#amLog');
            if (!el) return;
            const d = document.createElement('div');
            d.className = ok ? 'ok' : 'err';
            d.textContent = (ok ? '✔ ' : '✖ ') + msg;
            el.prepend(d);
        },

        async uploadFile(slotId, file) {
            try {
                const j = await AssetStore.upload(slotId, file);
                this.log(j.ok ? `${file.name} → ${slotId}` : `${slotId}: ${j.message}`, !!j.ok);
                Sound.sfx(j.ok ? 'confirm' : 'cancel');
            } catch (e) {
                this.log(`${slotId}: error de red`, false);
            }
        },

        async handleFiles(files) {
            const byName = {};
            AssetStore.order.forEach(id => { byName[id.toLowerCase()] = id; });
            for (const f of files) {
                const base = f.name.replace(/\.[^.]+$/, '').toLowerCase();
                const slotId = byName[base];
                if (!slotId) { this.log(`"${f.name}" no coincide con ninguna ranura (renómbralo al id de la ranura)`, false); continue; }
                await this.uploadFile(slotId, f);
            }
            this.render();
        },

        wire() {
            const r = this.root;
            r.querySelectorAll('.am-tab').forEach(b => b.addEventListener('click', () => {
                this.tab = b.dataset.tab; Sound.sfx('cursor'); this.render();
            }));
            r.querySelectorAll('.am-up').forEach(b => b.addEventListener('click', () => {
                const inp = document.createElement('input');
                inp.type = 'file';
                const cat = AssetStore.slots[b.dataset.slot].category;
                inp.accept = cat === 'audio' ? 'audio/*' : 'image/*';
                inp.onchange = async () => {
                    if (inp.files[0]) { await this.uploadFile(b.dataset.slot, inp.files[0]); this.render(); }
                };
                inp.click();
            }));
            r.querySelectorAll('.am-reset').forEach(b => b.addEventListener('click', async () => {
                const j = await AssetStore.reset(b.dataset.slot);
                this.log(j.ok ? `${b.dataset.slot} restablecido` : j.message, !!j.ok);
                this.render();
            }));
            const drop = r.querySelector('#amDrop');
            ['dragenter', 'dragover'].forEach(ev => drop.addEventListener(ev, e => { e.preventDefault(); drop.classList.add('over'); }));
            ['dragleave', 'drop'].forEach(ev => drop.addEventListener(ev, e => { e.preventDefault(); drop.classList.remove('over'); }));
            drop.addEventListener('drop', e => this.handleFiles([...e.dataTransfer.files]));
            const inp = r.querySelector('#amBulkInput');
            r.querySelector('#amBulk').addEventListener('click', () => inp.click());
            inp.addEventListener('change', () => this.handleFiles([...inp.files]));
            r.querySelector('#amRescan').addEventListener('click', async () => {
                await AssetStore.refreshFromServer();
                this.log('Carpeta assets/custom re-escaneada');
                this.render();
            });
        }
    };

    window.AssetStore = AssetStore;
    window.Sound = Sound;
    window.AssetManager = AssetManager;
})();
