<?php
use function Views\e;
use App\Controllers\UsuarioController;
use App\Middleware\SessionGuard;
SessionGuard::proteger();

$controlador = new UsuarioController();
$usuarios = $controlador->listarUsuarios();
?>
<section class="container">
    <h2>Listado General de Usuarios Registrados</h2>
    <p>Total de registros encontrados: <strong><?= count($usuarios); ?></strong></p>
    <div>
        <table border="1" cellpadding="8" cellspacing="0" width="100%">
            <thead>
                <tr><th>ID</th><th>Nombre de Usuario</th><th>Correo Electrónico</th><th>Fecha de Registro</th></tr>
            </thead>
            <tbody>
            <?php if (!empty($usuarios)): ?>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?= e($usuario['id']); ?></td>
                        <td><strong><?= e($usuario['usuario']); ?></strong></td>
                        <td><?= e($usuario['email']); ?></td>
                        <td><?= e($usuario['fecha_registro'] ?? 'N/A'); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" style="text-align:center;">No se encontraron usuarios registrados en el sistema.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>