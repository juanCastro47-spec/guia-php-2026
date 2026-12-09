<?php
declare(strict_types=1);
namespace App\Models;
use PDO;
use PDOException;

class CategoriaModel extends Conexion
{
    public function registrarCategoriaModel(array $datos): bool
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) { return false; }
            $stmt = $pdo->prepare("INSERT INTO categorias (nombre, descripcion) VALUES (:nombre, :descripcion)");
            $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(':descripcion', $datos['descripcion'], PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en CategoriaModel::registrarCategoriaModel: " . $e->getMessage());
            return false;
        }
    }

    public function obtenerCategoriasModel(): array
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) { return []; }
            $stmt = $pdo->prepare("SELECT id, nombre, descripcion FROM categorias WHERE activo = 1 ORDER BY nombre ASC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en CategoriaModel::obtenerCategoriasModel: " . $e->getMessage());
            return [];
        }
    }
}