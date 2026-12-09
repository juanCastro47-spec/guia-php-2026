<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\CategoriaModel;

class CategoriaController
{
    public function registrarCategoriaController(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['nombre'])) { return; }
        $datos = ['nombre' => trim($_POST['nombre']), 'descripcion' => trim($_POST['descripcion'] ?? '')];
        $ok = (new CategoriaModel())->registrarCategoriaModel($datos);
        echo $ok ? '<div>Categoría registrada correctamente.</div>' : '<div>Error al registrar la categoría.</div>';
    }

    public static function listarCategoriasActController(): array
    {
        return (new CategoriaModel())->obtenerCategoriasModel();
    }
}