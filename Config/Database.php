<?php
class Database {
    // Configuración de base de datos
    private $host = "localhost";
    private $db_name = "contacts_app";
    private $username = "root";
    private $password = "";
    private $charset = "utf8mb4";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . $this->charset . " COLLATE utf8mb4_unicode_ci"
            ];
            
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch(PDOException $exception) {
            $this->logError($exception->getMessage());
            die("Error de conexión a la base de datos. Por favor, intenta más tarde.");
        }
        
        return $this->conn;
    }

    // Método para probar la conexión
    public function testConnection() {
        try {
            $conn = $this->getConnection();
            if ($conn) {
                return ['success' => true, 'message' => 'Conexión exitosa'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
        return ['success' => false, 'message' => 'Error desconocido'];
    }

    // Método para verificar si las tablas existen
    public function checkTables() {
        try {
            $conn = $this->getConnection();
            
            // Verificar tabla users
            $stmt = $conn->query("SHOW TABLES LIKE 'users'");
            $usersExists = $stmt->rowCount() > 0;
            
            // Verificar tabla contacts
            $stmt = $conn->query("SHOW TABLES LIKE 'contacts'");
            $contactsExists = $stmt->rowCount() > 0;
            
            return [
                'users' => $usersExists,
                'contacts' => $contactsExists,
                'all_exist' => $usersExists && $contactsExists
            ];
            
        } catch (Exception $e) {
            return [
                'users' => false,
                'contacts' => false,
                'all_exist' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    // Método para crear las tablas si no existen
    public function createTablesIfNotExist() {
        try {
            $conn = $this->getConnection();
            
            // Crear tabla users
            $userTableSQL = "
                CREATE TABLE IF NOT EXISTS users (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(50) NOT NULL UNIQUE,
                    password VARCHAR(255) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            
            $conn->exec($userTableSQL);
            
            // Crear tabla contacts
            $contactTableSQL = "
                CREATE TABLE IF NOT EXISTS contacts (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    user_id INT NOT NULL,
                    name VARCHAR(100) NOT NULL,
                    email VARCHAR(100),
                    phone VARCHAR(20),
                    notes TEXT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                    INDEX idx_user_id (user_id),
                    INDEX idx_name (name)
                ) ENGINE=InnoDB CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            
            $conn->exec($contactTableSQL);
            
            return ['success' => true, 'message' => 'Tablas creadas correctamente'];
            
        } catch (Exception $e) {
            $this->logError("Error creando tablas: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // Método para insertar datos de prueba
    public function insertSampleData() {
        try {
            $conn = $this->getConnection();
            
            // Verificar si ya existen usuarios
            $stmt = $conn->query("SELECT COUNT(*) as count FROM users");
            $result = $stmt->fetch();
            
            if ($result['count'] == 0) {
                // Insertar usuario de prueba
                $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
                $hashedPassword = password_hash('password', PASSWORD_DEFAULT);
                $stmt->execute(['admin', $hashedPassword]);
                
                $userId = $conn->lastInsertId();
                
                // Insertar contactos de prueba
                $contacts = [
                    ['Juan Pérez', 'juan@email.com', '300-123-4567', 'Cliente importante - Empresa ABC'],
                    ['María García', 'maria@email.com', '301-234-5678', 'Proveedora de servicios'],
                    ['Carlos López', 'carlos@email.com', '302-345-6789', 'Contacto de emergencia'],
                    ['Ana Rodríguez', 'ana@gmail.com', '303-456-7890', 'Amiga del trabajo'],
                    ['Luis Martínez', '', '304-567-8901', 'Vecino - Solo teléfono']
                ];
                
                $stmt = $conn->prepare("INSERT INTO contacts (user_id, name, email, phone, notes) VALUES (?, ?, ?, ?, ?)");
                
                foreach ($contacts as $contact) {
                    $stmt->execute([$userId, $contact[0], $contact[1], $contact[2], $contact[3]]);
                }
                
                return ['success' => true, 'message' => 'Datos de prueba insertados correctamente'];
            }
            
            return ['success' => true, 'message' => 'Los datos ya existen'];
            
        } catch (Exception $e) {
            $this->logError("Error insertando datos de prueba: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // Método para obtener estadísticas generales
    public function getGeneralStats() {
        try {
            $conn = $this->getConnection();
            
            $stmt = $conn->query("
                SELECT 
                    (SELECT COUNT(*) FROM users) as total_users,
                    (SELECT COUNT(*) FROM contacts) as total_contacts,
                    (SELECT COUNT(*) FROM contacts WHERE email IS NOT NULL AND email != '') as contacts_with_email,
                    (SELECT COUNT(*) FROM contacts WHERE phone IS NOT NULL AND phone != '') as contacts_with_phone
            ");
            
            return $stmt->fetch();
            
        } catch (Exception $e) {
            $this->logError("Error obteniendo estadísticas: " . $e->getMessage());
            return false;
        }
    }

    // Método para hacer backup de datos
    public function backupData() {
        try {
            $conn = $this->getConnection();
            $backupData = [];
            
            // Backup usuarios (sin contraseñas)
            $stmt = $conn->query("SELECT id, username, created_at FROM users");
            $backupData['users'] = $stmt->fetchAll();
            
            // Backup contactos
            $stmt = $conn->query("SELECT * FROM contacts");
            $backupData['contacts'] = $stmt->fetchAll();
            
            $filename = 'backup_' . date('Y-m-d_H-i-s') . '.json';
            file_put_contents($filename, json_encode($backupData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            
            return ['success' => true, 'filename' => $filename];
            
        } catch (Exception $e) {
            $this->logError("Error haciendo backup: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // Método para logging de errores
    private function logError($message) {
        $logFile = __DIR__ . '/../logs/database_errors.log';
        $logDir = dirname($logFile);
        
        // Crear directorio de logs si no existe
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[{$timestamp}] ERROR: {$message}" . PHP_EOL;
        
        file_put_contents($logFile, $logMessage, FILE_APPEND | LOCK_EX);
    }

    // Método para optimizar tablas
    public function optimizeTables() {
        try {
            $conn = $this->getConnection();
            
            $conn->exec("OPTIMIZE TABLE users");
            $conn->exec("OPTIMIZE TABLE contacts");
            
            return ['success' => true, 'message' => 'Tablas optimizadas correctamente'];
            
        } catch (Exception $e) {
            $this->logError("Error optimizando tablas: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}