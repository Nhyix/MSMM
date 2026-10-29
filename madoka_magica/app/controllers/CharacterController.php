<?php
namespace App\Controllers;

use App\Models\Character;
use App\Models\CharacterModel;
use App\Config\Config;
use App\Config\Database;
use Exception;

/**
 * Controlador de Chicas Mágicas y Laberinto de las Brujas
 * Todas las acciones requieren sesión autenticada activa.
 */
class CharacterController extends BaseController {
    private CharacterModel $model;

    public function __construct() {
        parent::__construct();
        // Verificar sesión antes de permitir cualquier acción
        $this->requireAuth();
        $this->model = new CharacterModel();
    }

    /**
     * SECCIÓN 1: Santuario de las Chicas Mágicas (Puella Magi)
     */
    public function index(): void {
        $realm = ($_GET['realm'] ?? '') === 'witch' ? 'witch' : 'puella_magi';
        $_SESSION['active_realm'] = $realm;

        $search = trim($_GET['q'] ?? '');
        $arc    = trim($_GET['arc'] ?? '');
        $color  = trim($_GET['color'] ?? '');
        $status = trim($_GET['status'] ?? '');

        $characters = $this->model->findAll($realm, $search, $arc, $color, $status);
        $stats      = $this->model->getStatistics($realm);
        $arcs       = $this->model->getArcs();
        $colorsList = Config::getSoulGemColors();

        $title = ($realm === 'witch')
            ? 'Barrera del Laberinto // Códice de las Brujas'
            : 'Santuario de Mitakihara // Chicas Mágicas';

        $this->render('characters/index', [
            'pageTitle'    => $title,
            'activeRealm'  => $realm,
            'characters'   => $characters,
            'stats'        => $stats,
            'arcs'         => $arcs,
            'colorsList'   => $colorsList,
            'search'       => $search,
            'filterArc'    => $arc,
            'filterColor'  => $color,
            'filterStatus' => $status
        ]);
    }

    /**
     * SECCIÓN 2: Acceso directo al Laberinto de las Brujas
     */
    public function witches(): void {
        $_GET['realm'] = 'witch';
        $this->index();
    }

    /**
     * Muestra el formulario para inscribir una Chica Mágica o invocar una Bruja
     */
    public function create(): void {
        $realm = ($_GET['realm'] ?? ($_SESSION['active_realm'] ?? 'puella_magi')) === 'witch' ? 'witch' : 'puella_magi';
        $_SESSION['active_realm'] = $realm;

        $prefill = [
            'entity_type'       => $realm,
            'magical_title'     => $_GET['title'] ?? '',
            'real_name'         => $_GET['name'] ?? '',
            'soul_gem_color'    => $_GET['color'] ?? ($realm === 'witch' ? 'Void Black' : 'Pink'),
            'arc_era'           => $_GET['arc'] ?? 'Walpurgisnacht: Rising',
            'karmic_potential'  => $_GET['karmic'] ?? ($realm === 'witch' ? 18000 : 6500),
            'soul_corruption'   => $realm === 'witch' ? 100 : 10,
            'contract_wish'     => $_GET['wish'] ?? '',
            'weapon_magic'      => $_GET['weapon'] ?? '',
            'witch_doppel_name' => $_GET['witch'] ?? '',
            'entity_class'      => $realm === 'witch' ? 'Bruja del Laberinto' : 'Puella Magi',
            'avatar_image'      => $realm === 'witch' ? 'assets/img/walpurgis.svg' : 'assets/img/madoka.svg',
            'status'            => $realm === 'witch' ? 'Witch Form' : 'Active'
        ];
        $character = new Character($prefill);

        $this->render('characters/create', [
            'pageTitle'   => ($realm === 'witch') ? 'Despertar Nueva Bruja en el Laberinto' : 'Sellar Nuevo Contrato de Chica Mágica',
            'activeRealm' => $realm,
            'character'   => $character,
            'errors'      => []
        ]);
    }

