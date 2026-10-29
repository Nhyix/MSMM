<?php
/**
 * ==============================================================================
 * CONTROLADOR PRINCIPAL DEL MOTOR JRPG (CASCARÓN)
 * ==============================================================================
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Config\RpgAssets;
use App\Config\RpgDatabase;

class RpgController {
    /**
     * Carga la vista principal del juego con los datos de arranque
     */
    public function index(): void {
        $bootData = [
            'acts' => [
                ['act' => 1, 'title' => 'Acto I: Laberinto de las Rosas', 'labyrinth' => 'Barrera de Gertrud'],
                ['act' => 2, 'title' => 'Acto II: Laberinto de Dulces', 'labyrinth' => 'Barrera de Charlotte'],
                ['act' => 3, 'title' => 'Acto III: Laberinto de Sombras', 'labyrinth' => 'Barrera de Kirsten'],
                ['act' => 4, 'title' => 'Acto IV: Catedral de Cristal', 'labyrinth' => 'Barrera de Elsa Maria'],
                ['act' => 5, 'title' => 'Acto V: Océano de Concierto', 'labyrinth' => 'Barrera de Oktavia'],
                ['act' => 6, 'title' => 'Acto VI: Noche de Walpurgis', 'labyrinth' => 'La Bruja del Apocalipsis']
            ],
            'slots' => (new RpgAssets())->scanSlots()
        ];

        require __DIR__ . '/../views/rpg_main.php';
    }

    /**
     * Endpoint API para sincronización de partida y gestión de assets
     */
    public function api(): void {
        header('Content-Type: application/json; charset=utf-8');
        $op = $_GET['op'] ?? '';

        switch ($op) {
            case 'assets':
                $assets = new RpgAssets();
                echo json_encode(['ok' => true, 'slots' => $assets->scanSlots()]);
                break;
            default:
                echo json_encode(['ok' => false, 'message' => 'Operación no soportada en el cascarón.']);
                break;
        }
        exit;
    }
}
