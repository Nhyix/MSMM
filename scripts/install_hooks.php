<?php
/**
 * Instalador del hook de pre-commit de Git
 * Uso: php scripts/install_hooks.php
 */

$gitHooksDir = __DIR__ . '/../.git/hooks';
$sourceHook = __DIR__ . '/git-hooks/pre-commit';
$destHook = $gitHooksDir . '/pre-commit';

if (!is_dir($gitHooksDir)) {
    echo "⚠️ Advertencia: No se encontró la carpeta .git/hooks. Asegúrate de ejecutar 'git init' primero.\n";
    exit(1);
}

copy($sourceHook, $destHook);
if (PHP_OS_FAMILY !== 'Windows') {
    chmod($destHook, 0755);
}

echo "✅ Hook de Git instalado en .git/hooks/pre-commit. ¡Ahora cada commit recalculará el progreso automáticamente!\n";
