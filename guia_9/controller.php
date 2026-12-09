<?php
declare(strict_types=1);

/**
 * ARCHIVO: controllers/controller.php
 * DESCRIPCIÓN: Controlador para gestionar la plantilla y las peticiones de navegación
 */
class MVCController
{
    /**
     * Llama a la plantilla principal de la aplicación
     */
    public function plantilla(): void
    {
        include "views/template.php";
    }

    /**
     * Captura la variable GET 'action' y gestiona la respuesta mediante el Modelo
     */
    public function enlacesPaginasController(): void
    {
        // Verificamos si la variable 'action' viene con información mediante isset()
        if (isset($_GET["action"])) {
            $enlacesController = $_GET["action"];
        } else {
            $enlacesController = "index";
        }

        // Conexión con la clase y método del Modelo (EnlacesPaginas::enlacesPaginasModel)
        $respuesta = EnlacesPaginas::enlacesPaginasModel($enlacesController);

        // Incluimos el archivo del módulo retornado por el modelo
        include $respuesta;
    }
}