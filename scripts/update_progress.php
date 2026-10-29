<?php
/**
 * ==============================================================================
 * MAHOU SHOUJO MADOKA MAGICA // SUITE
 * Monitor Dinámico de Progreso (Versión PHP Nativa para XAMPP)
 * ==============================================================================
 * Ejecución: php scripts/update_progress.php
 */

declare(strict_types=1);

$readmePath = __DIR__ . '/../README.md';
if (!file_exists($readmePath)) {
    fwrite(STDERR, "❌ Error: No se encontró el archivo README.md\n");
    exit(1);
}

$content = file_get_contents($readmePath);

$phases = [
    ['id' => 'fase-1', 'name' => 'Fase 1: Arquitectura Base & Modelado SQL', 'icon' => '🏛️', 'tag' => 'CORE-SQL'],
    ['id' => 'fase-2', 'name' => 'Fase 2: Motor MVC PHP & Rutas Seguras', 'icon' => '⚡', 'tag' => 'BACKEND'],
    ['id' => 'fase-3', 'name' => 'Fase 3: Autenticación, Roles & Paletas Dinámicas', 'icon' => '🎭', 'tag' => 'ROLES-THEME'],
    ['id' => 'fase-4', 'name' => 'Fase 4: Frontend Gótico, SVG & Animaciones Paper-Cutout', 'icon' => '🌸', 'tag' => 'UI-PAPER'],
    ['id' => 'fase-5', 'name' => 'Fase 5: Motor de Audio Procedural (Web Audio API)', 'icon' => '🎵', 'tag' => 'AUDIO-SYNTH'],
    ['id' => 'fase-6', 'name' => 'Fase 6: Motor JRPG Estilo Final Fantasy (ATB & Field)', 'icon' => '⚔️', 'tag' => 'JRPG-ATB'],
    ['id' => 'fase-7', 'name' => 'Fase 7: Gestor de Assets & Carga Dinámica', 'icon' => '📦', 'tag' => 'ASSETS-MGR'],
    ['id' => 'fase-8', 'name' => 'Fase 8: QA, Seguridad, Documentación & Despliegue', 'icon' => '🛡️', 'tag' => 'QA-DEPLOY'],
];

function renderBar(float $pct, int $len = 20): string {
    $filled = (int)round(($pct / 100) * $len);
    $empty = max(0, $len - $filled);
    return str_repeat('█', $filled) . str_repeat('░', $empty);
}

function getBadge(float $pct): string {
    if ($pct >= 100) return '🟢 **Completado**';
    if ($pct >= 75) return '🔵 **Avanzado**';
    if ($pct >= 40) return '🟡 **En Progreso**';
    if ($pct > 0) return '🟠 **Iniciando**';
    return '⚪ **Pendiente**';
}

function getShield(float $pct): string {
    if ($pct >= 90) return '22c55e';
    if ($pct >= 60) return '3b82f6';
    if ($pct >= 40) return 'f59e0b';
    if ($pct > 0) return 'ff4081';
    return '6b7280';
}

$lines = explode("\n", str_replace("\r", "", $content));
$stats = [];
foreach ($phases as $p) {
    $stats[$p['id']] = [
        'name' => $p['name'],
        'icon' => $p['icon'],
        'tag' => $p['tag'],
        'total' => 0,
        'completed' => 0
    ];
}

$currentPhase = null;
$inTaskSection = false;

foreach ($lines as $line) {
    for ($i = 0; $i < count($phases); $i++) {
        $num = $i + 1;
        if (preg_match('/^#{2,4}\s+Fase\s+' . $num . '[:\s]/i', $line)) {
            $currentPhase = $phases[$i]['id'];
            $inTaskSection = true;
            break;
        }
    }

    if ($inTaskSection && str_starts_with($line, '## ') && !str_contains($line, 'Fase')) {
        $inTaskSection = false;
        $currentPhase = null;
    }

    if ($currentPhase && isset($stats[$currentPhase])) {
        if (preg_match('/^\s*-\s*\[x\]/i', $line)) {
            $stats[$currentPhase]['total']++;
            $stats[$currentPhase]['completed']++;
        } elseif (preg_match('/^\s*-\s*\[\s*\]/i', $line)) {
            $stats[$currentPhase]['total']++;
        }
    }
}

