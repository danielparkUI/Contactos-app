<?php
session_start();
require_once __DIR__ . '/../../controllers/AuthController.php';

$auth = new AuthController();
$message = "";
$messageType = "error";

// Redirigir si ya está logueado
if ($auth->isLoggedIn()) {
    header("Location: ../contacts/index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $result = $auth->register($_POST['username'], $_POST['password']);
    if ($result['success']) {
        header("Location: login.php?message=registered");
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
        <h2 style="color: #4a5568; margin-bottom: 0.5rem;">✨ Crear Cuenta</h2>
        <p style="color: #718096;">Únete y comienza a organizar tus contactos</p>
    </div>

    <?php if ($message): ?>
        <div class="message <?= $messageType ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" 
          style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);"
          id="registerForm">
        
        <div style="margin-bottom: 1rem;">
            <label for="username">👤 Usuario</label>
            <input type="text" 
                   id="username"
                   name="username" 
                   required 
                   minlength="3"
                   autofocus
                   placeholder="Mínimo 3 caracteres"
                   value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
            <small style="color: #718096; font-size: 0.8rem;">Elige un nombre único para tu cuenta</small>
        </div>

        <div style="margin-bottom: 1rem;">
            <label for="password">🔒 Contraseña</label>
            <input type="password" 
                   id="password"
                   name="password" 
                   required
                   minlength="6"
                   placeholder="Mínimo 6 caracteres">
            <div style="margin-top: 0.5rem;">
                <div id="strength-indicator" style="height: 4px; background: #e2e8f0; border-radius: 2px; overflow: hidden;">
                    <div id="strength-bar" style="height: 100%; width: 0%; background: #e53e3e; transition: all 0.3s;"></div>
                </div>
                <small id="strength-text" style="color: #718096; font-size: 0.8rem;">Introduce tu contraseña</small>
            </div>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="confirm_password">🔒 Confirmar Contraseña</label>
            <input type="password" 
                   id="confirm_password"
                   name="confirm_password" 
                   required
                   placeholder="Repite tu contraseña">
            <small id="match-indicator" style="font-size: 0.8rem;"></small>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: flex; align-items: center; cursor: pointer;">
                <input type="checkbox" id="terms" required style="margin-right: 0.5rem; width: auto;">
                <span style="font-size: 0.9rem; color: #4a5568;">
                    Acepto los términos y condiciones de uso
                </span>
            </label>
        </div>

        <button type="submit" 
                id="submitBtn"
                disabled
                style="width: 100%; background: linear-gradient(135deg, #48bb78, #38a169); opacity: 0.5; cursor: not-allowed;">
            🎉 Crear Mi Cuenta
        </button>
    </form>

    <div style="text-align: center; margin-top: 2rem; background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
        <p style="color: #718096; margin-bottom: 1rem;">¿Ya tienes cuenta?</p>
        <a href="login.php" 
           style="display: inline-block; background: linear-gradient(135deg, #4299e1, #3182ce); color: white; padding: 0.8rem 2rem; border-radius: 25px; text-decoration: none; font-weight: 600; transition: all 0.3s ease;">
            🔐 Iniciar Sesión
        </a>
    </div>

    <!-- Características -->
    <div style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); padding: 1.5rem; border-radius: 15px; margin-top: 1rem; border: 1px solid rgba(255, 255, 255, 0.2);">
        <h3 style="color: white; text-align: center; margin-bottom: 1rem; font-size: 1.2rem;">🌟 ¿Por qué elegir nuestro gestor?</h3>
        <ul style="color: white; font-size: 0.9rem; list-style: none; padding: 0;">
            <li style="margin-bottom: 0.5rem;">📱 Interfaz moderna y responsive</li>
            <li style="margin-bottom: 0.5rem;">🔍 Búsqueda instantánea de contactos</li>
            <li style="margin-bottom: 0.5rem;">📊 Estadísticas de tus contactos</li>
            <li style="margin-bottom: 0.5rem;">🔒 Datos seguros y privados</li>
            <li>📤 Exportación a CSV</li>
        </ul>
    </div>
</div>

    </main>
</body>
</html>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('confirm_password');
    const strengthBar = document.getElementById('strength-bar');
    const strengthText = document.getElementById('strength-text');
    const matchIndicator = document.getElementById('match-indicator');
    const termsCheckbox = document.getElementById('terms');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('registerForm');

    // Validar fortaleza de contraseña
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        let strength = 0;
        let text = '';
        let color = '#e53e3e';

        if (password.length >= 6) strength += 1;
        if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength += 1;
        if (password.match(/[0-9]/)) strength += 1;
        if (password.match(/[^a-zA-Z0-9]/)) strength += 1;

        switch (strength) {
            case 0:
            case 1:
                text = 'Muy débil';
                color = '#e53e3e';
                break;
            case 2:
                text = 'Débil';
                color = '#ed8936';
                break;
            case 3:
                text = 'Buena';
                color = '#ecc94b';
                break;
            case 4:
                text = 'Excelente';
                color = '#48bb78';
                break;
        }

        strengthBar.style.width = (strength * 25) + '%';
        strengthBar.style.background = color;
        strengthText.textContent = text;
        strengthText.style.color = color;
        
        checkFormValidity();
    });

    // Validar coincidencia de contraseñas
    function checkPasswordMatch() {
        const password = passwordInput.value;
        const confirm = confirmInput.value;
        
        if (confirm === '') {
            matchIndicator.textContent = '';
            return false;
        } else if (password === confirm) {
            matchIndicator.textContent = '✅ Las contraseñas coinciden';
            matchIndicator.style.color = '#48bb78';
            return true;
        } else {
            matchIndicator.textContent = '❌ Las contraseñas no coinciden';
            matchIndicator.style.color = '#e53e3e';
            return false;
        }
    }

    confirmInput.addEventListener('input', checkPasswordMatch);
    passwordInput.addEventListener('input', checkPasswordMatch);

    // Validar formulario completo
    function checkFormValidity() {
        const username = document.getElementById('username').value;
        const password = passwordInput.value;
        const confirm = confirmInput.value;
        const terms = termsCheckbox.checked;
        
        const isValid = username.length >= 3 && 
                       password.length >= 6 && 
                       password === confirm && 
                       terms;
        
        submitBtn.disabled = !isValid;
        submitBtn.style.opacity = isValid ? '1' : '0.5';
        submitBtn.style.cursor = isValid ? 'pointer' : 'not-allowed';
    }

    // Escuchar cambios en todos los campos
    document.querySelectorAll('input').forEach(input => {
        input.addEventListener('input', checkFormValidity);
        input.addEventListener('change', checkFormValidity);
    });

    // Validación antes de enviar
    form.addEventListener('submit', function(e) {
        if (!checkPasswordMatch() || passwordInput.value.length < 6) {
            e.preventDefault();
            alert('⚠️ Por favor, revisa los datos del formulario');
        }
    });
});
</script>