#!/usr/bin/env node
/**
 * ==============================================================================
 * MAHOU SHOUJO MADOKA MAGICA // SUITE
 * Monitor Dinámico de Progreso y Generador de Dashboard de GitHub
 * ==============================================================================
 * Escanea los checkboxes (- [ ] y - [x]) organizados por fases en README.md,
 * calcula porcentajes exactos globales y por módulo, y actualiza el HUD visual
 * y los badges del repositorio.
 */

const fs = require('fs');
const path = require('path');

const README_PATH = path.join(__dirname, '..', 'README.md');

if (!fs.existsSync(README_PATH)) {
    console.error('❌ Error: No se encontró el archivo README.md');
    process.exit(1);
}

const content = fs.readFileSync(README_PATH, 'utf-8');

// Fases a monitorear en la matriz de tareas
const PHASES = [
    { id: 'fase-1', name: 'Fase 1: Arquitectura Base & Modelado SQL', icon: '🏛️', tag: 'CORE-SQL' },
    { id: 'fase-2', name: 'Fase 2: Motor MVC PHP & Rutas Seguras', icon: '⚡', tag: 'BACKEND' },
    { id: 'fase-3', name: 'Fase 3: Autenticación, Roles & Paletas Dinámicas', icon: '🎭', tag: 'ROLES-THEME' },
    { id: 'fase-4', name: 'Fase 4: Frontend Gótico, SVG & Animaciones Paper-Cutout', icon: '🌸', tag: 'UI-PAPER' },
    { id: 'fase-5', name: 'Fase 5: Motor de Audio Procedural (Web Audio API)', icon: '🎵', tag: 'AUDIO-SYNTH' },
    { id: 'fase-6', name: 'Fase 6: Motor JRPG Estilo Final Fantasy (ATB & Field)', icon: '⚔️', tag: 'JRPG-ATB' },
    { id: 'fase-7', name: 'Fase 7: Gestor de Assets & Carga Dinámica', icon: '📦', tag: 'ASSETS-MGR' },
    { id: 'fase-8', name: 'Fase 8: QA, Seguridad, Documentación & Despliegue', icon: '🛡️', tag: 'QA-DEPLOY' },
];

function renderProgressBar(percentage, length = 20) {
    const filledLength = Math.round((percentage / 100) * length);
    const emptyLength = Math.max(0, length - filledLength);
    return '█'.repeat(filledLength) + '░'.repeat(emptyLength);
}

function getStatusBadge(pct) {
    if (pct === 100) return '🟢 **Completado**';
    if (pct >= 75) return '🔵 **Avanzado**';
    if (pct >= 40) return '🟡 **En Progreso**';
    if (pct > 0) return '🟠 **Iniciando**';
    return '⚪ **Pendiente**';
}

function getShieldColor(pct) {
    if (pct >= 90) return '22c55e'; // verde
    if (pct >= 60) return '3b82f6'; // azul
    if (pct >= 40) return 'f59e0b'; // ambar
    if (pct > 0) return 'ff4081';  // madoka pink
    return '6b7280'; // gris
}

// Extraer tareas por sección
const lines = content.split(/\r?\n/);
let currentPhase = null;
const stats = {};
PHASES.forEach(p => {
    stats[p.id] = { name: p.name, icon: p.icon, tag: p.tag, total: 0, completed: 0 };
});

let inTaskSection = false;

lines.forEach(line => {
    // Detectar encabezado de fase por número (Fase 1, Fase 2, etc.)
    for (let i = 0; i < PHASES.length; i++) {
        const num = i + 1;
        if (new RegExp(`^#{2,4}\\s+Fase\\s+${num}[:\\s]`, 'i').test(line)) {
            currentPhase = PHASES[i].id;
            inTaskSection = true;
            break;
        }
    }

    if (inTaskSection && /^##\s+[^F]/.test(line) && !line.includes('Fase')) {
        inTaskSection = false;
        currentPhase = null;
    }

    if (currentPhase && stats[currentPhase]) {
        if (/^\s*-\s*\[x\]/i.test(line)) {
            stats[currentPhase].total += 1;
            stats[currentPhase].completed += 1;
        } else if (/^\s*-\s*\[\s*\]/i.test(line)) {
            stats[currentPhase].total += 1;
        }
    }
});

let totalTasks = 0;
let totalCompleted = 0;

PHASES.forEach(p => {
    totalTasks += stats[p.id].total;
    totalCompleted += stats[p.id].completed;
});

const globalPct = totalTasks > 0 ? ((totalCompleted / totalTasks) * 100).toFixed(1) : '0.0';
const globalColor = getShieldColor(parseFloat(globalPct));
const globalBar = renderProgressBar(parseFloat(globalPct), 24);

