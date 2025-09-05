<?php
session_start();
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Contact.php';

class ContactController {
    private $db;
    private $contact;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->contact = new Contact($this->db);
    }

    public function create($user_id, $name, $email, $phone, $notes) {
        // Validaciones
        if (empty(trim($name))) {
            return ['success' => false, 'message' => 'El nombre es requerido'];
        }

        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'El email no es válido'];
        }

        $this->contact->user_id = $user_id;
        $this->contact->name = $name;
        $this->contact->email = $email;
        $this->contact->phone = $phone;
        $this->contact->notes = $notes;
        
        if ($this->contact->create()) {
            return ['success' => true, 'message' => 'Contacto creado exitosamente'];
        } else {
            return ['success' => false, 'message' => 'Error al crear contacto'];
        }
    }

    public function getAll($user_id, $search = '') {
        return $this->contact->readAll($user_id, $search);
    }

    public function getOne($id) {
        $this->contact->id = $id;
        $contact = $this->contact->readOne();
        
        // Verificar que el contacto pertenece al usuario actual
        if ($contact && isset($_SESSION['user_id']) && $contact['user_id'] != $_SESSION['user_id']) {
            return null; // No autorizado
        }
        
        return $contact;
    }

    public function update($id, $name, $email, $phone, $notes) {
        // Validaciones
        if (empty(trim($name))) {
            return ['success' => false, 'message' => 'El nombre es requerido'];
        }

        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'El email no es válido'];
        }

        $this->contact->id = $id;
        $this->contact->name = $name;
        $this->contact->email = $email;
        $this->contact->phone = $phone;
        $this->contact->notes = $notes;
        
        if ($this->contact->update()) {
            return ['success' => true, 'message' => 'Contacto actualizado exitosamente'];
        } else {
            return ['success' => false, 'message' => 'Error al actualizar contacto'];
        }
    }

    public function delete($id) {
        $this->contact->id = $id;
        
        if ($this->contact->delete()) {
            return ['success' => true, 'message' => 'Contacto eliminado exitosamente'];
        } else {
            return ['success' => false, 'message' => 'Error al eliminar contacto'];
        }
    }

    public function getUserStats($user_id) {
        return $this->contact->getUserStats($user_id);
    }

    // Exportar contactos a CSV
    public function exportToCSV($user_id) {
        $stmt = $this->getAll($user_id);
        $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $filename = 'contactos_' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);
        
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Encabezados
        fputcsv($output, ['Nombre', 'Email', 'Teléfono', 'Notas', 'Fecha Creación']);
        
        // Datos
        foreach ($contacts as $contact) {
            fputcsv($output, [
                $contact['name'],
                $contact['email'],
                $contact['phone'],
                $contact['notes'],
                $contact['created_at']
            ]);
        }
        
        fclose($output);
        exit;
    }
}