<?php
/**
 * ==============================================================================
 * CONTROLADOR PRINCIPAL DEL CÓDICE (CASCARÓN)
 * ==============================================================================
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CharacterModel;

class CharacterController extends BaseController {
    public function __construct() {
        // TODO [FASE 3]: Verificar sesión activa y redirigir a login si no existe
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Listado principal (Chicas Mágicas / Brujas)
     */
    public function index(): void {
        $realm = $_GET['realm'] ?? 'puella_magi';
        // TODO [FASE 3 & 4]: Obtener personajes del modelo según el reino activo
        $this->render('characters/index', [
            'realm' => $realm,
            'characters' => []
        ]);
    }

    /**
     * Formulario de nuevo contrato
     */
    public function create(): void {
        // TODO [FASE 4]: Renderizar formulario de creación
        $this->render('characters/create');
    }

    /**
     * Guardar nuevo personaje
     */
    public function store(): void {
        // TODO [FASE 2]: Validar y guardar en la base de datos
        header('Location: index.php?action=index');
        exit;
    }

    /**
     * Vista de detalle de un personaje
     */
    public function show(): void {
        $id = (int)($_GET['id'] ?? 0);
        // TODO [FASE 4]: Cargar perfil del personaje
        $this->render('characters/show', ['id' => $id]);
    }

    /**
     * Formulario de edición
     */
    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        // TODO [FASE 2]: Cargar formulario de edición
        $this->render('characters/edit', ['id' => $id]);
    }

    /**
     * Actualizar personaje
     */
    public function update(): void {
        // TODO [FASE 2]: Actualizar registro en la base de datos
        header('Location: index.php?action=index');
        exit;
    }

    /**
     * Eliminar personaje
     */
    public function delete(): void {
        // TODO [FASE 2]: Eliminar registro de la base de datos
        header('Location: index.php?action=index');
        exit;
    }

    /**
     * Vista especial de Walpurgisnacht
     */
    public function walpurgis(): void {
        // TODO [FASE 4]: Mostrar la tormenta de Walpurgisnacht
        $this->render('characters/walpurgis');
    }
}
