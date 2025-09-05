<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php?message=login_required");
    exit;
}
require_once __DIR__ . '/../../controllers/ContactController.php';

$contactCtrl = new ContactController();
$message = "";
$messageType = "error";
$formData = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $formData = $_POST; // Guardar datos para mostrar en caso de error
    
    $result = $contactCtrl->create(
        $_SESSION['user_id'], 
        $_POST['name'], 
        $_POST['email'], 
        $_POST['phone'], 
        $_POST['notes']
    );
    
    if ($result['success']) {
        header("Location: index.php?message=created");
        exit;
    } else {
        $message = $result['message'];
        $messageType = "error";
    }
}
?>
<?php include("../layout.php"); ?>

<div style="max-width: 600px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 2rem;">
        <h2 style="color: #4a5568; margin-bottom: 0.5rem;">➕ Nuevo Contacto</h2>
        <p style="color: #718096;">Añade un nuevo contacto a tu lista</p>
    </div>

    <?php if ($message): ?>
        <div class="message <?= $messageType ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" 
          style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);"
          id="contactForm">
        
        <div style="display: grid; grid-template-columns: 1fr; gap: 1rem;">
            <div>
                <label for="name">👤 Nombre *</label>
                <input type="text" 
                       id="name"
                       name="name" 
                       required 
                       autofocus
                       placeholder="Nombre completo del contacto"
                       value="<?= isset($formData['name']) ? htmlspecialchars($formData['name']) : '' ?>">
            </div>

            <div>
                <label for="email">📧 Email</label>
                <input type="email" 
                       id="email"
                       name="email"
                       placeholder="ejemplo@correo.com"
                       value="<?= isset($formData['email']) ? htmlspecialchars($formData['email']) : '' ?>">
                <small style="color: #718096; font-size: 0.8rem;">Campo opcional - Se validará automáticamente</small>
            </div>

            <div>
                <label for="phone">📞 Teléfono</label>
                <input type="tel" 
                       id="phone"
                       name="phone"
                       placeholder="+57 300 123 4567"
                       value="<?= isset($formData['phone']) ? htmlspecialchars($formData['phone']) : '' ?>">
                <small style="color: #718096; font-size: 0.8rem;">Campo opcional - Formato libre</small>
            </div>

            <div>
                <label for="notes">📝 Notas</label>
                <textarea id="notes"
                          name="notes"
                          rows="4"
                          placeholder="Información adicional del contacto..."><?= isset($formData['notes']) ? htmlspecialchars($formData['notes']) : '' ?></textarea>
                <small style="color: #718096; font-size: 0.8rem;">Campo opcional - Información adicional</small>
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem; flex-wrap: wrap;">
            <button type="submit" 
                    style="flex: 1; min-width: 200px; background: linear-gradient(135deg, #48bb78, #38a169);">
                💾 Guardar Contacto
            </button>
            
            <a href="index.php" 
               style="flex: 1; min-width: 200px; display: inline-block; text-align: center; padding: 1rem; background: #e2e8f0; color: #4a5568; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s ease;">
                ❌ Cancelar
            </a>
        </div>
    </form>

    <!-- Consejos -->
    <div style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); padding: 1.5rem; border-radius: 15px; margin-top: 2rem; border: 1px solid rgba(255, 255, 255, 0.2);">
        <h3 style="color: white; margin-bottom: 1rem; font-size: 1.1rem;">💡 Consejos para añadir contactos:</h3>
        <ul style="color: white; font-size: 0.9rem; list-style: none; padding: 0;">
            <li style="margin-bottom: 0.5rem;">✅ El nombre es el único campo obligatorio</li>
            <li style="margin-bottom: 0.5rem;">📧 Si añades email, podrás enviar correos directamente</li>
            <li style="margin-bottom: 0.5rem;">📞 Si añades teléfono, podrás llamar con un clic</li>
            <li>📝 Usa las notas para recordar información importante</li>
        </ul>
    </div>
</div>

    </main>
</body>
</html>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');

    // Auto-focus en el nombre
    nameInput.focus();

    // Validación en tiempo real del email
    emailInput.addEventListener('input', function() {
        const email = this.value;
        if (email && !isValidEmail(email)) {
            this.style.borderColor = '#e53e3e';
        } else {
            this.style.borderColor = '#48bb78';
        }
    });

    // Formateo automático del teléfono (opcional)
    phoneInput.addEventListener('input', function() {
        let value = this.value.replace(/\D/g, ''); // Solo números
        if (value.length > 0) {
            // Formatear como: 300 123 4567
            if (value.length <= 3) {
                this.value = value;
            } else if (value.length <= 6) {
                this.value = value.slice(0, 3) + ' ' + value.slice(3);
            } else {
                this.value = value.slice(0, 3) + ' ' + value.slice(3, 6) + ' ' + value.slice(6, 10);
            }
        }
    });

    // Validación antes de enviar
    form.addEventListener('submit', function(e) {
        const name = nameInput.value.trim();
        const email = emailInput.value.trim();

        if (!name) {
            e.preventDefault();
            alert('⚠️ El nombre es obligatorio');
            nameInput.focus();
            return;
        }

        if (email && !isValidEmail(email)) {
            e.preventDefault();
            alert('⚠️ El email no es válido');
            emailInput.focus();
            return;
        }

        // Confirmación antes de guardar
        if (confirm('💾 ¿Guardar este contacto?')) {
            return true;
        } else {
            e.preventDefault();
        }
    });

    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    // Contador de caracteres para notas
    const notesTextarea = document.getElementById('notes');
    const maxLength = 500; // Límite sugerido
    
    notesTextarea.addEventListener('input', function() {
        const length = this.value.length;
        if (length > maxLength) {
            this.style.borderColor = '#ed8936';
        } else {
            this.style.borderColor = '#e2e8f0';
        }
    });
});