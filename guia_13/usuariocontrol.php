<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\UsuarioModel;

class UsuarioController
{
    private UsuarioModel $usuarioModel;
    public function __construct() { $this->usuarioModel = new UsuarioModel(); }

    public static function registrarUsuario(): void
    {
        if (!isset($_POST['usuario'])) { return; }
        $datos = [
            'usuario' => trim($_POST['usuario']),
            'email' => trim($_POST['email']),
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT)
        ];
        $respuesta = UsuarioModel::registrarUsuarioModel('usuarios', $datos);
        echo $respuesta
            ? '<div>Usuario registrado correctamente.</div>'
            : '<div>Error al registrar el usuario.</div>';
    }

    public function listarUsuarios(): array
    {
        return $this->usuarioModel->obtenerTodosUsuarios();
    }
}