    /**
     * Guarda una nueva Chica Mágica o Bruja
     */
    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('create');
        }

        $character = new Character($_POST);
        $realm = $character->getEntityType();
        $_SESSION['active_realm'] = $realm;

        $errors = $character->validate();

        if (!empty($errors)) {
            $this->render('characters/create', [
                'pageTitle'   => ($realm === 'witch') ? 'Despertar Nueva Bruja en el Laberinto' : 'Sellar Nuevo Contrato de Chica Mágica',
                'activeRealm' => $realm,
                'character'   => $character,
                'errors'      => $errors
            ]);
            return;
        }

        try {
            $success = $this->model->create($character);
            if ($success) {
                $msg = ($realm === 'witch')
                    ? "🌑 ¡El laberinto de [{$character->getMagicalTitle()}] se ha manifestado entre sombras y recortes!"
                    : "✦ ¡Contrato sellado! La Soul Gem de [{$character->getMagicalTitle()}] brilla en la Ley de los Ciclos.";
                $this->setFlash('success', $msg);
                $this->redirect('index', ['realm' => $realm]);
            } else {
                $this->setFlash('danger', 'No fue posible completar el ritual de inscripción.');
                $this->redirect('create', ['realm' => $realm]);
            }
        } catch (Exception $e) {
            $this->render('characters/create', [
                'pageTitle'   => 'Inscribir Destino',
                'activeRealm' => $realm,
                'character'   => $character,
                'errors'      => ['Anomalía en el ritual: ' . $e->getMessage()]
            ]);
        }
    }

    /**
     * Muestra la crónica completa de una Chica Mágica o Bruja
     */
    public function show(): void {
        $id = (int)($_GET['id'] ?? 0);
        $character = $this->model->findById($id);

        if (!$character) {
            $this->setFlash('danger', 'El alma o laberinto solicitado no se encuentra en esta línea temporal.');
            $this->redirect('index');
        }

        $realm = $character->getEntityType();
        $_SESSION['active_realm'] = $realm;

        $this->render('characters/show', [
            'pageTitle'   => 'Crónica // ' . $character->getMagicalTitle(),
            'activeRealm' => $realm,
            'character'   => $character
        ]);
    }

    /**
     * Muestra el formulario para modificar el destino de una Chica Mágica o Bruja
     */
    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        $character = $this->model->findById($id);

        if (!$character) {
            $this->setFlash('danger', 'La entidad solicitada no fue localizada.');
            $this->redirect('index');
        }

        $realm = $character->getEntityType();
        $_SESSION['active_realm'] = $realm;

        $this->render('characters/edit', [
            'pageTitle'   => 'Reescribir Destino // ' . $character->getMagicalTitle(),
            'activeRealm' => $realm,
            'character'   => $character,
            'errors'      => []
        ]);
    }

    /**
     * Procesa la reescritura de los datos de una Chica Mágica o Bruja
     */
    public function update(): void {
        $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->setFlash('danger', 'Identificador kármico inválido.');
            $this->redirect('index');
        }

        $postData = $_POST;
        $postData['id'] = $id;

        $character = new Character($postData);
        $realm = $character->getEntityType();
        $_SESSION['active_realm'] = $realm;

        $errors = $character->validate();

        if (!empty($errors)) {
            $this->render('characters/edit', [
                'pageTitle'   => 'Reescribir Destino // ' . $character->getMagicalTitle(),
                'activeRealm' => $realm,
                'character'   => $character,
                'errors'      => $errors
            ]);
            return;
        }

        try {
            $success = $this->model->update($character);
            if ($success) {
                $this->setFlash('success', "✦ ¡El destino de [{$character->getMagicalTitle()}] ha sido reescrito con éxito!");
                $this->redirect('show', ['id' => $id]);
            } else {
                $this->setFlash('danger', 'No fue posible reescribir el destino.');
                $this->redirect('edit', ['id' => $id]);
            }
        } catch (Exception $e) {
            $this->render('characters/edit', [
                'pageTitle'   => 'Reescribir Destino',
                'activeRealm' => $realm,
                'character'   => $character,
                'errors'      => ['Anomalía temporal: ' . $e->getMessage()]
            ]);
        }
    }

    /**
     * Disuelve una Soul Gem o destruye una Barrera de Bruja
     */
    public function delete(): void {
        $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        if ($id <= 0) {
            $this->setFlash('danger', 'No se pudo completar la disolución.');
            $this->redirect('index');
        }

        $character = $this->model->findById($id);
        $realm = $character ? $character->getEntityType() : ($_SESSION['active_realm'] ?? 'puella_magi');

        if ($character) {
            $this->model->delete($id);
            $msg = ($realm === 'witch')
                ? "✨ ¡El laberinto de [{$character->getMagicalTitle()}] ha sido disuelto y su Grief Seed cosechada!"
                : "✦ La Soul Gem de [{$character->getMagicalTitle()}] ha ascendido hacia la Ley de los Ciclos.";
            $this->setFlash('success', $msg);
        }

        $this->redirect('index', ['realm' => $realm]);
    }

    /**
     * Purifica la Soul Gem con una Grief Seed
     */
    public function purify(): void {
        $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
        $returnTo = $_GET['from'] ?? 'index';
        $character = $this->model->findById($id);
        $realm = $character ? $character->getEntityType() : 'puella_magi';

        if ($character && $this->model->purifySoulGem($id)) {
            $this->setFlash('success', "✨ ¡Luz de purificación! Las sombras de [{$character->getMagicalTitle()}] se han disipado (-35% Impureza).");
        }

        if ($returnTo === 'show') {
            $this->redirect('show', ['id' => $id]);
        }
        $this->redirect('index', ['realm' => $realm]);
    }

    /**
     * Incrementa la sombra / Invoca el Doppel o Laberinto
     */
    public function corrupt(): void {
        $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
        $returnTo = $_GET['from'] ?? 'index';
        $character = $this->model->findById($id);
        $realm = $character ? $character->getEntityType() : 'puella_magi';

        if ($character && $this->model->corruptSoulGem($id)) {
            $updated = $this->model->findById($id);
            if ($updated && $updated->getSoulCorruption() >= 100) {
                $this->setFlash('danger', "🌑 ¡ECLOSIÓN DE BRUJA! [{$character->getMagicalTitle()}] alcanzó el 100% de desesperación y liberó a [{$character->getWitchDoppelName()}].");
            } else {
                $this->setFlash('info', "🔮 La resonancia oscura de [{$character->getMagicalTitle()}] se ha intensificado (+30% Impureza).");
            }
        }

        if ($returnTo === 'show') {
            $this->redirect('show', ['id' => $id]);
        }
        $this->redirect('index', ['realm' => $realm]);
    }

    /**
     * Vista Especial de Walpurgisnacht: Rising (Kaiten) & Simulador de Kyubey
     */
    public function walpurgis(): void {
        $puellas = $this->model->findAll('puella_magi', '', 'Walpurgisnacht: Rising');
        $witches = $this->model->findAll('witch', '', 'Walpurgisnacht: Rising');
        $characters = array_merge($puellas, $witches);

        $this->render('characters/walpurgis', [
            'pageTitle'   => 'Walpurgisnacht: Rising (廻天) // El Gran Escenario',
            'activeRealm' => $_SESSION['active_realm'] ?? 'puella_magi',
            'characters'  => $characters
        ]);
    }

    /**
     * Rebobina la línea temporal mediante el Escudo de Homura
     */
    public function reset(): void {
        try {
            $db = Database::getConnection();
            $sqlFile = dirname(__DIR__, 2) . '/database.sql';
            if (file_exists($sqlFile)) {
                $sql = file_get_contents($sqlFile);
                $db->exec($sql);
                $this->setFlash('success', '⏳ ¡El Escudo Temporal de Homura ha girado! La línea temporal ha regresado a su origen canónico.');
            }
        } catch (Exception $e) {
            $this->setFlash('danger', 'No se pudo rebobinar el flujo del tiempo.');
        }
        $this->redirect('index', ['realm' => $_SESSION['active_realm'] ?? 'puella_magi']);
    }
}
