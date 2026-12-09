<?php
declare(strict_types=1);

// Importar helper.php
require_once 'views/helpers.php';

// Importar los modelos //
require_once 'models/Conexion.php';
require_once 'models/Enlaces.php';
require_once 'models/UsuarioModel.php';

require_once 'middleware/SessionGuard.php';

require_once 'controllers/FormularioController.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/UsuarioController.php';

//Importamos RouterController.php//
require_once 'controllers/RouterController.php';

\App\Controllers\RouterController::dispatch();

$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();