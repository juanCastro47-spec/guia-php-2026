<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\CategoriaModel;
use App\Models\ProductoModel;

class ProductoController
{
    private ProductoModel $productoModel;
    private CategoriaModel $categoriaModel;
    public function __construct() {
        $this->productoModel = new ProductoModel();
        $this->categoriaModel = new CategoriaModel();
    }

    public function mostrarFormularioCrear(): array
    {
        return $this->categoriaModel->obtenerCategoriasModel();
    }

    public function registrarProductoController(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['codigo'])) { return; }
        $datos = [
            'codigo' => trim($_POST['codigo']),
            'nombre' => trim($_POST['nombre']),
            'precio' => trim($_POST['precio']),
            'stock' => (int)$_POST['stock'],
            'categoria_id' => (int)$_POST['categoria_id'],
        ];
        $ok = $this->productoModel->registrarProductoModel($datos);
        echo $ok ? '<div>Producto registrado correctamente.</div>' : '<div>Error al registrar el producto.</div>';
    }

    public function listarProductosConCategoriasController(): array
    {
        return $this->productoModel->listarProductosConCategoriaModel();
    }
}