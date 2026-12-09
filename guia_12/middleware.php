<?php

declare(strict_types=1);

namespace App\Middleware;

class SessionGuard
{
    // Metodo para Iniciar la sesión de forma segura si no se ha iniciado.
    public static function iniciarSesion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    //Metodo para verificar que el usuario tenga una sesión.
    // Si no se redirige al login si no está autorizado.
    public static function proteger(): void
    {
        self::iniciarSesion();

        if (empty($_SESSION['is_logged']) || $_SESSION['is_logged'] !== true) {
            header('Location: index.php?action=login&error=unauthorized');
            exit();
        }
    }
}