$totTasks = 0;
$totCompleted = 0;
foreach ($phases as $p) {
    $totTasks += $stats[$p['id']]['total'];
    $totCompleted += $stats[$p['id']]['completed'];
}

$globalPct = $totTasks > 0 ? round(($totCompleted / $totTasks) * 100, 1) : 0.0;
$globalColor = getShield((float)$globalPct);
$globalBar = renderBar((float)$globalPct, 24);

$dateStr = gmdate('Y-m-d H:i:s') . ' UTC';

$dash = "<!-- PROGRESS_DASHBOARD_START -->\n<div align=\"center\">\n\n";
$dash .= "[![Progreso Global](https://img.shields.io/badge/PROGRESO_GLOBAL-{$globalPct}%25-{$globalColor}?style=for-the-badge&logo=target&logoColor=white)](#-matriz-maestra-de-tareas-to-do)\n";
$dash .= "[![Tareas Completadas](https://img.shields.io/badge/TAREAS_COMPLETADAS-{$totCompleted}%2F{$totTasks}-0ea5e9?style=for-the-badge&logo=checkmarx&logoColor=white)](#-matriz-maestra-de-tareas-to-do)\n";
$dash .= "[![Arquitectura](https://img.shields.io/badge/ARQUITECTURA-MVC_PHP_8_%2B_ES6_%2B_ATB-9333ea?style=for-the-badge&logo=php&logoColor=white)](#)\n";
$encDate = urlencode(str_replace('-', '--', $dateStr));
$dash .= "[![Última Sincronización](https://img.shields.io/badge/SINCRONIZADO-{$encDate}-ec4899?style=for-the-badge&logo=githubactions&logoColor=white)](#)\n\n";
$dash .= "### 📈 Visualizador de Avance en Tiempo Real\n\n```text\n";
$statusMsg = ($globalPct >= 100.0) ? '✨ PROYECTO COMPLETADO AL 100% ✨' : '🚀 DESARROLLO EN CURSO Y MONITOREADO AUTOMÁTICAMENTE';
$dash .= "Progreso General: [{$globalBar}] {$globalPct}% ({$totCompleted}/{$totTasks} Hitos)\n";
$dash .= "Estado Actual:   {$statusMsg}\n```\n\n</div>\n\n";
$dash .= "#### 📊 Avance Desglosado por Módulos y Épicas\n\n";
$dash .= "| Módulo / Épica | Tag | Hitos | Progreso Visual | % | Estado |\n";
$dash .= "| :--- | :---: | :---: | :--- | :---: | :---: |\n";

foreach ($phases as $p) {
    $s = $stats[$p['id']];
    $pct = $s['total'] > 0 ? (int)round(($s['completed'] / $s['total']) * 100) : 0;
    $bar = renderBar((float)$pct, 16);
    $badge = getBadge((float)$pct);
    $cleanName = preg_replace('/^Fase \d+: /', '', $p['name']);
    $dash .= "| {$p['icon']} **{$cleanName}** | `{$p['tag']}` | **{$s['completed']}/{$s['total']}** | `{$bar}` | **{$pct}%** | {$badge} |\n";
}

$dash .= "\n> 🤖 **Detección Automática Activa**: Este dashboard se recalcula automáticamente en cada commit mediante el hook local de Git y la GitHub Action `.github/workflows/progress-tracker.yml` al marcar casillas `- [x]` en la sección de tareas.\n<!-- PROGRESS_DASHBOARD_END -->";

$startTag = '<!-- PROGRESS_DASHBOARD_START -->';
$endTag = '<!-- PROGRESS_DASHBOARD_END -->';

if (str_contains($content, $startTag) && str_contains($content, $endTag)) {
    $before = substr($content, 0, strpos($content, $startTag));
    $after = substr($content, strpos($content, $endTag) + strlen($endTag));
    $newContent = $before . $dash . $after;
} else {
    $newContent = $content . "\n\n" . $dash;
}

file_put_contents($readmePath, $newContent);
echo "✅ README.md actualizado exitosamente con PHP.\n";
