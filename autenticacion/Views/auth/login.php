<?php
session_start();
require_once __DIR__ . '/../../controllers/AuthController.php';

$auth = new AuthController();
$message = "";
$messageType = "error";

// Manejar mensajes de URL
if (isset($_GET['message'])) {
    switch ($_GET['message']) {
        case 'logged_out':
            $message = "Has cerrado sesión correctamente";
            $messageType = "success";
            break;
        case 'login_required':
            $message = "Debes iniciar sesión para acceder";
            $messageType = "error";
            break;
        case 'registered':
            $message = "¡Registro exitoso! Ahora puedes iniciar sesión";
            $messageType = "success";
            break;
    }
}

// Redirigir si ya está logueado
if ($auth->isLoggedIn()) {
    header("Location: ../contacts/index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $result = $auth->login($_POST['username'], $_POST['password']);
    if ($result['success']) {
        header("Location: ../contacts/index.php");
        exit;
    } else {
        $message = $result['message'];
        $messageType = "error";
    }
}
?>
<?php include("../layout.php"); ?>

<div style="max-width: 400px; margin: 2rem auto;">
    <div style="text-align: center; margin-bottom: 2rem;">
        <h2 style="color: #4a5568; margin-bottom: 0.5rem;">🔐 Iniciar Sesión</h2>
        <p style="color: #718096;">Accede a tu gestor de contactos</p>
    </div>

    <?php if ($message): ?>
        <div class="message <?= $messageType ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 1rem;">
            <label for="username">👤 Usuario</label>
            <input type="text" 
                   id="username"
                   name="username" 
                   required 
                   autofocus
                   placeholder="Ingresa tu usuario"
                   value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="password">🔒 Contraseña</label>
            <input type="password" 
                   id="password"
                   name="password" 
                   required
                   placeholder="Ingresa tu contraseña">
        </div>

        <button type="submit" style="width: 100%; background: linear-gradient(135deg, #4299e1, #3182ce);">
            🚀 Iniciar Sesión
        </button>
    </form>

    <div style="text-align: center; margin-top: 2rem; background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
        <p style="color: #718096; margin-bottom: 1rem;">¿No tienes cuenta?</p>
        <a href="register.php" 
           style="display: inline-block; background: linear-gradient(135deg, #48bb78, #38a169); color: white; padding: 0.8rem 2rem; border-radius: 25px; text-decoration: none; font-weight: 600; transition: all 0.3s ease;">
            ✨ Crear Cuenta
        </a>
    </div>

    <!-- Demo credentials -->
    <div style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); padding: 1rem; border-radius: 10px; margin-top: 1rem; text-align: center; border: 1px solid rgba(255, 255, 255, 0.2);">
        <p style="color: white; font-size: 0.9rem; margin-bottom: 0.5rem;">🧪 Cuenta de prueba:</p>
        <code style="color: #ffd700; background: rgba(0,0,0,0.2); padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">
            Usuario: admin | Contraseña: password
        </code>
    </div>
</div>

    </main>
</body>
</html>

<script>
// Auto focus en el campo de usuario
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('username').focus();
});

// Mostrar/ocultar contraseña
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
}
</script>