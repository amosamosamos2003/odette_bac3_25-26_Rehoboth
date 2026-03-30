<?php
/**
 * Modèle Consultation
 */

class Consultation {
    private $conn;
    private $table = 'consultations';
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * Créer une consultation
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . "
                (consultation_number, patient_id, service_id, doctor_id, consultation_type, 
                 consultation_date, diagnosis, treatment_plan, status, notes)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param(
            "siisssssss",
            $data['consultation_number'],
            $data['patient_id'],
            $data['service_id'],
            $data['doctor_id'],
            $data['consultation_type'],
            $data['consultation_date'],
            $data['diagnosis'],
            $data['treatment_plan'],
            $data['status'],
            $data['notes']
        );
        
        return $stmt->execute() ? $this->conn->insert_id : false;
    }
    
    /**
     * Obtenir toutes les consultations d'un patient
     */
    public function getByPatient($patient_id, $limit = 50, $offset = 0) {
        $query = "SELECT c.*, 
                 CONCAT(u.full_name) as doctor_name,
                 s.name as service_name
                 FROM " . $this->table . " c
                 LEFT JOIN users u ON c.doctor_id = u.id
                 LEFT JOIN services s ON c.service_id = s.id
                 WHERE c.patient_id = ?
                 ORDER BY c.consultation_date DESC
                 LIMIT ? OFFSET ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("iii", $patient_id, $limit, $offset);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Obtenir une consultation par ID
     */
    public function getById($id) {
        $query = "SELECT c.*, 
                 CONCAT(u.full_name) as doctor_name,
                 s.name as service_name
                 FROM " . $this->table . " c
                 LEFT JOIN users u ON c.doctor_id = u.id
                 LEFT JOIN services s ON c.service_id = s.id
                 WHERE c.id = ? LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_assoc();
    }
    
    /**
     * Générer un numéro consultation unique
     */
    public function generateConsultationNumber() {
        $year = date('Y');
        $month = date('m');
        
        $query = "SELECT MAX(CAST(SUBSTRING(consultation_number, 8) AS UNSIGNED)) as max_number 
                 FROM " . $this->table . " 
                 WHERE consultation_number LIKE ?";
        
        $stmt = $this->conn->prepare($query);
        $prefix = "CONS$year$month%";
        $stmt->bind_param("s", $prefix);
        $stmt->execute();
        
        $result = $stmt->get_result()->fetch_assoc();
        $nextNumber = ($result['max_number'] ?? 0) + 1;
        
        return "CONS" . $year . $month . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}
?>
