<?php
declare(strict_types=1);
namespace App\Models;
use PDO;
use PDOException;
require_once __DIR__ . '/Conexion.php';

class UsuarioModel extends Conexion
{
    public static function registrarUsuarioModel(string $tabla, array $datos): bool
    {
        try {
            $pdo = (new self())->conectar();
            $sql = "INSERT INTO {$tabla} (usuario, password, email) VALUES (:usuario, :password, :email)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':usuario', $datos['usuario'], PDO::PARAM_STR);
            $stmt->bindParam(':password', $datos['password'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::registrarUsuarioModel - " . $e->getMessage());
            return false;
        }
    }

    public function obtenerPorEmail(string $email): array|false
    {
        $sql = "SELECT id, usuario, email, password FROM usuarios WHERE email = :email LIMIT 1";
        $stmt = $this->conectar()->prepare($sql);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Metodo para obtener todos los usuarios registrados.
    public function obtenerTodosUsuarios(): array
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) { return []; }
            $sql = "SELECT id, usuario, email, fecha_registro FROM usuarios ORDER BY id DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            // fetchAll con FETCH_ASSOC retorna matriz asociativa pura
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::obtenerTodosUsuarios: " . $e->getMessage());
            return [];
        }
    }
}