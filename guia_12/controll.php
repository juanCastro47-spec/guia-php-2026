<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;
use App\Models\UsuarioModel;
//Adicionar AuthController
use App\Controllers\AuthController;

class FormularioController
{
    public function cargarPlantilla(): void
    {
        include dirname(__DIR__) . '/views/template.php';
    }

    public function traerPaginaController(): void
    {
        $action = $_GET['action'] ?? 'index';

        // Acciones para hacer login o salir //
        if ($action === 'validarLogin') {
            $auth = new AuthController();
            $auth->login();
            return;
        }

        if ($action === 'salir') {
            $auth = new AuthController();
            $auth->logout();
            return;
        }

        $respuesta = Enlaces::obtenerRutaModulo($action);
        $rutaModulo = dirname(__DIR__) . DIRECTORY_SEPARATOR . $respuesta;

        include $rutaModulo;
    }

    //ADICIONAR EL METODO registrarUsuarioController
    public static function registrarUsuarioController(): void
    {
        if (!isset($_POST['usuario'])) {
            return;
        }

        $datos = [
            'usuario' => trim($_POST['usuario']),
            'email' => trim($_POST['email']),
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT)
        ];

        $respuesta = UsuarioModel::registrarUsuarioModel('usuarios', $datos);

        if ($respuesta) {
            echo '
            <div>
                Usuario registrado correctamente.
            </div>';
        } else {
            echo '
            <div>
                Error al registrar el usuario.
            </div>';
        }
    }
}