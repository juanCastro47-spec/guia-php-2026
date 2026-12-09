<?php
declare(strict_types=1);

/**
 * ARCHIVO: models/model.php
 * DESCRIPCIÓN: Modelo encargado de validar y retornar las rutas de los módulos
 */
class EnlacesPaginas
{
    /**
     * Valida el parámetro enviado por el controlador contra la Lista Blanca
     */
    public static function enlacesPaginasModel(string $enlacesModel): string
    {
        // LISTA BLANCA: Lista de módulos explícitamente autorizados
        if ($enlacesModel === "nosotros" ||
            $enlacesModel === "servicios" ||
            $enlacesModel === "contactenos") {
            $module = "views/modules/" . $enlacesModel . ".php";
        } elseif ($enlacesModel === "index") {
            // Caso por defecto para la URL raíz
            $module = "views/modules/inicio.php";
        } else {
            // Protección de Seguridad: Redirección automática si la variable no coincide
            $module = "views/modules/inicio.php";
        }

        return $module;
    }
}