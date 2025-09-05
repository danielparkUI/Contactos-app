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

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$contact = $contactCtrl->getOne($_GET['id']);

if (!$contact) {
    header("Location: index.php?message=not_found");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $result = $contactCtrl->update(
        $_GET['id'], 
        $_POST['name'], 
        $_POST['email'], 
        $_POST['phone'], 
        $_POST['notes']
    );
    
    if ($result['success']) {
        header("Location: index.php?message=updated");
        exit;
    } else {
        $message = $result['message'];
        $messageType = "error";
        // Actualizar datos del contacto con los nuevos valores
        $contact['name'] = $_POST['name'];
        $contact['email'] = $_POST['email'];
        $contact['phone'] = $_POST['phone'];
        $contact['notes'] = $_POST['notes'];
    }
}
?>
<?php include("../layout.php"); ?>

<div style="max-width: 600px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 2rem;">
        <h2 style="color: #4a5568; margin-bottom: 0.5rem;">✏️ Editar Contacto</h2>
        <p style="color: #718096;">Modifica la información de <strong><?= htmlspecialchars($contact['name']) ?></strong></p>
    </div>

    <?php if ($message): ?>
        <div class="message <?= $messageType ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" 
          style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);"
          id="editContactForm">
        
        <div style="display: grid; grid-template-columns: 1fr; gap: 1rem;">
            <div>
                <label for="name">👤 Nombre *</label>
                <input type="text" 
                       id="name"
                       name="name" 
                       required 
                       autofocus
                       placeholder="Nombre completo del contacto"
                       value="<?= htmlspecialchars($contact['name']) ?>">
            </div>

            <div>
                <label for="email">📧 Email</label>
                <input type="email" 
                       id="email"
                       name="email"
                       placeholder="ejemplo@correo.com"
                       value="<?= htmlspecialchars($contact['email']) ?>">
                <small style="color: #718096; font-size: 0.8rem;">
                    <?php if (!empty($contact['email'])): ?>
                        <a href="mailto:<?= htmlspecialchars($contact['email']) ?>" style="color: #4299e1;">
                            📧 Enviar email a este contacto
                        </a>
                    <?php else: ?>
                        Campo opcional - Se validará automáticamente
                    <?php endif; ?>
                </small>
            </div>

            <div>
                <label for="phone">📞 Teléfono</label>
                <input type="tel" 
                       id="phone"
                       name="phone"
                       placeholder="+57 300 123 4567"
                       value="<?= htmlspecialchars($contact['phone']) ?>">
                <small style="color: #718096; font-size: 0.8rem;">
                    <?php if (!empty($contact['phone'])): ?>
                        <a href="tel:<?= htmlspecialchars($contact['phone']) ?>" style="color: #48bb78;">
                            📞 Llamar a este número
                        </a>
                    <?php else: ?>
                        Campo opcional - Formato libre
                    <?php endif; ?>
                </small>
            </div>

            <div>
                <label for="notes">📝 Notas</label>
                <textarea id="notes"
                          name="notes"
                          rows="4"
                          placeholder="Información adicional del contacto..."><?= htmlspecialchars($contact['notes']) ?></textarea>
                <small style="color: #718096; font-size: 0.8rem;">Campo opcional - Información adicional</small>
            </div>
        </div>

        <!-- Información adicional -->
        <div style="background: #f7fafc; padding: 1rem; border-radius: 8px; margin: 1rem 0; border-left: 4px solid #4299e1;">
            <p style="margin: 0; font-size: 0.9rem; color: #4a5568;">
                <strong>📅 Creado:</strong> <?= date('d/m/Y H:i', strtotime($contact['created_at'])) ?><br>
                <strong>🔄 Última actualización:</strong> <?= date('d/m/Y H:i', strtotime($contact['updated_at'])) ?>
            </p>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem; flex-wrap: wrap;">
            <button type="submit" 
                    style="flex: 1; min-width: 150px; background: linear-gradient(135deg, #4299e1, #3182ce);">
                💾 Guardar Cambios
            </button>
            
            <a href="index.php" 
               style="flex: 1; min-width: 150px; display: inline-block; text-align: center; padding: 1rem; background: #e2e8f0; color: #4a5568; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s ease;">
                ❌ Cancelar
            </a>
            
            <a href="delete.php?id=<?= $contact['id'] ?>" 
               onclick="return confirm('🗑️ ¿Estás seguro de que deseas eliminar a <?= htmlspecialchars($contact['name']) ?>?')"
               style="flex: 1; min-width: 150px; display: inline-block; text-align: center; padding: 1rem; background: linear-gradient(135deg, #e53e3e, #c53030); color: white; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s ease;">
                🗑️ Eliminar
            </a>
        </div>
    </form>

    <!-- Historial de cambios (simulado) -->
    <div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); margin-top: 2rem;">
        <h3 style="color: #4a5568; margin-bottom: 1rem; font-size: 1.1rem;">📊 Resumen del contacto</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 1rem; text-align: center;">
            <div style="padding: 0.5rem;">
                <div style="color: #4299e1; font-size: 1.2rem; font-weight: bold;">
                    <?= !empty($contact['email']) ? '✅' : '❌' ?>
                </div>
                <small style="color: #718096;">Email</small>
            </div>
            <div style="padding: 0.5rem;">
                <div style="color: #48bb78; font-size: 1.2rem; font-weight: bold;">
                    <?= !empty($contact['phone']) ? '✅' : '❌' ?>
                </div>
                <small style="color: #718096;">Teléfono</small>
            </div>
            <div style="padding: 0.5rem;">
                <div style="color: #ed8936; font-size: 1.2rem; font-weight: bold;">
                    <?= !empty($contact['notes']) ? '✅' : '❌' ?>
                </div>
                <small style="color: #718096;">Notas</small>
            </div>
        </div>
    </div>
