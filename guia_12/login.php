<div>
    <h2>Iniciar Sesión</h2>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'invalid_credentials'): ?>
        <div>Credenciales incorrectas. Verifique su correo y contraseña.</div>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'unauthorized'): ?>
        <div>Acceso denegado. Debe iniciar sesión para acceder al panel.</div>
    <?php endif; ?>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'logged_out'): ?>
        <div>Ha cerrado sesión correctamente.</div>
    <?php endif; ?>
</div>

<form action="index.php?action=validarLogin" method="POST">
    <div>
        <label for="email">Correo Electrónico:</label>
        <input type="email" id="email" name="email" required placeholder="correo@ejemplo.com">
    </div>

    <div>
        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required placeholder="********">
    </div>

    <button type="submit">Ingresar al Sistema</button>

</form>