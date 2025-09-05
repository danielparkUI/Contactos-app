<?php
session_start();
require_once __DIR__ . '/../config/Database.php';

// Verificar si el usuario es admin (opcional)
if (!isset($_SESSION['user_id']) || $_SESSION['username'] !== 'admin') {
    header("Location: /views/auth/login.php");
    exit;
}

$database = new Database();

// Ejecutar acciones si se solicitan
$message = "";
$messageType = "info";

if ($_POST['action'] ?? '' === 'create_tables') {
    $result = $database->createTablesIfNotExist();
    $message = $result['message'];
    $messageType = $result['success'] ? 'success' : 'error';
}

if ($_POST['action'] ?? '' === 'insert_sample_data') {
    $result = $database->insertSampleData();
    $message = $result['message'];
    $messageType = $result['success'] ? 'success' : 'error';
}

if ($_POST['action'] ?? '' === 'optimize_tables') {
    $result = $database->optimizeTables();
    $message = $result['message'];
    $messageType = $result['success'] ? 'success' : 'error';
}

// Obtener información del sistema
$connectionTest = $database->testConnection();
$tablesInfo = $database->checkTables();
$generalStats = $database->getGeneralStats();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estado del Sistema - Gestor de Contactos</title>
    <link rel="stylesheet" href="/public/style.css">
    <style>
        .status-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .status-ok { border-left: 4px solid #48bb78; }
        .status-error { border-left: 4px solid #e53e3e; }
        .status-warning { border-left: 4px solid #ed8936; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; }
        .stat-box { text-align: center; padding: 1rem; background: #f7fafc; border-radius: 8px; }
        .stat-number { font-size: 2rem; font-weight: bold; color: #4299e1; }
    </style>
</head>
<body>
    <header>
        <h1>🔧 Estado del Sistema</h1>
        <nav>
            <a href="/views/contacts/index.php" class="nav-btn">📋 Volver a Contactos</a>
            <a href="/controllers/AuthController.php?logout=1" class="nav-btn logout">🚪 Salir</a>
        </nav>
    </header>

    <main class="container">
        <h2>📊 Panel de Administración</h2>

        <?php if ($message): ?>
            <div class="message <?= $messageType ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <!-- Estado de Conexión -->
        <div class="status-card <?= $connectionTest['success'] ? 'status-ok' : 'status-error' ?>">
            <h3>🔌 Conexión a Base de Datos</h3>
            <p><strong>Estado:</strong> <?= $connectionTest['success'] ? '✅ Conectado' : '❌ Error' ?></p>
            <?php if (!$connectionTest['success']): ?>
                <p><strong>Error:</strong> <?= htmlspecialchars($connectionTest['message']) ?></p>
            <?php endif; ?>
        </div>

        <!-- Estado de Tablas -->
        <div class="status-card <?= $tablesInfo['all_exist'] ? 'status-ok' : 'status-warning' ?>">
            <h3>🗄️ Estado de Tablas</h3>
            <p><strong>Tabla users:</strong> <?= $tablesInfo['users'] ? '✅ Existe' : '❌ No existe' ?></p>
            <p><strong>Tabla contacts:</strong> <?= $tablesInfo['contacts'] ? '✅ Existe' : '❌ No existe' ?></p>
            
            <?php if (!$tablesInfo['all_exist']): ?>
                <form method="POST" style="margin-top: 1rem; padding: 0; box-shadow: none; background: none;">
                    <input type="hidden" name="action" value="create_tables">
                    <button type="submit" style="background: linear-gradient(135deg, #ed8936, #dd6b20); width: auto; padding: 0.5rem 1rem;">
                        🛠️ Crear Tablas
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <!-- Estadísticas Generales -->
        <?php if ($generalStats): ?>
            <div class="status-card status-ok">
                <h3>📈 Estadísticas del Sistema</h3>
                <div class="grid">
                    <div class="stat-box">
                        <div class="stat-number"><?= $generalStats['total_users'] ?></div>
                        <div>Usuarios Registrados</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number"><?= $generalStats['total_contacts'] ?></div>
                        <div>Contactos Totales</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number"><?= $generalStats['contacts_with_email'] ?></div>
                        <div>Con Email</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number"><?= $generalStats['contacts_with_phone'] ?></div>
                        <div>Con Teléfono</div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Información del Sistema -->
        <div class="status-card status-ok">
            <h3>💻 Información del Sistema</h3>
            <p><strong>Versión PHP:</strong> <?= phpversion() ?></p>
            <p><strong>Servidor:</strong> <?= $_SERVER['SERVER_SOFTWARE'] ?? 'No disponible' ?></p>
            <p><strong>Fecha/Hora:</strong> <?= date('Y-m-d H:i:s') ?></p>
            <p><strong>Zona Horaria:</strong> <?= date_default_timezone_get() ?></p>
            <p><strong>Memoria PHP:</strong> <?= ini_get('memory_limit') ?></p>
        </div>

        <!-- Herramientas de Mantenimiento -->
        <div class="status-card status-ok">
            <h3>🛠️ Herramientas de Mantenimiento</h3>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1rem;">
                
                <?php if ($generalStats && $generalStats['total_users'] == 0): ?>
                    <form method="POST" style="display: inline-block; margin: 0; padding: 0; box-shadow: none; background: none;">
                        <input type="hidden" name="action" value="insert_sample_data">
                        <button type="submit" style="background: linear-gradient(135deg, #48bb78, #38a169); width: auto; padding: 0.5rem 1rem;">
                            📊 Insertar Datos de Prueba
                        </button>
                    </form>
                <?php endif; ?>

                <form method="POST" style="display: inline-block; margin: 0; padding: 0; box-shadow: none; background: none;">
                    <input type="hidden" name="action" value="optimize_tables">
                    <button type="submit" style="background: linear-gradient(135deg, #4299e1, #3182ce); width: auto; padding: 0.5rem 1rem;">
                        ⚡ Optimizar Tablas
                    </button>
                </form>

                <a href="?backup=1" 
                   onclick="return confirm('¿Crear backup de la base de datos?')"
                   style="display: inline-block; background: linear-gradient(135deg, #805ad5, #6b46c1); color: white; padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    💾 Crear Backup
                </a>

                <button onclick="location.reload()" 
                        style="background: linear-gradient(135deg, #718096, #4a5568); width: auto; padding: 0.5rem 1rem;">
                    🔄 Actualizar Estado
                </button>
            </div>
        </div>

        <!-- Logs de Errores -->
        <div class="status-card status-ok">
            <h3>📋 Logs del Sistema</h3>
            <p>Los errores se registran automáticamente en:</p>
            <code style="background: #f7fafc; padding: 0.5rem; border-radius: 4px; display: block; margin: 0.5rem 0;">
                /logs/database_errors.log
            </code>
            
            <?php
            $logFile = __DIR__ . '/../logs/database_errors.log';
            if (file_exists($logFile)):
                $logSize = filesize($logFile);
                $lastModified = filemtime($logFile);
            ?>
                <p><strong>Tamaño del archivo:</strong> <?= number_format($logSize) ?> bytes</p>
                <p><strong>Última modificación:</strong> <?= date('Y-m-d H:i:s', $lastModified) ?></p>
                
                <?php if ($logSize > 0): ?>
                    <a href="view_logs.php" 
                       style="display: inline-block; background: #e2e8f0; color: #4a5568; padding: 0.5rem 1rem; border-radius: 4px; text-decoration: none; margin-top: 0.5rem;">
                        👁️ Ver Logs
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <p style="color: #48bb78;">✅ No hay errores registrados</p>
            <?php endif; ?>
        </div>

        <!-- Información de Sesión -->
        <div class="status-card status-ok">
            <h3>👤 Información de Sesión</h3>
            <p><strong>Usuario:</strong> <?= htmlspecialchars($_SESSION['username']) ?></p>
            <p><strong>ID de Usuario:</strong> <?= $_SESSION['user_id'] ?></p>
            <p><strong>Tiempo de sesión:</strong> <?= isset($_SESSION['login_time']) ? date('Y-m-d H:i:s', $_SESSION['login_time']) : 'No disponible' ?></p>
            <p><strong>ID de Sesión:</strong> <code><?= session_id() ?></code></p>
        </div>
    </main>
</body>
</html>

<?php
// Manejar backup si se solicita
if (isset($_GET['backup'])) {
    $result = $database->backupData();
    if ($result['success']) {
        echo "<script>alert('✅ Backup creado: " . $result['filename'] . "');</script>";
    } else {
        echo "<script>alert('❌ Error creando backup: " . $result['message'] . "');</script>";
    }
}
?>