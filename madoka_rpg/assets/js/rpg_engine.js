/* ==========================================================================
   MADOKA MAGICA · CRÓNICAS DEL LABERINTO  —  Motor JRPG (estilo Final Fantasy)
   Escenas: Carga → Título → Mapa (menú) → Exploración → Batalla ATB
   ========================================================================== */
(function () {
    'use strict';

    const B = window.RPG_BOOT;
    const API = window.RPG_API;
    const AS = window.AssetStore;
    const Snd = window.Sound;

    /* ----------------------------------------------------------------------
       UTILIDADES
       ---------------------------------------------------------------------- */
    const $ = (s, r = document) => r.querySelector(s);
    const $$ = (s, r = document) => [...r.querySelectorAll(s)];
    const sleep = ms => new Promise(r => setTimeout(r, ms));
    const clamp = (v, a, b) => Math.max(a, Math.min(b, v));
    const rand = (a, b) => a + Math.random() * (b - a);
    const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const E = html => { const t = document.createElement('template'); t.innerHTML = html.trim(); return t.content.firstElementChild; };
    const pct = (a, b) => b > 0 ? clamp(a / b * 100, 0, 100) : 0;
    const fmt = n => Number(n).toLocaleString('es-MX');
    const mulberry = seed => () => { seed |= 0; seed = seed + 0x6D2B79F5 | 0; let t = Math.imul(seed ^ seed >>> 15, 1 | seed); t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t; return ((t ^ t >>> 14) >>> 0) / 4294967296; };

    const R = {};
    B.roster.forEach(r => { R[r.id] = r; });
    const ACTS = B.acts;
    const game = $('#game');

    async function api(op, payload = {}) {
        try {
            const r = await fetch(API + '&op=' + op, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(Object.assign({ op }, payload)) });
            return await r.json();
        } catch (e) { return { ok: false, message: 'Sin conexión con el servidor.' }; }
    }

    /* ----------------------------------------------------------------------
       DATOS DE JUEGO
       ---------------------------------------------------------------------- */
    const SPD = { madoka: 24, homura: 34, mami: 26, sayaka: 28, kyoko: 31, nagisa: 33 };

    const SKILLS = {
        madoka: [
            { name: 'Flecha Estelar', mp: 20, target: 'enemy', type: 'dmg', mult: 2.1, fx: '#ff9ecf', desc: 'Una flecha de luz rosada atraviesa a un enemigo.' },
            { name: 'Pluvia Magica', mp: 34, target: 'allies', type: 'heal', pct: 0.3, fx: '#ffd166', desc: 'Lluvia de luz que cura al equipo (30% HP).' }
        ],
        homura: [
            { name: 'Salva Temporal', mp: 24, target: 'enemies', type: 'dmg', mult: 1.25, fx: '#c084fc', desc: 'Salva de misiles contra toda la barrera.' },
            { name: 'Detener el Tiempo', mp: 42, target: 'enemies', type: 'stop', secs: 7, fx: '#cbd5e1', desc: 'Congela el ATB de todos los enemigos 7 s.' }
        ],
        mami: [
            { name: 'Tiro Finale', mp: 32, target: 'enemy', type: 'dmg', mult: 2.9, fx: '#fbbf24', desc: 'Cañón dorado colosal. Gran daño a un objetivo.' },
            { name: 'Listones Dorados', mp: 26, target: 'allies', type: 'shield', fx: '#fde68a', desc: 'Escudo que absorbe el 60% del siguiente golpe.' }
        ],
        sayaka: [
            { name: 'Fortissimo', mp: 22, target: 'enemy', type: 'dmg', mult: 2.0, selfHeal: 0.15, fx: '#38bdf8', desc: 'Estocada azul que restaura su propio HP.' },
            { name: 'Curación Veloz', mp: 26, target: 'ally', type: 'heal', pct: 0.5, fx: '#67e8f9', desc: 'Cura el 50% del HP de una aliada.' }
        ],
        kyoko: [
            { name: 'Rosso Fantasma', mp: 24, target: 'enemy', type: 'dmg', mult: 2.4, fx: '#fb7185', desc: 'Lanzas multiplicadas de alto impacto.' },
            { name: 'Cadenas de Fuego', mp: 34, target: 'enemies', type: 'dmg', mult: 1.45, fx: '#fb923c', desc: 'Cadenas que arden en toda el área.' }
        ],
        nagisa: [
            { name: 'Burbujas de Trompeta', mp: 20, target: 'allies', type: 'mp', amount: 30, fx: '#f9a8d4', desc: 'Restaura 30 MP a todo el equipo.' },
            { name: 'Mordisco de Bebe', mp: 30, target: 'enemy', type: 'dmg', mult: 2.5, drain: 0.5, fx: '#f59e0b', desc: 'Daña y absorbe el 50% como HP.' }
        ]
    };

    const DOPPEL = {
        madoka: { name: 'Ley de los Ciclos', target: 'enemies', mult: 4.2, healAll: 0.4, fx: '#ff6bb5' },
        homura: { name: 'Akuma Homura', target: 'enemy', mult: 7.5, fx: '#9333ea' },
        mami: { name: 'Salón de Candeloro', target: 'enemies', mult: 3.8, shieldAll: true, fx: '#fbbf24' },
        sayaka: { name: 'Concierto de Oktavia', target: 'enemies', mult: 4.0, fx: '#0284c7' },
        kyoko: { name: 'Llamas de Ophelia', target: 'enemy', mult: 7.2, fx: '#e11d48' },
        nagisa: { name: 'Banquete de Charlotte', target: 'enemy', mult: 6.5, drain: 0.6, fx: '#f59e0b' }
    };

    const ITEMS = {
        potion: { name: 'Poción de Esperanza', desc: 'Restaura 450 HP a una aliada.', target: 'ally', price: 150 },
        ether: { name: 'Éter Lunar', desc: 'Restaura 45 MP a una aliada.', target: 'ally', price: 200 },
        seed: { name: 'Grief Seed', desc: 'Purifica al equipo: +35% HP y +40 MP.', target: 'allies', price: 400 },
        phoenix: { name: 'Pluma de Fénix', desc: 'Revive a una aliada caída con 40% HP.', target: 'ally_ko', price: 500 }
    };

    const ACT_PAL = [
        { floor: '#3a2550', floor2: '#2f1d44', wall: '#150b25', glow: '#ff9ecf', hue: 320 },
        { floor: '#1d3a5c', floor2: '#17304d', wall: '#071426', glow: '#67e8f9', hue: 200 },
        { floor: '#5a4220', floor2: '#4a361a', wall: '#1c1206', glow: '#fbbf24', hue: 40 },
        { floor: '#4a1f3d', floor2: '#3d1832', wall: '#1a0714', glow: '#c084fc', hue: 290 },
        { floor: '#3a1a1a', floor2: '#2c1212', wall: '#0e0505', glow: '#fb7185', hue: 350 }
    ];

    const RELIC_DEFAULT = { madoka: 'angel_halo', homura: 'celestial_hourglass', mami: 'sweet_cake', sayaka: 'bandaid_heart', kyoko: 'cherry_jam', nagisa: 'hypno_poison' };
    const RELIC_PRICE = n => 700 + (parseInt(n, 10) || 5) * 55;
    const expNeed = lv => lv * 110;
    const ROLE_NAMES = { kyubey: 'Kyubey', madoka: 'Madoka', homura: 'Homura', mami: 'Mami', sayaka: 'Sayaka', kyoko: 'Kyoko' };

    /* ----------------------------------------------------------------------
       ESTADO
       ---------------------------------------------------------------------- */
    let S = null;

    function defaultState() {
        const chars = {};
        B.roster.forEach(r => { chars[r.id] = { hp: null, mp: null, limit: 0, relic: RELIC_DEFAULT[r.id] }; });
        return {
            level: B.profile.level, exp: 0, kp: B.profile.kp, loop: B.profile.loop,
            act: B.profile.act, cleared: [], role: B.profile.role,
            items: { potion: 3, ether: 2, seed: Math.max(1, B.profile.seeds), phoenix: 1 },
            owned: Object.values(RELIC_DEFAULT),
            party: ['madoka', 'homura', 'mami', 'sayaka'],
            chars, opened: {}, playtime: 0,
            opts: { wait: true, musicVol: 0.55, sfxVol: 0.8 }
        };
    }

    function loadState() {
        const d = defaultState();
        let s = B.saved;
        if (!s) { try { s = JSON.parse(localStorage.getItem('madoka_rpg_state') || 'null'); } catch (e) { s = null; } }
        if (s && s.chars) {
            S = Object.assign(d, s);
            S.opts = Object.assign(d.opts, s.opts || {});
            S.items = Object.assign(d.items, s.items || {});
            B.roster.forEach(r => { S.chars[r.id] = Object.assign({ hp: null, mp: null, limit: 0, relic: RELIC_DEFAULT[r.id] }, S.chars[r.id] || {}); });
            S.hasSave = true;
        } else {
            S = d;
            S.hasSave = false;
        }
        applyRole(S.role || B.profile.role, false);
        Snd.setMusicVol(S.opts.musicVol);
        Snd.sfxVol = S.opts.sfxVol;
    }

    function stats(id) {
        const r = R[id], c = S.chars[id];
        const rel = B.relics[c.relic] || { atk: 0, def: 0, mp: 0 };
        return {
            maxHp: r.base_hp + S.level * 65 + rel.def * 3,
            maxMp: 100 + rel.mp,
            atk: r.base_atk + S.level * 14 + rel.atk,
            def: r.def + Math.floor(S.level * 1.5) + rel.def,
            spd: SPD[id] || 28
        };
    }

    function ensureChars() {
        B.roster.forEach(r => {
            const st = stats(r.id), c = S.chars[r.id];
            if (c.hp == null) c.hp = st.maxHp;
            if (c.mp == null) c.mp = st.maxMp;
            c.hp = clamp(c.hp, 0, st.maxHp);
            c.mp = clamp(c.mp, 0, st.maxMp);
        });
    }

    async function saveGame(silent) {
        const payload = JSON.parse(JSON.stringify(S));
        delete payload.hasSave;
        try { localStorage.setItem('madoka_rpg_state', JSON.stringify(payload)); } catch (e) { /* cuota */ }
        const j = await api('save', { state: payload });
        S.hasSave = true;
        if (!silent) toast(j.ok ? '✔ Partida guardada' : '✖ ' + (j.message || 'No se pudo guardar'), j.ok ? 'ok' : 'err');
        return j;
    }

    function healAll(full = true) {
        B.roster.forEach(r => {
            const st = stats(r.id), c = S.chars[r.id];
            c.hp = st.maxHp; c.mp = st.maxMp;
            if (full) c.limit = Math.max(c.limit, 0);
        });
    }

    /* ----------------------------------------------------------------------
       ENTRADA (pila de manejadores de teclado)
       ---------------------------------------------------------------------- */
    const Input = {
        stack: [],
        push(h) { this.stack.push(h); return h; },
        pop(h) { const i = this.stack.indexOf(h); if (i >= 0) this.stack.splice(i, 1); },
        top() { return this.stack[this.stack.length - 1]; }
    };
    const KEYS = {
        ArrowUp: 'up', w: 'up', W: 'up', ArrowDown: 'down', s: 'down', S: 'down',
        ArrowLeft: 'left', a: 'left', A: 'left', ArrowRight: 'right', d: 'right', D: 'right',
        Enter: 'ok', ' ': 'ok', z: 'ok', Z: 'ok', Escape: 'cancel', x: 'cancel', X: 'cancel', Backspace: 'cancel'
    };
    const held = new Set();
    document.addEventListener('keydown', e => {
        Snd.unlock();
        const k = KEYS[e.key];
        if (!k) return;
        if (['up', 'down', 'left', 'right'].includes(k)) held.add(k);
        const h = Input.top();
        if (h && h.onKey) { e.preventDefault(); h.onKey(k); }
    });
    document.addEventListener('keyup', e => { const k = KEYS[e.key]; if (k) held.delete(k); });
    window.addEventListener('blur', () => held.clear());
    document.addEventListener('pointerdown', () => Snd.unlock(), { once: false });

    /* ----------------------------------------------------------------------
       COMPONENTES DE UI
       ---------------------------------------------------------------------- */
    function toast(msg, kind = '') {
        const t = E(`<div class="toast ${kind}">${esc(msg)}</div>`);
        $('#toastRoot').appendChild(t);
        setTimeout(() => t.classList.add('out'), 2400);
        setTimeout(() => t.remove(), 3000);
    }

    /** Menú de lista con cursor ☞, teclado y ratón. */
    function listMenu(container, items, opts = {}) {
        const ctl = { index: Math.min(opts.index || 0, Math.max(0, items.length - 1)), items };
        function render() {
            container.innerHTML = (opts.title ? `<div class="win-title">${opts.title}</div>` : '') +
                `<ul class="menu-list">${ctl.items.map((it, i) => `
                    <li class="menu-item ${it.disabled ? 'disabled' : ''} ${i === ctl.index ? 'sel' : ''}" data-i="${i}">
                        <span class="cur">☞</span><span class="lbl">${it.label}</span>${it.right != null ? `<span class="rt">${it.right}</span>` : ''}
                    </li>`).join('')}</ul>` +
                (opts.desc ? '<div class="menu-desc"></div>' : '');
            $$('.menu-item', container).forEach(li => {
                li.addEventListener('mouseenter', () => setIndex(+li.dataset.i, true));
                li.addEventListener('click', () => { setIndex(+li.dataset.i, true); select(); });
            });
            updateDesc();
        }
        function updateDesc() {
            const d = $('.menu-desc', container);
            if (d && opts.desc && ctl.items[ctl.index]) d.innerHTML = opts.desc(ctl.items[ctl.index]) || '';
            if (opts.onMove && ctl.items[ctl.index]) opts.onMove(ctl.items[ctl.index], ctl.index);
        }
        function setIndex(i, silent) {
            if (!ctl.items.length) return;
            ctl.index = (i + ctl.items.length) % ctl.items.length;
            $$('.menu-item', container).forEach((li, n) => li.classList.toggle('sel', n === ctl.index));
            if (!silent) Snd.sfx('cursor');
            updateDesc();
        }
        function select() {
            const it = ctl.items[ctl.index];
            if (!it) return;
            if (it.disabled) { Snd.sfx('cancel'); return; }
            Snd.sfx('confirm');
            if (opts.onSelect) opts.onSelect(it, ctl.index, ctl);
        }
        const handler = {
            onKey(k) {
                if (k === 'up') setIndex(ctl.index - 1);
                else if (k === 'down') setIndex(ctl.index + 1);
                else if (k === 'ok') select();
                else if (k === 'cancel') { if (opts.onCancel) { Snd.sfx('cancel'); opts.onCancel(); } }
                else if (opts.onSide) opts.onSide(k, ctl);
            }
        };
        ctl.setItems = (its, keep = true) => { ctl.items = its; if (!keep) ctl.index = 0; ctl.index = Math.min(ctl.index, Math.max(0, its.length - 1)); render(); };
        ctl.setIndex = setIndex;
        ctl.close = () => Input.pop(handler);
        ctl.handler = handler;
        render();
        Input.push(handler);
        return ctl;
    }

    function openModal({ title, html = '', cls = '', onClose }) {
        const wrap = E(`<div class="modal ${cls}"><div class="win modal-win"><div class="win-title"><span>${title}</span><button class="x" aria-label="Cerrar">✕</button></div><div class="modal-body">${html}</div></div></div>`);
        $('#modalRoot').appendChild(wrap);
        const m = { el: wrap, body: $('.modal-body', wrap) };
        m.close = () => { wrap.remove(); if (onClose) onClose(); };
        $('.x', wrap).addEventListener('click', () => { Snd.sfx('cancel'); m.close(); });
        return m;
    }

    /** Modal con lista + panel de detalle. */
    function menuModal({ title, items, onSelect, detail, cls = '', header = '', onClose, index = 0 }) {
        const m = openModal({ title, cls: 'mm-modal ' + cls, html: `${header ? `<div class="mm-header">${header}</div>` : ''}<div class="mm"><div class="mm-list"></div><div class="mm-detail"></div></div>`, onClose: () => { ctl.close(); if (onClose) onClose(); } });
        const list = $('.mm-list', m.body), det = $('.mm-detail', m.body);
        const ctl = listMenu(list, items, {
            index,
            onSelect: (it, i, c) => onSelect && onSelect(it, i, c, m),
            onCancel: () => m.close(),
            onMove: it => { if (detail) det.innerHTML = detail(it) || ''; }
        });
        m.ctl = ctl; m.detail = det;
        m.refreshDetail = () => { const it = ctl.items[ctl.index]; if (detail && it) det.innerHTML = detail(it) || ''; };
        return m;
    }

    function infoModal(title, html, cls = '') {
        const h = { onKey: k => { if (k === 'ok' || k === 'cancel') { Snd.sfx('cancel'); m.close(); } } };
        const m = openModal({ title, html, cls, onClose: () => Input.pop(h) });
        Input.push(h);
        return m;
    }

    function confirmBox(text, yes = 'Sí', no = 'No') {
        return new Promise(resolve => {
            const m = openModal({ title: 'Confirmar', cls: 'small', html: `<p class="confirm-text">${text}</p><div class="confirm-list"></div>`, onClose: () => ctl.close() });
            const ctl = listMenu($('.confirm-list', m.body), [{ label: yes, v: true }, { label: no, v: false }], {
                onSelect: it => { ctl.close(); m.el.remove(); resolve(it.v); },
                onCancel: () => { ctl.close(); m.el.remove(); resolve(false); }
            });
        });
    }

    /** Ventana de diálogo con efecto máquina de escribir. */
    function dialog(lines, speaker = '', portraitId = null) {
        return new Promise(resolve => {
            const pu = portraitId ? AS.url('portrait_' + portraitId) : null;
            const w = E(`<div class="dialog-wrap"><div class="win dialog">
                ${pu ? `<img class="dlg-face" src="${pu}" alt="">` : ''}
                <div class="dlg-body"><div class="dlg-name">${esc(speaker)}</div><div class="dlg-text"></div></div>
                <div class="dlg-next">▼</div></div></div>`);
            $('#modalRoot').appendChild(w);
            const txt = $('.dlg-text', w);
            let i = 0, typing = false, timer = null;
            const next = () => {
                if (typing) { clearInterval(timer); txt.textContent = lines[i]; typing = false; return; }
                i++;
                if (i >= lines.length) { Input.pop(h); w.remove(); resolve(); return; }
                type();
            };
            const type = () => {
                const line = lines[i]; let n = 0; typing = true; txt.textContent = '';
                timer = setInterval(() => {
                    n++; txt.textContent = line.slice(0, n);
                    if (n % 3 === 0) Snd.sfx('cursor');
                    if (n >= line.length) { clearInterval(timer); typing = false; }
                }, 22);
            };
            const h = { onKey: k => { if (k === 'ok' || k === 'cancel') next(); } };
            w.addEventListener('click', next);
            Input.push(h);
            type();
        });
    }

    function barHtml(cls, value, max) { return `<div class="bar ${cls}"><i style="width:${pct(value, max)}%"></i></div>`; }

    function portrait(id, cls = 'face') {
        const u = AS.url('portrait_' + id);
        const c = R[id].color;
        return u ? `<img class="${cls}" src="${u}" alt="" style="border-color:${c}">` : `<div class="${cls} ph" style="border-color:${c};color:${c}">${esc(R[id].name[0])}</div>`;
    }

    /* ----------------------------------------------------------------------
       ESCENAS, FONDOS, MÚSICA, TEMA
       ---------------------------------------------------------------------- */
    let currentScene = 'loading';
    let currentAct = 1;

    function applyBg() {
        const layer = $('#bgLayer');
        let id = null;
        if (currentScene === 'title') id = 'bg_title';
        else if (currentScene === 'hub') id = 'bg_hub';
        else if (currentScene === 'field') id = 'bg_field_' + currentAct;
        else if (currentScene === 'battle') id = 'bg_battle_' + currentAct;
        const url = id ? AS.url(id) : null;
        layer.style.backgroundImage = url ? `url("${url}")` : '';
        layer.classList.toggle('has-img', !!url);
        layer.dataset.act = currentAct;
    }

    function setScene(name, act) {
        if (act) currentAct = act;
        currentScene = name;
        $$('.scene').forEach(s => s.classList.toggle('active', s.id === 'scene-' + name));
        game.dataset.scene = name;
        game.dataset.act = currentAct;
        applyBg();
        FX.mode = (name === 'field' || name === 'battle') ? 'fall' : 'rise';
        const bgm = { title: 'title', hub: 'hub', field: 'field', battle: Battle.boss ? 'boss' : 'battle', loading: null }[name];
        if (bgm) Snd.playBgm(bgm);
    }

    function applyRole(role, persist = true) {
        S.role = role;
        game.dataset.role = role;
        document.documentElement.dataset.role = role;
        if (persist) api('switch_role', { role }).then(j => { if (j.ok && j.theme) FX.colors = j.theme.swatches; });
        const t = { kyubey: ['#ffffff', '#ff6bb5', '#38bdf8'], madoka: ['#ff6bb5', '#fdf2f8', '#ffd166'], homura: ['#9333ea', '#cbd5e1', '#e11d48'], mami: ['#fbbf24', '#fef3c7', '#b45309'], sayaka: ['#0284c7', '#67e8f9', '#f0f9ff'], kyoko: ['#e11d48', '#fb7185', '#fb923c'] }[role];
        FX.colors = t;
    }

    function refreshScene() {
        applyBg();
        if (currentScene === 'hub') Hub.render();
        if (currentScene === 'title') Title.renderGem();
    }
    AS.onChange(() => refreshScene());

    /* ----------------------------------------------------------------------
       EFECTOS (partículas ambientales y destellos)
       ---------------------------------------------------------------------- */
    const FX = {
        canvas: $('#fxCanvas'), ctx: null, parts: [], bursts: [], mode: 'rise', colors: ['#ff6bb5', '#fff', '#ffd166'],
        init() {
            this.ctx = this.canvas.getContext('2d');
            const rs = () => { this.canvas.width = innerWidth; this.canvas.height = innerHeight; };
            rs(); addEventListener('resize', rs);
            for (let i = 0; i < 55; i++) this.parts.push(this.spawn(true));
            requestAnimationFrame(t => this.frame(t));
        },
        spawn(initial) {
            return { x: Math.random() * innerWidth, y: initial ? Math.random() * innerHeight : (this.mode === 'rise' ? innerHeight + 10 : -10), r: rand(1.5, 4.2), vy: rand(0.2, 0.8), vx: rand(-0.3, 0.3), a: rand(0, 6.28), c: Math.floor(Math.random() * 3) };
        },
        burst(x, y, color, n = 26) {
            for (let i = 0; i < n; i++) {
                const a = Math.random() * 6.283, s = rand(1.5, 6);
                this.bursts.push({ x, y, vx: Math.cos(a) * s, vy: Math.sin(a) * s, life: 1, r: rand(2, 5), c: color });
            }
        },
        frame() {
            const c = this.ctx, W = this.canvas.width, H = this.canvas.height;
            c.clearRect(0, 0, W, H);
            const fall = this.mode === 'fall';
            this.parts.forEach(p => {
                p.x += p.vx; p.y += fall ? p.vy * 1.4 : -p.vy; p.a += 0.02;
                if (p.y < -12 || p.y > H + 12) Object.assign(p, this.spawn(false));
                c.save(); c.translate(p.x, p.y); c.rotate(p.a);
                c.globalAlpha = fall ? 0.28 : 0.55;
                c.fillStyle = fall ? 'rgba(210,200,220,.9)' : this.colors[p.c % this.colors.length];
                c.beginPath(); c.ellipse(0, 0, p.r * (fall ? 1 : 2.2), p.r, 0, 0, 6.283); c.fill();
                c.restore();
            });
            this.bursts = this.bursts.filter(b => b.life > 0);
            this.bursts.forEach(b => {
                b.x += b.vx; b.y += b.vy; b.vy += 0.12; b.life -= 0.025;
                c.globalAlpha = Math.max(0, b.life); c.fillStyle = b.c;
                c.beginPath(); c.arc(b.x, b.y, b.r * b.life + 0.5, 0, 6.283); c.fill();
            });
            c.globalAlpha = 1;
            requestAnimationFrame(() => this.frame());
        }
    };

    function flash(color = '#fff', ms = 260) {
        const f = $('#screenFlash');
        f.style.background = color; f.style.opacity = '0.9';
        setTimeout(() => { f.style.opacity = '0'; }, ms);
    }

    /* ----------------------------------------------------------------------
       ESCENA: CARGA
       ---------------------------------------------------------------------- */
    async function boot() {
        FX.init();
        AS.setSlots(B.slots);
        $('#loadingEmblem').innerHTML = B.emblems.angel_halo || '';
        const lines = ['Reuniendo Soul Gems…', 'Desplegando las barreras…', 'Afinando la caja musical…', 'Despertando a los familiares…', 'Consultando a Kyubey…'];
        let t0 = performance.now();
        await AS.preloadAll((p, id, custom) => {
            $('#loadFill').style.width = Math.round(p * 100) + '%';
            $('#loadText').textContent = `${lines[Math.floor(p * (lines.length - 0.01))]}  ${Math.round(p * 100)}%${custom ? ' · asset personalizado' : ''}`;
        });
        const wait = 900 - (performance.now() - t0);
        if (wait > 0) await sleep(wait);
        loadState();
        ensureChars();
        game.dataset.ready = '1';
        Title.show();
    }

    /* ----------------------------------------------------------------------
       ESCENA: TÍTULO
       ---------------------------------------------------------------------- */
    const Title = {
        ctl: null,
        renderGem() { $('#titleGem').innerHTML = B.emblems.angel_halo || ''; },
        show() {
            setScene('title');
            this.renderGem();
            this.menu();
        },
        menu() {
            if (this.ctl) this.ctl.close();
            const items = [
                { label: 'Continuar', k: 'continue', disabled: !S.hasSave },
                { label: 'Nueva partida', k: 'new' },
                { label: 'Gestor de Assets', k: 'assets' },
                { label: 'Opciones', k: 'options' }
            ];
            this.ctl = listMenu($('#titleMenu'), items, {
                index: S.hasSave ? 0 : 1,
                onSelect: async it => {
                    if (it.k === 'continue') { this.ctl.close(); Hub.show(); }
                    else if (it.k === 'new') {
                        this.ctl.close();
                        if (S.hasSave && !(await confirmBox('Se borrará tu progreso guardado.<br>¿Empezar de nuevo?'))) { this.menu(); return; }
                        await api('new_game');
                        B.saved = null;
                        try { localStorage.removeItem('madoka_rpg_state'); } catch (e) { /* ok */ }
                        const role = S.role; const opts = S.opts;
                        S = defaultState(); S.role = role; S.opts = opts; S.kp = 800; S.level = 5; S.items.seed = 3;
                        ensureChars();
                        applyRole(role, false);
                        await dialog(['Mitakihara, una noche sin luna…', 'Las Soul Gems brillan. Un contrato se ha sellado y los laberintos comienzan a abrirse.', 'Guía a las chicas mágicas hasta Walpurgisnacht: Rising.'], 'Narración');
                        Hub.show();
                    }
                    else if (it.k === 'assets') Windows.assets(() => this.menu(), () => this.ctl.close());
                    else if (it.k === 'options') Windows.options(() => this.menu(), () => this.ctl.close());
                }
            });
        }
    };

    /* ----------------------------------------------------------------------
       ESCENA: MAPA / MENÚ PRINCIPAL
       ---------------------------------------------------------------------- */
    const Hub = {
        ctl: null, selAct: 1,
        show() {
            ensureChars();
            this.selAct = clamp(S.act, 1, 5);
            setScene('hub', this.selAct);
            this.render();
            this.menu();
        },
        recLevel(n) { return 3 + n * 3; },
        render() {
            this.renderActs(); this.renderParty(); this.renderInfo();
        },
        renderActs() {
            $('#actList').innerHTML = ACTS.map(a => {
                const locked = a.act > S.act;
                const cleared = S.cleared.includes(a.act);
                const bossImg = AS.url('enemy_boss_' + a.act);
                return `<div class="act-card ${locked ? 'locked' : ''} ${cleared ? 'cleared' : ''} ${a.act === this.selAct ? 'sel' : ''}" data-act="${a.act}">
                    <div class="act-thumb">${bossImg ? `<img src="${bossImg}" alt="">` : (B.emblems[a.boss_emblem] || '')}</div>
                    <div class="act-info">
                        <div class="act-title">${esc(a.title)}</div>
                        <div class="act-sub">${esc(a.labyrinth)}</div>
                        <div class="act-boss"><i class="fas fa-skull"></i> ${esc(a.boss_name)}</div>
                    </div>
                    <div class="act-meta">${locked ? '<i class="fas fa-lock"></i>' : (cleared ? '<i class="fas fa-circle-check"></i>' : '<i class="fas fa-play"></i>')}<small>Nv. ${this.recLevel(a.act)}</small></div>
                </div>`;
            }).join('');
            $$('.act-card').forEach(c => c.addEventListener('click', () => {
                this.selAct = +c.dataset.act; currentAct = this.selAct; applyBg(); Snd.sfx('cursor'); this.renderActs(); this.updateMenuLabel();
            }));
        },
        renderParty() {
            $('#hubParty').innerHTML = `<div class="win-title"><i class="fas fa-users"></i> Escuadrón · Nv. ${S.level}</div>` + S.party.map(id => {
                const st = stats(id), c = S.chars[id];
                return `<div class="pm-row">${portrait(id)}<div class="pm-info"><div class="pm-name">${esc(R[id].name)}<small>${esc(R[id].title)}</small></div>
                    <div class="pm-bars"><span>HP ${c.hp}/${st.maxHp}</span>${barHtml('hp', c.hp, st.maxHp)}<span>MP ${c.mp}/${st.maxMp}</span>${barHtml('mp', c.mp, st.maxMp)}</div></div></div>`;
            }).join('');
        },
        renderInfo() {
            const pt = Math.floor(S.playtime / 60);
            $('#hubInfo').innerHTML = `<div class="info-grid">
                <div><span>Fragmentos Kármicos</span><strong>${fmt(S.kp)} KP</strong></div>
                <div><span>Grief Seeds</span><strong>${S.items.seed || 0}</strong></div>
                <div><span>Bucle temporal</span><strong>#${S.loop}</strong></div>
                <div><span>Tiempo de juego</span><strong>${Math.floor(pt / 60)}h ${pt % 60}m</strong></div></div>
                <div class="role-quote">${esc(B.theme && B.theme.quote ? B.theme.quote : '')}</div>`;
        },
        updateMenuLabel() { if (this.ctl) { const it = this.ctl.items[0]; it.label = this.enterLabel(); this.ctl.setItems(this.ctl.items); } },
        enterLabel() { const a = ACTS[this.selAct - 1]; return `<i class="fas fa-door-open"></i> Entrar · Acto ${a.act}`; },
        menu() {
            if (this.ctl) this.ctl.close();
            const items = [
                { label: this.enterLabel(), k: 'enter' },
                { label: '<i class="fas fa-flask"></i> Objetos', k: 'items' },
                { label: '<i class="fas fa-gem"></i> Equipo', k: 'equip' },
                { label: '<i class="fas fa-id-card"></i> Estado', k: 'status' },
                { label: '<i class="fas fa-people-arrows"></i> Formación', k: 'formation' },
                { label: '<i class="fas fa-cat"></i> Kyubey', k: 'shop' },
                { label: '<i class="fas fa-scroll"></i> Crónicas', k: 'chron' },
                { label: '<i class="fas fa-photo-film"></i> Assets', k: 'assets' },
                { label: '<i class="fas fa-sliders"></i> Opciones', k: 'options' },
                { label: '<i class="fas fa-floppy-disk"></i> Guardar', k: 'save' },
                { label: '<i class="fas fa-book-open"></i> Volver al Códice', k: 'codex' },
                { label: '<i class="fas fa-house"></i> Pantalla de Título', k: 'title' }
            ];
            const reopen = () => { this.render(); this.menu(); };
            const suspend = () => this.ctl.close();
            this.ctl = listMenu($('#hubMenu'), items, {
                onSelect: async it => {
                    switch (it.k) {
                        case 'enter': {
                            if (this.selAct > S.act) { toast('Ese laberinto aún está sellado.', 'err'); return; }
                            suspend();
                            const a = ACTS[this.selAct - 1];
                            if (await confirmBox(`<b>${esc(a.title)}</b><br>${esc(a.labyrinth)}<br><small>Nivel recomendado: ${this.recLevel(a.act)} · Tu escuadrón: Nv. ${S.level}</small>`, 'Adentrarse', 'Volver')) Field.start(this.selAct);
                            else reopen();
                            break;
                        }
                        case 'items': suspend(); Windows.items(reopen); break;
                        case 'equip': suspend(); Windows.equip(reopen); break;
                        case 'status': suspend(); Windows.status(reopen); break;
                        case 'formation': suspend(); Windows.formation(reopen); break;
                        case 'shop': suspend(); Windows.shop(reopen); break;
                        case 'chron': suspend(); Windows.chronicles(reopen); break;
                        case 'assets': suspend(); Windows.assets(reopen); break;
                        case 'options': suspend(); Windows.options(reopen); break;
                        case 'save': await saveGame(); this.renderInfo(); break;
                        case 'codex': suspend(); await saveGame(true); location.href = '../madoka_magica/index.php'; break;
                        case 'title': suspend(); await saveGame(true); Title.show(); break;
                        default: break;
                    }
                },
                onSide: k => {
                    const d = k === 'left' ? -1 : 1;
                    this.selAct = clamp(this.selAct + d, 1, 5);
                    currentAct = this.selAct; applyBg(); Snd.sfx('cursor');
                    this.renderActs(); this.updateMenuLabel();
                }
            });
        }
    };

    /* ----------------------------------------------------------------------
       VENTANAS DEL MENÚ (objetos, equipo, estado, formación, tienda, etc.)
       ---------------------------------------------------------------------- */
    const Windows = {
        pickMember(title, cb, filter = () => true) {
            const m = menuModal({
                title, cls: 'small-list',
                items: S.party.filter(filter).map(id => ({ label: esc(R[id].name), id, right: `${S.chars[id].hp}/${stats(id).maxHp}` })),
                onSelect: it => { cb(it.id, m); },
                detail: it => memberCard(it.id)
            });
            return m;
        },
        items(done) {
            const build = () => Object.keys(ITEMS).map(k => ({ label: ITEMS[k].name, k, right: '×' + (S.items[k] || 0), disabled: !(S.items[k] > 0) }));
            const m = menuModal({
                title: '<i class="fas fa-flask"></i> Objetos', items: build(), onClose: done,
                detail: it => `<div class="det-title">${ITEMS[it.k].name}</div><p>${ITEMS[it.k].desc}</p><p class="dim">En posesión: ${S.items[it.k] || 0}</p>`,
                onSelect: (it, i, ctl) => {
                    const def = ITEMS[it.k];
                    const apply = (target) => {
                        if (useItem(it.k, target)) { ctl.setItems(build()); m.refreshDetail(); Snd.sfx('heal'); }
                    };
                    if (def.target === 'allies') { apply(null); return; }
                    ctl.close();
                    const pm = Windows.pickMember('¿A quién?', (id, pmm) => { apply(id); pmm.close(); }, id => def.target === 'ally_ko' ? S.chars[id].hp <= 0 : S.chars[id].hp > 0);
                    const orig = pm.close;
                    pm.close = () => { orig(); Input.push(ctl.handler); };
                }
            });
        },
        equip(done) {
            const m = menuModal({
                title: '<i class="fas fa-gem"></i> Equipo · Insignias del Alma', onClose: done,
                items: S.party.map(id => ({ label: esc(R[id].name), id, right: relicShort(S.chars[id].relic) })),
                detail: it => memberCard(it.id) + relicDetail(S.chars[it.id].relic),
                onSelect: (it, i, ctl) => {
                    ctl.close();
                    const owned = S.owned.map(k => ({ label: `${B.relics[k].name}`, k, right: `#${B.relics[k].num}`, used: Object.keys(S.chars).find(c => S.chars[c].relic === k && c !== it.id) }));
                    const sub = menuModal({
                        title: `Equipar a ${esc(R[it.id].name)}`, cls: 'small-list',
                        items: owned.map(o => ({ label: o.label + (o.used ? ` <small>(${esc(R[o.used].name)})</small>` : ''), right: o.right, k: o.k, used: o.used })),
                        detail: o => relicDetail(o.k),
                        onClose: () => { m.ctl.setItems(S.party.map(id => ({ label: esc(R[id].name), id, right: relicShort(S.chars[id].relic) }))); m.refreshDetail(); Input.push(m.ctl.handler); },
                        onSelect: (o, j, c, sm) => {
                            const prev = S.chars[it.id].relic;
                            if (o.used) S.chars[o.used].relic = prev;
                            S.chars[it.id].relic = o.k;
                            ensureChars();
                            Snd.sfx('levelup');
                            sm.close();
                        }
                    });
                }
            });
        },
        status(done) {
            menuModal({
                title: '<i class="fas fa-id-card"></i> Estado', onClose: done, cls: 'wide',
                items: B.roster.map(r => ({ label: esc(r.name), id: r.id, right: S.party.includes(r.id) ? '◆' : '' })),
                detail: it => memberCard(it.id, true),
                onSelect: () => {}
            });
        },
        formation(done) {
            const render = () => B.roster.map(r => ({ label: esc(r.name), id: r.id, right: S.party.includes(r.id) ? '<b>EN EQUIPO</b>' : 'reserva' }));
            const m = menuModal({
                title: '<i class="fas fa-people-arrows"></i> Formación (4 activas)', onClose: done,
                items: render(),
                detail: it => memberCard(it.id, true),
                onSelect: (it, i, ctl) => {
                    if (S.party.includes(it.id)) {
                        if (S.party.length <= 1) { toast('Debe quedar al menos una chica.', 'err'); return; }
                        S.party = S.party.filter(x => x !== it.id);
                    } else {
                        if (S.party.length >= 4) { toast('Equipo completo: quita a alguien primero.', 'err'); return; }
                        S.party.push(it.id);
                    }
                    ctl.setItems(render());
                }
            });
        },
        shop(done) {
            const stock = () => {
                const arr = Object.keys(ITEMS).map(k => ({ label: ITEMS[k].name, k, kind: 'item', price: ITEMS[k].price, right: ITEMS[k].price + ' KP' }));
                Object.keys(B.relics).filter(k => !S.owned.includes(k)).forEach(k => arr.push({ label: `Insignia: ${B.relics[k].name}`, k, kind: 'relic', price: RELIC_PRICE(B.relics[k].num), right: RELIC_PRICE(B.relics[k].num) + ' KP' }));
                arr.push({ label: '⏳ Contrato: Rebobinar el Tiempo', k: 'loop', kind: 'loop', price: 0, right: S.cleared.includes(5) ? 'Disponible' : 'Bloqueado', disabled: !S.cleared.includes(5) });
                return arr.map(a => Object.assign(a, { disabled: a.disabled || (a.kind !== 'loop' && S.kp < a.price) }));
            };
            const m = menuModal({
                title: '<i class="fas fa-cat"></i> Kyubey · «¿Hacemos un contrato?»', onClose: done, cls: 'wide',
                header: `<span class="kp-line">Tus fragmentos: <b id="shopKp">${fmt(S.kp)}</b> KP</span>`,
                items: stock(),
                detail: it => it.kind === 'item' ? `<div class="det-title">${ITEMS[it.k].name}</div><p>${ITEMS[it.k].desc}</p><p class="dim">En posesión: ${S.items[it.k] || 0}</p>` :
                    it.kind === 'relic' ? relicDetail(it.k) :
                    `<div class="det-title">Rebobinar el Tiempo</div><p>Inicia un nuevo bucle: todos los laberintos se reinician con enemigos un 50% más fuertes, conservando tu nivel, objetos e insignias. Ganas 2 Grief Seeds.</p>`,
                onSelect: async (it, i, ctl) => {
                    if (it.kind === 'item') { S.kp -= it.price; S.items[it.k] = (S.items[it.k] || 0) + 1; Snd.sfx('chest'); }
                    else if (it.kind === 'relic') { S.kp -= it.price; S.owned.push(it.k); Snd.sfx('levelup'); toast(`Obtuviste «${B.relics[it.k].name}»`, 'ok'); }
                    else if (it.kind === 'loop') {
                        ctl.close();
                        if (await confirmBox('Los laberintos se reiniciarán con enemigos más poderosos.<br>¿Girar el Escudo de Homura?')) {
                            S.loop++; S.act = 1; S.cleared = []; S.opened = {}; S.items.seed = (S.items.seed || 0) + 2; Snd.sfx('doppel'); flash('#c084fc', 500);
                            toast(`⏳ Bucle temporal #${S.loop} iniciado`, 'ok');
                            m.close(); return;
                        }
                        Input.push(ctl.handler);
                    }
                    ctl.setItems(stock());
                    m.refreshDetail();
                    const kp = $('#shopKp', m.body); if (kp) kp.textContent = fmt(S.kp);
                }
            });
        },
        chronicles(done) {
            const rows = B.chronicles.length ? B.chronicles.map(c => `<tr><td>${esc(c.act_name)}</td><td>${esc(c.witch_defeated)}</td><td>${c.turns_taken}</td><td>${esc(c.mvp_puella)}</td><td>${fmt(c.reward_kp)}</td></tr>`).join('') : '<tr><td colspan="5">Aún no hay crónicas.</td></tr>';
            const m = infoModal('<i class="fas fa-scroll"></i> Crónicas del Laberinto', `<table class="chron"><thead><tr><th>Acto</th><th>Bruja</th><th>Turnos</th><th>MVP</th><th>KP</th></tr></thead><tbody>${rows}</tbody></table>`, 'wide');
            const close = m.close; m.close = () => { close(); done && done(); };
        },
        options(done, suspendMenu) {
            if (suspendMenu) suspendMenu();
            const roles = Object.keys(ROLE_NAMES);
            const m = openModal({
                title: '<i class="fas fa-sliders"></i> Opciones', cls: 'small', onClose: () => { Input.pop(h); done && done(); },
                html: `
                <div class="opt-row"><label>Modo de batalla</label><div class="seg" id="optWait"><button data-v="1">Espera</button><button data-v="0">Activo</button></div></div>
                <div class="opt-row"><label>Música</label><input type="range" id="optMus" min="0" max="100" value="${Math.round(S.opts.musicVol * 100)}"></div>
                <div class="opt-row"><label>Efectos</label><input type="range" id="optSfx" min="0" max="100" value="${Math.round(S.opts.sfxVol * 100)}"></div>
                <div class="opt-row"><label>Tema de rol</label><div class="role-chips" id="optRoles">${roles.map(r => `<button class="role-chip ${S.role === r ? 'on' : ''}" data-r="${r}">${ROLE_NAMES[r]}</button>`).join('')}</div></div>
                <div class="opt-note">Atajos: Flechas/WASD mover · Enter/Z aceptar · Esc/X cancelar</div>`
            });
            const h = { onKey: k => { if (k === 'cancel' || k === 'ok') { m.close(); } } };
            Input.push(h);
            const sync = () => $$('#optWait button', m.body).forEach(b => b.classList.toggle('on', (b.dataset.v === '1') === S.opts.wait));
            sync();
            $$('#optWait button', m.body).forEach(b => b.addEventListener('click', () => { S.opts.wait = b.dataset.v === '1'; Snd.sfx('confirm'); sync(); }));
            $('#optMus', m.body).addEventListener('input', e => { S.opts.musicVol = e.target.value / 100; Snd.setMusicVol(S.opts.musicVol); });
            $('#optSfx', m.body).addEventListener('input', e => { S.opts.sfxVol = e.target.value / 100; Snd.sfxVol = S.opts.sfxVol; });
            $('#optSfx', m.body).addEventListener('change', () => Snd.sfx('confirm'));
            $$('#optRoles .role-chip', m.body).forEach(b => b.addEventListener('click', () => {
                applyRole(b.dataset.r); Snd.sfx('levelup');
                $$('#optRoles .role-chip', m.body).forEach(x => x.classList.toggle('on', x === b));
            }));
        },
        assets(done, suspendMenu) {
            if (suspendMenu) suspendMenu();
            const h = { onKey: k => { if (k === 'cancel') m.close(); } };
            const m = openModal({ title: '<i class="fas fa-photo-film"></i> Gestor de Assets', cls: 'huge', html: '<div id="amRoot"></div>', onClose: () => { Input.pop(h); done && done(); } });
            Input.push(h);
            AssetManager.mount($('#amRoot', m.body));
        }
    };

    function relicShort(k) { const r = B.relics[k]; return r ? `#${r.num} ${esc(r.name)}` : '—'; }
    function relicDetail(k) {
        const r = B.relics[k]; if (!r) return '';
        return `<div class="relic-det"><div class="relic-em">${B.emblems[k] || ''}</div><div><div class="det-title">#${r.num} ${esc(r.name)}</div><p>${esc(r.bonus)}</p><p class="dim">ATK +${r.atk} · DEF +${r.def} · MP +${r.mp}</p></div></div>`;
    }
    function memberCard(id, full) {
        const r = R[id], st = stats(id), c = S.chars[id];
        const sk = SKILLS[id];
        return `<div class="member-card">
            <div class="mc-head">${portrait(id, 'face big')}<div><div class="det-title" style="color:${r.color}">${esc(r.name)}</div><div class="dim">${esc(r.title)}</div><div class="dim">${esc(r.element)} · Nv. ${S.level}</div></div></div>
            <div class="mc-stats"><span>HP <b>${c.hp}/${st.maxHp}</b></span><span>MP <b>${c.mp}/${st.maxMp}</b></span><span>ATK <b>${st.atk}</b></span><span>DEF <b>${st.def}</b></span><span>VEL <b>${st.spd}</b></span></div>
            ${full ? `<div class="mc-skills"><div class="dim">Magias</div>${sk.map(s => `<div class="sk"><b>${esc(s.name)}</b> <small>MP ${s.mp}</small><br><small>${esc(s.desc)}</small></div>`).join('')}<div class="sk doppel"><b>${esc(DOPPEL[id].name)}</b> <small>DOPPEL</small><br><small>${esc(r.doppel_desc)}</small></div></div>` : ''}
        </div>`;
    }

    function useItem(k, targetId) {
        if (!(S.items[k] > 0)) return false;
        const def = ITEMS[k];
        if (k === 'potion') { const st = stats(targetId), c = S.chars[targetId]; if (c.hp <= 0 || c.hp >= st.maxHp) { toast('Sin efecto.', 'err'); return false; } c.hp = Math.min(st.maxHp, c.hp + 450); }
        else if (k === 'ether') { const st = stats(targetId), c = S.chars[targetId]; if (c.hp <= 0 || c.mp >= st.maxMp) { toast('Sin efecto.', 'err'); return false; } c.mp = Math.min(st.maxMp, c.mp + 45); }
        else if (k === 'phoenix') { const st = stats(targetId), c = S.chars[targetId]; if (c.hp > 0) { toast('Sin efecto.', 'err'); return false; } c.hp = Math.round(st.maxHp * 0.4); }
        else if (k === 'seed') { S.party.forEach(id => { const st = stats(id), c = S.chars[id]; if (c.hp > 0) { c.hp = Math.min(st.maxHp, c.hp + Math.round(st.maxHp * 0.35)); c.mp = Math.min(st.maxMp, c.mp + 40); } }); }
        S.items[k]--;
        toast(`${def.name} usada`, 'ok');
        return true;
    }

    /* ----------------------------------------------------------------------
       ESCENA: EXPLORACIÓN DEL LABERINTO (mapa en cuadrícula con niebla)
       ---------------------------------------------------------------------- */
    const Field = {
        W: 21, H: 15, TS: 40, act: 1, grid: [], chests: {}, seen: new Set(), px: 1, py: 1, tx: 1, ty: 1, moving: false,
        steps: 0, enc: 0, encAt: 10, safe: 3, paused: false, running: false, last: 0, canvas: null, ctx: null, handler: null, msgTimer: null,

        gen(act) {
            const { W, H } = this, rnd = mulberry(act * 7919 + 13 + (S.loop - 1) * 31);
            const g = Array.from({ length: H }, () => Array(W).fill(1));
            const st = [[1, 1]]; g[1][1] = 0;
            while (st.length) {
                const [x, y] = st[st.length - 1];
                const dirs = [[2, 0], [-2, 0], [0, 2], [0, -2]].sort(() => rnd() - 0.5);
                let moved = false;
                for (const d of dirs) {
                    const nx = x + d[0], ny = y + d[1];
                    if (nx > 0 && ny > 0 && nx < W - 1 && ny < H - 1 && g[ny][nx] === 1) { g[y + d[1] / 2][x + d[0] / 2] = 0; g[ny][nx] = 0; st.push([nx, ny]); moved = true; break; }
                }
                if (!moved) st.pop();
            }
            for (let i = 0; i < 26; i++) {
                const x = 1 + Math.floor(rnd() * (W - 2)), y = 1 + Math.floor(rnd() * (H - 2));
                if (g[y][x] === 1 && ((g[y][x - 1] === 0 && g[y][x + 1] === 0) || (g[y - 1][x] === 0 && g[y + 1][x] === 0))) g[y][x] = 0;
            }
            // BFS
            const dist = Array.from({ length: H }, () => Array(W).fill(-1));
            const q = [[1, 1]]; dist[1][1] = 0;
            while (q.length) {
                const [x, y] = q.shift();
                [[1, 0], [-1, 0], [0, 1], [0, -1]].forEach(([dx, dy]) => {
                    const nx = x + dx, ny = y + dy;
                    if (g[ny] && g[ny][nx] === 0 && dist[ny][nx] < 0) { dist[ny][nx] = dist[y][x] + 1; q.push([nx, ny]); }
                });
            }
            const cells = [];
            for (let y = 0; y < H; y++) for (let x = 0; x < W; x++) if (dist[y][x] > 0) cells.push({ x, y, d: dist[y][x] });
            const far = cells.reduce((a, b) => b.d > a.d ? b : a);
            const mid = cells.filter(c => c.d > far.d * 0.4 && c.d < far.d * 0.65);
            const save = mid[Math.floor(rnd() * mid.length)] || cells[Math.floor(cells.length / 2)];
            g[far.y][far.x] = 2; g[save.y][save.x] = 4; g[1][1] = 5;
            const pool = ['potion', 'potion', 'ether', 'seed', 'phoenix', 'kp', 'kp'];
            const chests = {};
            const spots = cells.filter(c => c.d > 6 && !(c.x === far.x && c.y === far.y) && !(c.x === save.x && c.y === save.y));
            for (let i = 0; i < 6 && spots.length; i++) {
                const c = spots.splice(Math.floor(rnd() * spots.length), 1)[0];
                g[c.y][c.x] = 3; chests[c.x + ',' + c.y] = pool[Math.floor(rnd() * pool.length)];
            }
            const opened = S.opened[act] || [];
            opened.forEach(k => { const [x, y] = k.split(',').map(Number); if (g[y][x] === 3) g[y][x] = 0; });
            this.grid = g; this.chests = chests; this.boss = { x: far.x, y: far.y };
            if (S.cleared.includes(act)) g[far.y][far.x] = 0;
        },

        start(act) {
            this.act = act; this.gen(act);
            this.seen = new Set(); this.steps = 0; this.enc = 0; this.encAt = Math.floor(rand(9, 16)); this.safe = 4;
            this.px = this.tx = 1; this.py = this.ty = 1; this.moving = false;
            this.canvas = $('#fieldCanvas'); this.ctx = this.canvas.getContext('2d');
            this.canvas.width = this.W * this.TS; this.canvas.height = this.H * this.TS;
            const a = ACTS[act - 1];
            $('#fieldLoc').innerHTML = `<b>${esc(a.title)}</b><small>${esc(a.labyrinth)}</small>`;
            setScene('field', act);
            this.msg(S.cleared.includes(act) ? 'La barrera ya fue disipada; puedes entrenar o salir por la entrada.' : 'La barrera te rodea… Encuentra a la Bruja.');
            this.reveal();
            this.paused = false;
            if (this.handler) Input.pop(this.handler);
            this.handler = Input.push({ onKey: k => { if (k === 'ok') this.interact(); else if (k === 'cancel') this.menu(); } });
            if (!this.running) { this.running = true; this.last = performance.now(); requestAnimationFrame(t => this.loop(t)); }
        },

        msg(t) { const m = $('#fieldMsg'); m.textContent = t; },

        reveal() {
            for (let dy = -3; dy <= 3; dy++) for (let dx = -3; dx <= 3; dx++) {
                if (dx * dx + dy * dy <= 11) this.seen.add(Math.round(this.px + dx) + ',' + Math.round(this.py + dy));
            }
        },

        tryMove(dx, dy) {
            const nx = this.tx + dx, ny = this.ty + dy;
            if (!this.grid[ny] || this.grid[ny][nx] === 1) return;
            this.tx = nx; this.ty = ny; this.moving = true;
        },

        async arrive() {
            const x = this.tx, y = this.ty, t = this.grid[y][x];
            this.steps++; S.playtime += 0.3;
            if (t === 3) { this.openChest(x, y); return; }
            if (t === 2) { this.paused = true; await this.bossEncounter(); return; }
            if (t === 4) { this.msg('Un cristal rosado palpita: Punto de Guardado. Pulsa Enter.'); return; }
            if (t === 5) { this.msg('La entrada del laberinto. Pulsa Enter para salir.'); return; }
            this.msg('…');
            if (this.safe > 0) { this.safe--; return; }
            this.enc++;
            if (this.enc >= this.encAt) { this.enc = 0; this.encAt = Math.floor(rand(9, 17)); this.paused = true; this.randomEncounter(); }
        },

        openChest(x, y) {
            const k = this.chests[x + ',' + y];
            this.grid[y][x] = 0;
            (S.opened[this.act] = S.opened[this.act] || []).push(x + ',' + y);
            Snd.sfx('chest');
            let txt;
            if (k === 'kp') { const v = 120 * this.act + Math.floor(rand(0, 80)); S.kp += v; txt = `¡Encontraste ${v} Fragmentos Kármicos!`; }
            else { S.items[k] = (S.items[k] || 0) + 1; txt = `¡Encontraste ${ITEMS[k].name}!`; }
            this.msg('✦ ' + txt); toast(txt, 'ok');
            FX.burst(innerWidth / 2, innerHeight / 2, '#ffd166', 30);
        },

        interact() {
            const t = this.grid[Math.round(this.py)][Math.round(this.px)];
            if (t === 4) this.savePoint();
            else if (t === 5) this.leave();
            else this.menu();
        },

        async savePoint() {
            this.paused = true;
            healAll(); ensureChars();
            Snd.sfx('heal'); flash('#ffd1ec', 380);
            await saveGame(true);
            toast('✦ Soul Gems purificadas y partida guardada', 'ok');
            this.msg('El equipo se recuperó por completo. Partida guardada.');
            this.paused = false;
        },

        async leave() {
            this.paused = true;
            if (await confirmBox('¿Salir del laberinto y volver al mapa?')) { await saveGame(true); this.stop(); Hub.show(); return; }
            this.paused = false;
        },

        menu() {
            this.paused = true;
            const h = this.handler; Input.pop(h);
            const back = () => { this.handler = Input.push(h); this.paused = false; };
            const m = openModal({ title: 'Menú', cls: 'small', html: '<div class="fm-list"></div>', onClose: () => { ctl.close(); back(); } });
            const ctl = listMenu($('.fm-list', m.body), [
                { label: 'Objetos', k: 'items' }, { label: 'Equipo', k: 'equip' }, { label: 'Estado', k: 'status' }, { label: 'Guardar', k: 'save' }, { label: 'Salir del laberinto', k: 'leave' }, { label: 'Volver', k: 'back' }
            ], {
                onSelect: async it => {
                    if (it.k === 'back') { m.close(); return; }
                    if (it.k === 'save') { await saveGame(); return; }
                    ctl.close();
                    if (it.k === 'leave') { m.el.remove(); back(); this.leave(); return; }
                    const reopen = () => Input.push(ctl.handler);
                    if (it.k === 'items') Windows.items(reopen);
                    if (it.k === 'equip') Windows.equip(reopen);
                    if (it.k === 'status') Windows.status(reopen);
                },
                onCancel: () => m.close()
            });
        },

        async randomEncounter() {
            Snd.sfx('encounter'); flash('#fff', 300);
            game.classList.add('encounter-swirl');
            await sleep(650);
            game.classList.remove('encounter-swirl');
            const a = ACTS[this.act - 1];
            const n = 1 + Math.floor(Math.random() * 3) + (this.act > 3 && Math.random() < 0.5 ? 1 : 0);
            const scale = 1 + 0.5 * (S.loop - 1);
            const short = a.boss_name.split(' // ')[0].split(' ')[0];
            const enemies = Array.from({ length: Math.min(4, n) }, (_, i) => ({
                name: `Familiar de ${short}${n > 1 ? ' ' + 'ABCD'[i] : ''}`,
                hp: Math.round(a.boss_hp * 0.13 * scale), atk: Math.round(a.boss_atk * 0.62 * scale), def: 20 + this.act * 8, spd: rand(18, 24),
                exp: 22 + this.act * 14, kp: 40 + this.act * 25, familiar: true, key: 'familiar'
            }));
            const res = await Battle.start({ act: this.act, enemies, boss: false });
            this.afterBattle(res);
        },

        async bossEncounter() {
            const a = ACTS[this.act - 1];
            Snd.stopBgm();
            await dialog(a.whispers, a.boss_name.split(' // ')[0]);
            Snd.sfx('encounter'); flash('#f43f5e', 400);
            game.classList.add('encounter-swirl'); await sleep(700); game.classList.remove('encounter-swirl');
            const scale = 1 + 0.5 * (S.loop - 1);
            const res = await Battle.start({
                act: this.act, boss: true,
                enemies: [{ name: a.boss_name.split(' // ')[0], hp: Math.round(a.boss_hp * scale), atk: Math.round(a.boss_atk * scale), def: 30 + this.act * 14, spd: 25, exp: 140 * this.act, kp: a.reward_kp, boss: true, key: 'boss' }]
            });
            if (res === 'win') {
                S.cleared = [...new Set([...S.cleared, this.act])];
                S.act = Math.max(S.act, Math.min(5, this.act + 1));
                this.grid[this.boss.y][this.boss.x] = 0;
                await api('victory', { act: this.act, act_name: a.title, witch_name: a.boss_name, turns: Battle.turns, mvp: Battle.mvp, reward_kp: a.reward_kp });
                B.chronicles.unshift({ act_name: a.title, witch_defeated: a.boss_name, turns_taken: Battle.turns, mvp_puella: Battle.mvp, reward_kp: a.reward_kp });
                await dialog([a.epitaph], 'Epitafio');
                if (this.act === 5) await dialog(['El engranaje se detiene. Tras el telón de cartón, el cielo vuelve a mostrar las estrellas.', 'Fin de Walpurgisnacht: Rising. Pero el bucle puede comenzar de nuevo con ayuda de Kyubey…'], 'Narración');
                await saveGame(true);
                this.stop();
                Hub.show();
                return;
            }
            this.afterBattle(res);
        },

        async afterBattle(res) {
            if (res === 'lose') { this.stop(); healAll(); S.kp = Math.floor(S.kp * 0.9); await saveGame(true); Hub.show(); return; }
            setScene('field', this.act);
            this.paused = false; this.safe = 3;
            this.msg(res === 'flee' ? 'Escapaste de la batalla.' : '¡Victoria! Sigue explorando.');
        },

        stop() {
            this.running = false;
            if (this.handler) { Input.pop(this.handler); this.handler = null; }
        },

        loop(t) {
            if (!this.running) return;
            const dt = Math.min(0.05, (t - this.last) / 1000); this.last = t;
            if (currentScene === 'field') {
                if (!this.paused && Input.top() === this.handler) {
                    if (!this.moving) {
                        const dir = ['up', 'down', 'left', 'right'].find(k => held.has(k));
                        if (dir) this.tryMove(...{ up: [0, -1], down: [0, 1], left: [-1, 0], right: [1, 0] }[dir]);
                    }
                    if (this.moving) {
                        const sp = 7.5 * dt;
                        const dx = this.tx - this.px, dy = this.ty - this.py, d = Math.hypot(dx, dy);
                        if (d <= sp) { this.px = this.tx; this.py = this.ty; this.moving = false; this.reveal(); this.arrive(); }
                        else { this.px += dx / d * sp; this.py += dy / d * sp; this.reveal(); }
                    }
                }
                this.draw(t / 1000);
                $('#alertFill').style.width = (this.enc / this.encAt * 100) + '%';
            }
            requestAnimationFrame(tt => this.loop(tt));
        },

        draw(time) {
            const c = this.ctx, TS = this.TS, pal = ACT_PAL[this.act - 1];
            c.fillStyle = '#05030a'; c.fillRect(0, 0, this.canvas.width, this.canvas.height);
            for (let y = 0; y < this.H; y++) for (let x = 0; x < this.W; x++) {
                if (!this.seen.has(x + ',' + y)) continue;
                const t = this.grid[y][x], px = x * TS, py = y * TS;
                if (t === 1) {
                    c.fillStyle = pal.wall; c.fillRect(px, py, TS, TS);
                    c.strokeStyle = 'rgba(255,255,255,.07)'; c.strokeRect(px + 3, py + 3, TS - 6, TS - 6);
                    c.fillStyle = 'rgba(255,255,255,.05)'; c.fillRect(px + 8, py + 8, TS - 16, 4);
                } else {
                    c.fillStyle = (x + y) % 2 ? pal.floor : pal.floor2; c.fillRect(px, py, TS, TS);
                    c.strokeStyle = 'rgba(255,255,255,.04)'; c.strokeRect(px, py, TS, TS);
                }
                const cx = px + TS / 2, cy = py + TS / 2;
                if (t === 2) { // portal del jefe
                    const r = 12 + Math.sin(time * 4) * 3;
                    const g = c.createRadialGradient(cx, cy, 2, cx, cy, TS * 0.8);
                    g.addColorStop(0, '#fff'); g.addColorStop(0.35, '#f43f5e'); g.addColorStop(1, 'rgba(244,63,94,0)');
                    c.fillStyle = g; c.beginPath(); c.arc(cx, cy, TS * 0.8, 0, 6.283); c.fill();
                    c.strokeStyle = '#ffd1ec'; c.lineWidth = 2; c.beginPath(); c.arc(cx, cy, r, 0, 6.283); c.stroke(); c.lineWidth = 1;
                } else if (t === 3) { // cofre
                    c.fillStyle = '#b45309'; c.fillRect(px + 8, py + 14, TS - 16, TS - 22);
                    c.fillStyle = '#fbbf24'; c.fillRect(px + 8, py + 14, TS - 16, 7); c.fillRect(cx - 3, py + 20, 6, 8);
                    c.fillStyle = `rgba(255,230,150,${0.35 + Math.sin(time * 5) * 0.2})`; c.beginPath(); c.arc(cx, py + 10, 4, 0, 6.283); c.fill();
                } else if (t === 4) { // punto de guardado
                    c.fillStyle = `rgba(255,107,181,${0.4 + Math.sin(time * 3) * 0.2})`; c.beginPath(); c.arc(cx, cy, 15, 0, 6.283); c.fill();
                    c.fillStyle = '#ffd1ec'; c.beginPath(); c.moveTo(cx, cy - 12); c.lineTo(cx + 8, cy); c.lineTo(cx, cy + 12); c.lineTo(cx - 8, cy); c.closePath(); c.fill();
                } else if (t === 5) {
                    c.strokeStyle = pal.glow; c.lineWidth = 2; c.strokeRect(px + 6, py + 6, TS - 12, TS - 12); c.lineWidth = 1;
                    c.fillStyle = pal.glow; c.font = 'bold 12px monospace'; c.textAlign = 'center'; c.fillText('EXIT', cx, cy + 4);
                }
            }
            // jugador
            const lead = S.party.find(id => S.chars[id].hp > 0) || S.party[0];
            const pcx = this.px * TS + TS / 2, pcy = this.py * TS + TS / 2 + Math.sin(time * 5) * 1.5;
            c.save();
            const glow = c.createRadialGradient(pcx, pcy, 2, pcx, pcy, TS * 0.9);
            glow.addColorStop(0, R[lead].color + 'cc'); glow.addColorStop(1, 'rgba(0,0,0,0)');
            c.fillStyle = glow; c.beginPath(); c.arc(pcx, pcy, TS * 0.9, 0, 6.283); c.fill();
            const img = AS.loaded['portrait_' + lead];
            c.beginPath(); c.arc(pcx, pcy, 14, 0, 6.283); c.closePath();
            c.fillStyle = R[lead].color; c.fill();
            if (img) { c.clip(); c.drawImage(img, pcx - 14, pcy - 14, 28, 28); }
            c.restore();
            c.strokeStyle = '#fff'; c.lineWidth = 2; c.beginPath(); c.arc(pcx, pcy, 14, 0, 6.283); c.stroke(); c.lineWidth = 1;
            // oscuridad alrededor
            const vg = c.createRadialGradient(pcx, pcy, TS * 2.4, pcx, pcy, TS * 6.2);
            vg.addColorStop(0, 'rgba(5,3,10,0)'); vg.addColorStop(1, 'rgba(5,3,10,0.88)');
            c.fillStyle = vg; c.fillRect(0, 0, this.canvas.width, this.canvas.height);
        }
    };

    /* ----------------------------------------------------------------------
       ESCENA: BATALLA ATB
       ---------------------------------------------------------------------- */
    const Battle = {
        active: false, allies: [], enemies: [], queue: [], busy: false, menuActor: null, boss: false, act: 1,
        turns: 0, mvp: '', resolve: null, last: 0, bossCount: 0, enraged: false, ended: false, targetCtl: null,

        start(cfg) {
            return new Promise(resolve => {
                this.resolve = resolve; this.boss = !!cfg.boss; this.act = cfg.act;
                this.queue = []; this.busy = false; this.menuActor = null; this.turns = 0; this.bossCount = 0; this.enraged = false; this.ended = false;
                ensureChars();
                this.allies = S.party.map(id => {
                    const st = stats(id), c = S.chars[id];
                    return { side: 'ally', id, name: R[id].name, color: R[id].color, hp: c.hp, maxHp: st.maxHp, mp: c.mp, maxMp: st.maxMp, atk: st.atk, def: st.def, spd: st.spd, atb: rand(15, 55), limit: c.limit || 0, dealt: 0, defending: false, shield: false, stop: 0, ready: false };
                });
                this.enemies = cfg.enemies.map((e, i) => Object.assign({ side: 'enemy', id: e.key + i, maxHp: e.hp, mp: 0, maxMp: 0, atb: rand(0, 40), stop: 0, shield: false, defending: false, limit: 0, ready: false }, e));
                this.enemies.forEach(e => { e.hp = e.maxHp; });
                setScene('battle', cfg.act);
                this.build();
                this.banner(this.boss ? `¡${this.enemies[0].name} bloquea tu camino!` : '¡Los familiares te rodean!', 1800);
                this.active = true; this.last = performance.now();
                requestAnimationFrame(t => this.loop(t));
            });
        },

        build() {
            const a = ACTS[this.act - 1];
            $('#enemyZone').innerHTML = this.enemies.map((e, i) => {
                const url = AS.url(e.boss ? 'enemy_boss_' + this.act : 'enemy_familiar_' + this.act);
                const spr = url ? `<img src="${url}" alt="">` : `<div class="emblem-spr">${B.emblems[a.boss_emblem] || ''}</div>`;
                return `<div class="unit enemy ${e.boss ? 'boss' : ''}" data-i="${i}"><div class="spr">${spr}</div><div class="ename">${esc(e.name)}</div><div class="ehp">${barHtml('hp', e.hp, e.maxHp)}</div></div>`;
            }).join('');
            $('#allyZone').innerHTML = this.allies.map((al, i) => {
                const url = AS.url('battler_' + al.id);
                return `<div class="unit ally" data-i="${i}" style="--c:${al.color}"><div class="spr">${url ? `<img src="${url}" alt="">` : `<div class="ph">${esc(al.name[0])}</div>`}</div></div>`;
            }).join('');
            this.enemies.forEach((e, i) => { e.el = $(`.unit.enemy[data-i="${i}"]`); });
            this.allies.forEach((al, i) => { al.el = $(`.unit.ally[data-i="${i}"]`); });
            $('#battleStatus').innerHTML = `<div class="status-head"><span>Nombre</span><span>HP</span><span>MP</span><span>Tiempo</span></div>` + this.allies.map((al, i) => `
                <div class="st-row" data-i="${i}"><span class="st-name" style="color:${al.color}">${esc(al.name)}</span>
                <span class="st-hp"></span><span class="st-mp"></span>
                <span class="st-atb"><div class="bar atb"><i></i></div><div class="bar limit"><i></i></div></span></div>`).join('');
            this.showEnemyList();
            this.updateStatus();
        },

        showEnemyList() {
            const left = $('#battleLeft');
            left.classList.remove('cmd');
            left.innerHTML = `<div class="win-title">Enemigos</div><ul class="enemy-list">${this.enemies.map(e => `<li class="${e.hp <= 0 ? 'dead' : ''}">${esc(e.name)}</li>`).join('')}</ul>`;
        },

        updateStatus() {
            this.allies.forEach((al, i) => {
                const row = $(`.st-row[data-i="${i}"]`); if (!row) return;
                $('.st-hp', row).innerHTML = `<b class="${al.hp <= al.maxHp * 0.25 ? 'low' : ''}">${Math.ceil(al.hp)}</b>/${al.maxHp}`;
                $('.st-mp', row).innerHTML = `${Math.ceil(al.mp)}`;
                $('.atb i', row).style.width = clamp(al.atb, 0, 100) + '%';
                $('.limit i', row).style.width = clamp(al.limit, 0, 100) + '%';
                row.classList.toggle('ready', al.ready && al.hp > 0);
                row.classList.toggle('ko', al.hp <= 0);
                row.classList.toggle('active', this.menuActor === al);
                row.classList.toggle('doppel-ready', al.limit >= 100 && al.hp > 0);
                al.el.classList.toggle('ko', al.hp <= 0);
                al.el.classList.toggle('ready', al.ready && al.hp > 0);
                al.el.classList.toggle('defending', al.defending);
            });
            this.enemies.forEach(e => { const f = $('.ehp .bar i', e.el); if (f) f.style.width = pct(e.hp, e.maxHp) + '%'; e.el.classList.toggle('ko', e.hp <= 0); });
        },

        banner(text, ms = 1400) {
            const b = $('#battleBanner'); b.textContent = text; b.classList.add('show');
            clearTimeout(this._bt); this._bt = setTimeout(() => b.classList.remove('show'), ms);
        },

        alive(side) { return (side === 'ally' ? this.allies : this.enemies).filter(u => u.hp > 0); },

        pos(u) { const r = u.el.getBoundingClientRect(); return { x: r.left + r.width / 2, y: r.top + r.height / 2, r }; },

        popup(u, text, cls = '') {
            const p = this.pos(u), layer = $('#popupLayer').getBoundingClientRect();
            const d = E(`<div class="popup ${cls}">${text}</div>`);
            d.style.left = (p.x - layer.left + rand(-14, 14)) + 'px'; d.style.top = (p.r.top - layer.top + rand(0, 20)) + 'px';
            $('#popupLayer').appendChild(d); setTimeout(() => d.remove(), 1100);
        },

        loop(t) {
            if (!this.active) return;
            const dt = Math.min(100, t - this.last); this.last = t;
            const paused = this.busy || this.ended || (this.menuActor && S.opts.wait);
            if (!paused) {
                [...this.allies, ...this.enemies].forEach(u => {
                    if (u.hp <= 0) return;
                    if (u.stop > 0) { u.stop -= dt / 1000; return; }
                    if (u.ready) return;
                    u.atb += u.spd * dt * 0.001 * (u.side === 'enemy' ? 0.85 : 1);
                    if (u.atb >= 100) {
                        u.atb = 100; u.ready = true; this.queue.push(u);
                        if (u.side === 'ally') { Snd.sfx('cursor'); u.defending = false; }
                    }
                });
            }
            this.updateStatus();
            this.process();
            requestAnimationFrame(tt => this.loop(tt));
        },

        process() {
            if (this.busy || this.ended || !this.queue.length) return;
            this.queue = this.queue.filter(u => u.hp > 0);
            const i = this.queue.findIndex(u => u.side === 'enemy' || !this.menuActor);
            if (i < 0) return;
            const u = this.queue[i];
            if (u.side === 'enemy') { this.queue.splice(i, 1); this.runEnemy(u); }
            else if (!this.menuActor) { this.queue.splice(i, 1); this.runAllyTurn(u); }
        },

        /* ---------- Turno de aliada ---------- */
        async runAllyTurn(actor) {
            this.menuActor = actor;
            Snd.sfx('confirm');
            const action = await this.chooseAction(actor);
            this.menuActor = null;
            this.showEnemyList();
            if (!action || this.ended) return;
            while (this.busy && !this.ended) await sleep(60);
            if (this.ended) return;
            this.busy = true;
            await this.perform(actor, action);
            actor.atb = 0; actor.ready = false;
            this.turns++;
            this.busy = false;
            this.afterAction();
        },

        async chooseAction(actor) {
            const left = $('#battleLeft');
            while (true) {
                if (actor.hp <= 0) return null;
                const cmd = await new Promise(res => {
                    left.classList.add('cmd');
                    const ctl = listMenu(left, [
                        { label: 'Atacar', k: 'attack' },
                        { label: 'Magia', k: 'magic' },
                        { label: '<span class="doppel-lbl">Doppel</span>', k: 'doppel', disabled: actor.limit < 100, right: Math.floor(actor.limit) + '%' },
                        { label: 'Objeto', k: 'item' },
                        { label: 'Defender', k: 'defend' },
                        { label: 'Huir', k: 'flee', disabled: this.boss }
                    ], { title: `<span style="color:${actor.color}">${esc(actor.name)}</span>`, onSelect: it => { ctl.close(); res(it.k); } });
                });
                if (cmd === 'attack') { const t = await this.pickTarget(this.alive('enemy')); if (t) return { type: 'attack', targets: t }; }
                else if (cmd === 'defend') return { type: 'defend' };
                else if (cmd === 'flee') return { type: 'flee' };
                else if (cmd === 'doppel') { const d = DOPPEL[actor.id]; const t = await this.targetFor(d.target, actor); if (t) return { type: 'doppel', targets: t }; }
                else if (cmd === 'magic') {
                    const sk = await this.pickFrom(left, SKILLS[actor.id].map(s => ({ label: s.name, right: 'MP ' + s.mp, disabled: actor.mp < s.mp, s })), it => it.s.desc, actor.name);
                    if (sk) { const t = await this.targetFor(sk.s.target, actor); if (t) return { type: 'skill', skill: sk.s, targets: t }; }
                }
                else if (cmd === 'item') {
                    const keys = Object.keys(ITEMS).filter(k => S.items[k] > 0);
                    if (!keys.length) { toast('No tienes objetos.', 'err'); continue; }
                    const it = await this.pickFrom(left, keys.map(k => ({ label: ITEMS[k].name, right: '×' + S.items[k], k })), i => ITEMS[i.k].desc, 'Objetos');
                    if (it) { const t = await this.targetFor(ITEMS[it.k].target, actor); if (t) return { type: 'item', item: it.k, targets: t }; }
                }
            }
        },

        pickFrom(container, items, desc, title) {
            return new Promise(res => {
                const ctl = listMenu(container, items, {
                    title, desc,
                    onSelect: it => { ctl.close(); res(it); },
                    onCancel: () => { ctl.close(); res(null); }
                });
            });
        },

        async targetFor(kind, actor) {
            switch (kind) {
                case 'enemy': return this.pickTarget(this.alive('enemy'));
                case 'enemies': return this.pickTarget(this.alive('enemy'), true);
                case 'ally': return this.pickTarget(this.alive('ally'));
                case 'ally_ko': { const ko = this.allies.filter(a => a.hp <= 0); if (!ko.length) { toast('Nadie ha caído.', 'err'); return null; } return this.pickTarget(ko); }
                case 'allies': return this.pickTarget(this.alive('ally'), true);
                default: return [actor];
            }
        },

        pickTarget(list, all = false) {
            return new Promise(res => {
                if (!list.length) { res(null); return; }
                let i = 0;
                const cur = $('#handCursor');
                const marks = () => {
                    list.forEach(u => u.el.classList.remove('targeted'));
                    (all ? list : [list[i]]).forEach(u => u.el.classList.add('targeted'));
                    const p = this.pos(list[i]), f = $('.battle-field').getBoundingClientRect();
                    cur.style.display = 'block';
                    cur.classList.toggle('left', list[i].side === 'ally');
                    cur.style.left = (list[i].side === 'ally' ? p.r.right - f.left - 10 : p.r.left - f.left - 44) + 'px';
                    cur.style.top = (p.y - f.top - 20) + 'px';
                    const nm = $('#battleBanner'); nm.textContent = all ? 'Todos' : list[i].name; nm.classList.add('show');
                };
                const done = (v) => {
                    Input.pop(h); cur.style.display = 'none';
                    list.forEach(u => { u.el.classList.remove('targeted'); u.el.onclick = null; });
                    $('#battleBanner').classList.remove('show');
                    res(v);
                };
                const h = {
                    onKey: k => {
                        if (k === 'left' || k === 'up') { i = (i - 1 + list.length) % list.length; Snd.sfx('cursor'); marks(); }
                        else if (k === 'right' || k === 'down') { i = (i + 1) % list.length; Snd.sfx('cursor'); marks(); }
                        else if (k === 'ok') { Snd.sfx('confirm'); done(all ? list : [list[i]]); }
                        else if (k === 'cancel') { Snd.sfx('cancel'); done(null); }
                    }
                };
                list.forEach((u, n) => { u.el.onclick = () => { i = n; Snd.sfx('confirm'); done(all ? list : [list[n]]); }; });
                Input.push(h); marks();
            });
        },

        /* ---------- Ejecución de acciones ---------- */
        calc(atk, mult, def, isEnemy) {
            let v = atk * mult * (0.9 + Math.random() * 0.2) * (isEnemy ? 2.1 : 1.0) - def * 0.5;
            v = Math.max(v, atk * mult * 0.15);
            const crit = Math.random() < 0.08;
            if (crit) v *= 1.5;
            return { v: Math.max(1, Math.round(v)), crit };
        },

        async hurt(target, amount, crit, source) {
            if (target.shield && target.side === 'ally') { amount = Math.round(amount * 0.4); target.shield = false; }
            if (target.defending) amount = Math.round(amount * 0.5);
            target.hp = Math.max(0, target.hp - amount);
            this.popup(target, (crit ? '✦' : '') + amount, crit ? 'crit' : 'dmg');
            target.el.classList.add('hit'); setTimeout(() => target.el.classList.remove('hit'), 350);
            const p = this.pos(target); FX.burst(p.x, p.y, target.side === 'enemy' ? '#ffd1ec' : '#fb7185', 14);
            if (source && source.side === 'ally') { source.dealt += amount; source.limit = Math.min(100, source.limit + 4); }
            if (target.side === 'ally') target.limit = Math.min(100, target.limit + amount / target.maxHp * 140);
            if (target.hp <= 0) {
                Snd.sfx('ko');
                target.ready = false; target.atb = 0;
                this.queue = this.queue.filter(u => u !== target);
                if (target === this.menuActor) { this.menuActor = null; }
                await sleep(250);
            }
        },

        heal(target, amount) {
            if (target.hp <= 0) return;
            target.hp = Math.min(target.maxHp, target.hp + amount);
            this.popup(target, '+' + amount, 'heal');
            const p = this.pos(target); FX.burst(p.x, p.y, '#86efac', 12);
        },

        async lunge(u) {
            const cls = u.side === 'ally' ? 'lunge-a' : 'lunge-e';
            u.el.classList.add(cls); await sleep(260); u.el.classList.remove(cls);
        },

        async perform(actor, a) {
            const foesAlive = () => this.alive('enemy');
            const retarget = (list) => list.map(t => t.hp > 0 ? t : foesAlive()[0]).filter(Boolean);
            switch (a.type) {
                case 'attack': {
                    const t = retarget(a.targets)[0]; if (!t) return;
                    this.banner(`${actor.name} ataca`, 900);
                    await this.lunge(actor); Snd.sfx('hit');
                    const d = this.calc(actor.atk, 1, t.def, false);
                    await this.hurt(t, d.v, d.crit, actor);
                    await sleep(380); break;
                }
                case 'defend':
                    actor.defending = true; this.popup(actor, 'Defensa', 'info'); this.banner(`${actor.name} se protege`, 900); Snd.sfx('confirm'); await sleep(450); break;
                case 'flee':
                    if (Math.random() < 0.7) { this.banner('¡Escapaste!', 900); await sleep(700); this.finish('flee'); }
                    else { this.banner('¡No pudiste huir!', 1000); await sleep(800); }
                    break;
                case 'item': {
                    const k = a.item; if (!(S.items[k] > 0)) return;
                    S.items[k]--; this.banner(`${actor.name} usa ${ITEMS[k].name}`, 1100); Snd.sfx('heal');
                    a.targets.forEach(t => {
                        if (k === 'potion') this.heal(t, 450);
                        else if (k === 'ether') { t.mp = Math.min(t.maxMp, t.mp + 45); this.popup(t, '+45 MP', 'mp'); }
                        else if (k === 'phoenix') { t.hp = Math.round(t.maxHp * 0.4); t.atb = 0; t.ready = false; this.popup(t, 'REVIVE', 'heal'); }
                        else if (k === 'seed') { this.heal(t, Math.round(t.maxHp * 0.35)); t.mp = Math.min(t.maxMp, t.mp + 40); }
                    });
                    await sleep(700); break;
                }
                case 'skill': {
                    const s = a.skill; actor.mp -= s.mp;
                    this.banner(`${actor.name}: ${s.name}`, 1300); actor.el.classList.add('cast'); Snd.sfx(s.type === 'dmg' ? 'magic' : 'heal');
                    await sleep(420); actor.el.classList.remove('cast');
                    if (s.type === 'dmg') {
                        for (const t0 of retarget(a.targets)) {
                            if (t0.hp <= 0) continue;
                            const p = this.pos(t0); FX.burst(p.x, p.y, s.fx, 30);
                            const d = this.calc(actor.atk, s.mult, t0.def, false);
                            Snd.sfx('hit'); await this.hurt(t0, d.v, d.crit, actor);
                            if (s.drain) this.heal(actor, Math.round(d.v * s.drain));
                            await sleep(160);
                        }
                        if (s.selfHeal) this.heal(actor, Math.round(actor.maxHp * s.selfHeal));
                    } else if (s.type === 'heal') {
                        a.targets.forEach(t => { if (t.hp > 0) this.heal(t, Math.round(t.maxHp * s.pct)); });
                    } else if (s.type === 'shield') {
                        a.targets.forEach(t => { if (t.hp > 0) { t.shield = true; this.popup(t, 'Escudo', 'info'); } });
                    } else if (s.type === 'stop') {
                        this.alive('enemy').forEach(e => { e.stop = s.secs; e.atb = Math.min(e.atb, 40); this.popup(e, 'STOP', 'info'); });
                    } else if (s.type === 'mp') {
                        a.targets.forEach(t => { if (t.hp > 0) { t.mp = Math.min(t.maxMp, t.mp + s.amount); this.popup(t, '+' + s.amount + ' MP', 'mp'); } });
                    }
                    await sleep(500); break;
                }
                case 'doppel': {
                    const d = DOPPEL[actor.id]; actor.limit = 0;
                    Snd.sfx('doppel'); flash(d.fx, 520); game.classList.add('doppel-fx');
                    this.banner(`¡DOPPEL!  ${d.name}`, 2200);
                    actor.el.classList.add('cast'); await sleep(950); actor.el.classList.remove('cast');
                    for (const t0 of retarget(a.targets)) {
                        if (t0.hp <= 0) continue;
                        const p = this.pos(t0); FX.burst(p.x, p.y, d.fx, 60);
                        const dm = this.calc(actor.atk, d.mult, t0.def, false);
                        Snd.sfx('hit'); await this.hurt(t0, Math.round(dm.v * 1.0), true, actor);
                        if (d.drain) this.heal(actor, Math.round(dm.v * d.drain));
                        await sleep(220);
                    }
                    if (d.healAll) this.alive('ally').forEach(t => this.heal(t, Math.round(t.maxHp * d.healAll)));
                    if (d.shieldAll) this.alive('ally').forEach(t => { t.shield = true; });
                    game.classList.remove('doppel-fx');
                    await sleep(500); break;
                }
                default: break;
            }
        },

        /* ---------- Turno enemigo ---------- */
        async runEnemy(e) {
            if (e.hp <= 0 || this.ended) return;
            this.busy = true;
            e.defending = false;
            if (e.boss && !this.enraged && e.hp < e.maxHp * 0.5) {
                this.enraged = true; e.atk = Math.round(e.atk * 1.25);
                this.banner(`¡${e.name} se enfurece!`, 1800); flash('#f43f5e', 400); Snd.sfx('doppel');
                e.el.classList.add('cast'); await sleep(900); e.el.classList.remove('cast');
            }
            const targets = this.alive('ally');
            if (!targets.length) { this.busy = false; return; }
            e.count = (e.count || 0) + 1;
            if (e.boss && e.count % 4 === 0) {
                this.banner(`${e.name}: Marea de Desesperación`, 1600); Snd.sfx('magic');
                e.el.classList.add('cast'); await sleep(650); e.el.classList.remove('cast');
                for (const t of targets) { const d = this.calc(e.atk, 0.7, t.def, true); await this.hurt(t, d.v, false, e); }
            } else {
                const t = Math.random() < 0.4 ? targets.reduce((a, b) => b.hp < a.hp ? b : a) : targets[Math.floor(Math.random() * targets.length)];
                this.banner(`${e.name} ataca a ${t.name}`, 1000);
                await this.lunge(e); Snd.sfx('hit');
                const d = this.calc(e.atk, 1, t.def, true);
                await this.hurt(t, d.v, d.crit, e);
            }
            e.atb = 0; e.ready = false;
            await sleep(350);
            this.busy = false;
            this.afterAction();
        },

        afterAction() {
            if (this.ended) return;
            if (!this.alive('enemy').length) { this.finish('win'); }
            else if (!this.alive('ally').length) { this.finish('lose'); }
            else if (this.menuActor && this.menuActor.hp <= 0) { this.menuActor = null; }
        },

        /* ---------- Fin de batalla ---------- */
        async finish(result) {
            if (this.ended) return;
            this.ended = true;
            this.menuActor = null;
            $('#handCursor').style.display = 'none';
            // Sincroniza HP/MP/Límite con el estado persistente
            this.allies.forEach(al => {
                const c = S.chars[al.id];
                c.hp = al.hp <= 0 ? Math.max(1, Math.round(al.maxHp * 0.25)) : Math.ceil(al.hp);
                c.mp = Math.ceil(al.mp); c.limit = Math.floor(al.limit);
            });
            const best = this.allies.reduce((a, b) => b.dealt > a.dealt ? b : a);
            this.mvp = best.name;
            if (result === 'win') {
                Snd.stopBgm(); Snd.playBgm('victory');
                this.banner('¡VICTORIA!', 3000);
                await sleep(900);
                const exp = this.enemies.reduce((s, e) => s + e.exp, 0), kp = this.enemies.reduce((s, e) => s + e.kp, 0);
                const drops = [];
                const roll = (k, p) => { if (Math.random() < p) { S.items[k] = (S.items[k] || 0) + 1; drops.push(ITEMS[k].name); } };
                roll('potion', 0.5); roll('ether', 0.3); roll('seed', this.boss ? 1 : 0.2);
                S.kp += kp; S.exp += exp;
                const ups = [];
                while (S.exp >= expNeed(S.level) && S.level < 99) { S.exp -= expNeed(S.level); S.level++; ups.push(S.level); }
                ensureChars();
                await new Promise(r => {
                    const h = { onKey: k => { if (k === 'ok' || k === 'cancel') { Snd.sfx('confirm'); Input.pop(h); m.close(); r(); } } };
                    const m = openModal({
                        title: '<i class="fas fa-trophy"></i> ¡Victoria!', cls: 'victory small',
                        html: `<div class="vic-grid"><div>EXP</div><b>+${exp}</b><div>Fragmentos</div><b>+${fmt(kp)} KP</b><div>MVP</div><b>${esc(this.mvp)}</b>
                            ${drops.length ? `<div>Botín</div><b>${drops.map(esc).join(', ')}</b>` : ''}</div>
                            ${ups.length ? `<div class="levelup">¡El escuadrón sube a Nv. ${ups[ups.length - 1]}!</div>` : ''}
                            <div class="vic-next">Siguiente nivel: ${S.exp}/${expNeed(S.level)} EXP</div><div class="dim center">Pulsa Enter</div>`
                    });
                    Input.push(h);
                    if (ups.length) { setTimeout(() => Snd.sfx('levelup'), 300); FX.burst(innerWidth / 2, innerHeight / 2, '#ffd166', 60); }
                    m.el.addEventListener('click', () => h.onKey('ok'));
                });
            } else if (result === 'lose') {
                Snd.stopBgm(); Snd.sfx('ko');
                this.banner('Las Soul Gems se enturbian…', 3000);
                await sleep(1500);
                game.classList.add('gameover');
                await dialog(['Las Soul Gems se han enturbiado por completo…', 'Pero el Escudo de Homura gira una vez más. Regresas al último refugio.'], 'Fin del combate');
                game.classList.remove('gameover');
            } else {
                await sleep(300);
            }
            this.active = false;
            const r = this.resolve; this.resolve = null;
            r(result);
        }
    };

    /* ----------------------------------------------------------------------
       CONTROLES GLOBALES Y ARRANQUE
       ---------------------------------------------------------------------- */
    $('#btnMute').addEventListener('click', () => {
        Snd.unlock(); Snd.setMuted(!Snd.muted);
        $('#btnMute i').className = Snd.muted ? 'fas fa-volume-xmark' : 'fas fa-volume-high';
    });
    $('#btnFull').addEventListener('click', () => {
        if (!document.fullscreenElement) document.documentElement.requestFullscreen().catch(() => {});
        else document.exitFullscreen();
    });
    $('#fieldMenuBtn').addEventListener('click', () => { if (Field.handler && Input.top() === Field.handler) Field.menu(); });
    $$('#dpad button').forEach(b => {
        const dir = b.dataset.dir;
        const down = e => { e.preventDefault(); Snd.unlock(); if (dir === 'act') { const h = Input.top(); if (h && h.onKey) h.onKey('ok'); } else held.add(dir); };
        const up = () => { if (dir !== 'act') held.delete(dir); };
        b.addEventListener('pointerdown', down);
        ['pointerup', 'pointerleave', 'pointercancel'].forEach(ev => b.addEventListener(ev, up));
    });
    setInterval(() => { if (S && currentScene === 'hub') { S.playtime += 1; } }, 1000);
    window.addEventListener('beforeunload', () => { if (S && S.hasSave) { try { const p = JSON.parse(JSON.stringify(S)); delete p.hasSave; localStorage.setItem('madoka_rpg_state', JSON.stringify(p)); } catch (e) { /* ok */ } } });

    if (/[?&]debug=1/.test(location.search)) { window.__RPG = { Battle, Field, Hub, Title, Windows, Input, get S() { return S; }, AS }; }

    boot();
})();
