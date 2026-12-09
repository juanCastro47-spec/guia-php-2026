// src/controllers/UsuarioController.php
<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;

class UsuarioController {
    private UsuarioModel $model;

    public function __construct() {
        // Instanciación POO del modelo correspondiente
        $this->model = new UsuarioModel();
    }

    public function procesarSolicitud(): void {
        // Segundo Filtro: Validación del lado del Servidor (PHP 8.x)
        $idRaw = $_POST['usuario_id'] ?? null;

        $idSanitizado = filter_var($idRaw, FILTER_VALIDATE_INT);

        if ($idSanitizado === false || $idSanitizado <= 0) {
            // Respuesta segura hacia la vista ante datos inválidos
            $mensajeError = 'Petición rechazada en el Controlador: ID de usuario inválido o no coherente.';
            require_once __DIR__ . '/../views/error.php';
            return;
        }
    }
}