</div>

    </main>
</body>
</html>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editContactForm');
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');
    let hasChanges = false;
    
    // Guardar valores originales
    const originalValues = {
        name: nameInput.value,
        email: emailInput.value,
        phone: phoneInput.value,
        notes: document.getElementById('notes').value
    };

    // Detectar cambios
    function detectChanges() {
        const currentValues = {
            name: nameInput.value,
            email: emailInput.value,
            phone: phoneInput.value,
            notes: document.getElementById('notes').value
        };
        
        hasChanges = JSON.stringify(originalValues) !== JSON.stringify(currentValues);
        
        // Cambiar estilo del botón si hay cambios
        const submitBtn = document.querySelector('button[type="submit"]');
        if (hasChanges) {
            submitBtn.style.background = 'linear-gradient(135deg, #ed8936, #dd6b20)';
            submitBtn.innerHTML = '💾 Guardar Cambios ⚡';
        } else {
            submitBtn.style.background = 'linear-gradient(135deg, #4299e1, #3182ce)';
            submitBtn.innerHTML = '💾 Guardar Cambios';
        }
    }

    // Escuchar cambios en todos los campos
    form.querySelectorAll('input, textarea').forEach(field => {
        field.addEventListener('input', detectChanges);
    });

    // Validación del email
    emailInput.addEventListener('input', function() {
        const email = this.value;
        if (email && !isValidEmail(email)) {
            this.style.borderColor = '#e53e3e';
        } else {
            this.style.borderColor = hasChanges ? '#ed8936' : '#e2e8f0';
        }
    });

    // Formateo del teléfono
    phoneInput.addEventListener('input', function() {
        let value = this.value.replace(/\D/g, '');
        if (value.length > 0) {
            if (value.length <= 3) {
                this.value = value;
            } else if (value.length <= 6) {
                this.value = value.slice(0, 3) + ' ' + value.slice(3);
            } else {
                this.value = value.slice(0, 3) + ' ' + value.slice(3, 6) + ' ' + value.slice(6, 10);
            }
        }
    });

    // Advertencia antes de salir si hay cambios
    window.addEventListener('beforeunload', function(e) {
        if (hasChanges) {
            e.preventDefault();
            e.returnValue = '';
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

        if (hasChanges && confirm('💾 ¿Guardar los cambios realizados?')) {
            return true;
        } else if (!hasChanges) {
            e.preventDefault();
            alert('ℹ️ No se han detectado cambios');
        } else {
            e.preventDefault();
        }
    });

    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    // Focus en el primer campo
    nameInput.focus();
    nameInput.select(); // Seleccionar todo el texto para fácil edición
});
</script>