console.log('----------------------------------------------------');
console.log(`📊 MONITOREO DE PROGRESO // MADOKA MAGICA SUITE`);
console.log('----------------------------------------------------');
console.log(`Tareas Totales:      ${totalTasks}`);
console.log(`Tareas Completadas:  ${totalCompleted}`);
console.log(`Tareas Pendientes:   ${totalTasks - totalCompleted}`);
console.log(`Progreso Global:     ${globalPct}% [${globalBar}]`);
console.log('----------------------------------------------------');

PHASES.forEach(p => {
    const s = stats[p.id];
    const pct = s.total > 0 ? ((s.completed / s.total) * 100).toFixed(0) : 0;
    console.log(`${p.icon} ${s.name.padEnd(52)} : ${String(s.completed).padStart(2)}/${String(s.total).padStart(2)} (${String(pct).padStart(3)}%) [${renderProgressBar(pct, 12)}]`);
});

// Generar bloque Markdown para el HUD
const dateStr = new Date().toISOString().replace('T', ' ').slice(0, 19) + ' UTC';

let dashboardMarkdown = `<!-- PROGRESS_DASHBOARD_START -->
<div align="center">

[![Progreso Global](https://img.shields.io/badge/PROGRESO_GLOBAL-${globalPct}%25-${globalColor}?style=for-the-badge&logo=target&logoColor=white)](#-matriz-maestra-de-tareas-to-do)
[![Tareas Completadas](https://img.shields.io/badge/TAREAS_COMPLETADAS-${totalCompleted}%2F${totalTasks}-0ea5e9?style=for-the-badge&logo=checkmarx&logoColor=white)](#-matriz-maestra-de-tareas-to-do)
[![Arquitectura](https://img.shields.io/badge/ARQUITECTURA-MVC_PHP_8_%2B_ES6_%2B_ATB-9333ea?style=for-the-badge&logo=php&logoColor=white)](#)
[![Última Sincronización](https://img.shields.io/badge/SINCRONIZADO-${encodeURIComponent(dateStr.replace(/-/g, '--'))}-ec4899?style=for-the-badge&logo=githubactions&logoColor=white)](#)

### 📈 Visualizador de Avance en Tiempo Real

\`\`\`text
Progreso General: [${globalBar}] ${globalPct}% (${totalCompleted}/${totalTasks} Hitos)
Estado Actual:   ${parseFloat(globalPct) === 100 ? '✨ PROYECTO COMPLETADO AL 100% ✨' : '🚀 DESARROLLO EN CURSO Y MONITOREADO AUTOMÁTICAMENTE'}
\`\`\`

</div>

#### 📊 Avance Desglosado por Módulos y Épicas

| Módulo / Épica | Tag | Hitos | Progreso Visual | % | Estado |
| :--- | :---: | :---: | :--- | :---: | :---: |
`;

PHASES.forEach(p => {
    const s = stats[p.id];
    const pct = s.total > 0 ? ((s.completed / s.total) * 100).toFixed(0) : 0;
    const bar = renderProgressBar(pct, 16);
    const badge = getStatusBadge(Number(pct));
    dashboardMarkdown += `| ${p.icon} **${p.name.replace(/^Fase \d+: /, '')}** | \`${p.tag}\` | **${s.completed}/${s.total}** | \`${bar}\` | **${pct}%** | ${badge} |\n`;
});

dashboardMarkdown += `\n> 🤖 **Detección Automática Activa**: Este dashboard se recalcula automáticamente en cada commit mediante el hook local de Git y la GitHub Action \`.github/workflows/progress-tracker.yml\` al marcar casillas \`- [x]\` en la sección de tareas.
<!-- PROGRESS_DASHBOARD_END -->`;

// Reemplazar sección en el README
const startTag = '<!-- PROGRESS_DASHBOARD_START -->';
const endTag = '<!-- PROGRESS_DASHBOARD_END -->';

let newContent;
if (content.includes(startTag) && content.includes(endTag)) {
    const before = content.substring(0, content.indexOf(startTag));
    const after = content.substring(content.indexOf(endTag) + endTag.length);
    newContent = before + dashboardMarkdown + after;
} else {
    // Si no existen las etiquetas, inyectar debajo del encabezado principal
    console.log('ℹ️ Etiquetas no encontradas, insertando dashboard al inicio...');
    newContent = content + '\n\n' + dashboardMarkdown;
}

fs.writeFileSync(README_PATH, newContent, 'utf-8');
console.log('✅ README.md actualizado exitosamente con el progreso dinámico.');
