<?php
declare(strict_types=1);
use App\Controllers\CategoriaController;
use App\Middleware\SessionGuard;
SessionGuard::proteger();
$categoriaController = new CategoriaController();
$categoriaController->registrarCategoriaController();
?>
<h2>Registrar Nueva Categoría</h2>
<form action="" method="POST">
    <div><label for="nombre">Nombre de la Categoría:</label>
    <input type="text" name="nombre" id="nombre" required></div>
    <div><label for="descripcion">Descripción de la Categoría:</label>
    <input type="text" name="descripcion" id="descripcion" required></div>
    <button type="submit">Guardar Categoría</button>
</form>