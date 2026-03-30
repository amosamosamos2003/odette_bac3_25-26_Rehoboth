<?php
/**
 * Modèle Patient
 */

class Patient {
    private $conn;
    private $table = 'patients';
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * Créer un patient
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . "
                (patient_number, first_name, last_name, date_of_birth, gender, phone, email, 
                 address, city, id_type, id_number, insurance_number, insurance_provider,
                 emergency_contact_name, emergency_contact_phone, medical_history, allergies)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param(
            "sssssssssssssssss",
            $data['patient_number'],
            $data['first_name'],
            $data['last_name'],
            $data['date_of_birth'],
            $data['gender'],
            $data['phone'],
            $data['email'],
            $data['address'],
            $data['city'],
            $data['id_type'],
            $data['id_number'],
            $data['insurance_number'],
            $data['insurance_provider'],
            $data['emergency_contact_name'],
            $data['emergency_contact_phone'],
            $data['medical_history'],
            $data['allergies']
        );
        
        return $stmt->execute();
    }
    
    /**
     * Obtenir un patient par ID
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_assoc();
    }
    
    /**
     * Obtenir tous les patients
     */
    public function getAll($limit = 50, $offset = 0) {
        $query = "SELECT id, patient_number, CONCAT(first_name, ' ', last_name) as full_name, 
                 date_of_birth, gender, phone, email, status, created_at
                 FROM " . $this->table . " 
                 ORDER BY created_at DESC 
                 LIMIT ? OFFSET ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Rechercher un patient
     */
    public function search($keyword) {
        $query = "SELECT id, patient_number, CONCAT(first_name, ' ', last_name) as full_name, 
                 date_of_birth, gender, phone, email, status
                 FROM " . $this->table . " 
                 WHERE first_name LIKE ? OR last_name LIKE ? OR patient_number LIKE ? OR phone LIKE ?
                 ORDER BY created_at DESC 
                 LIMIT 50";
        
        $stmt = $this->conn->prepare($query);
        $search = "%" . $keyword . "%";
        $stmt->bind_param("ssss", $search, $search, $search, $search);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Mettre à jour un patient
     */
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " SET
                 first_name = ?, last_name = ?, date_of_birth = ?, gender = ?,
                 phone = ?, email = ?, address = ?, city = ?,
                 insurance_number = ?, insurance_provider = ?,
                 emergency_contact_name = ?, emergency_contact_phone = ?,
                 medical_history = ?, allergies = ?
                 WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bind_param(
            "sssssssssssssi",
            $data['first_name'],
            $data['last_name'],
            $data['date_of_birth'],
            $data['gender'],
            $data['phone'],
            $data['email'],
            $data['address'],
            $data['city'],
            $data['insurance_number'],
            $data['insurance_provider'],
            $data['emergency_contact_name'],
            $data['emergency_contact_phone'],
            $data['medical_history'],
            $data['allergies'],
            $id
        );
        
        return $stmt->execute();
    }
    
    /**
     * Générer un numéro patient unique
     */
    public function generatePatientNumber() {
        $year = date('Y');
        $month = date('m');
        
        $query = "SELECT MAX(CAST(SUBSTRING(patient_number, 8) AS UNSIGNED)) as max_number 
                 FROM " . $this->table . " 
                 WHERE patient_number LIKE ?";
        
        $stmt = $this->conn->prepare($query);
        $prefix = "$year$month%";
        $stmt->bind_param("s", $prefix);
        $stmt->execute();
        
        $result = $stmt->get_result()->fetch_assoc();
        $nextNumber = ($result['max_number'] ?? 0) + 1;
        
        return $year . $month . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}
?>
