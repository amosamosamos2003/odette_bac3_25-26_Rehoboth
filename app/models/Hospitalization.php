<?php
/**
 * Modèle Hospitalization
 */

class Hospitalization {
    private $conn;
    private $table = 'hospitalizations';
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * Créer une hospitalisation
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . "
                (hospitalization_number, patient_id, service_id, admission_date, discharge_date,
                 room_number, bed_number, diagnosis, doctor_id, status, notes)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param(
            "siiisssisss",
            $data['hospitalization_number'],
            $data['patient_id'],
            $data['service_id'],
            $data['admission_date'],
            $data['discharge_date'],
            $data['room_number'],
            $data['bed_number'],
            $data['diagnosis'],
            $data['doctor_id'],
            $data['status'],
            $data['notes']
        );
        
        return $stmt->execute() ? $this->conn->insert_id : false;
    }
    
    /**
     * Obtenir les hospitalisations d'un patient
     */
    public function getByPatient($patient_id) {
        $query = "SELECT h.*, 
                 CONCAT(u.full_name) as doctor_name,
                 s.name as service_name
                 FROM " . $this->table . " h
                 LEFT JOIN users u ON h.doctor_id = u.id
                 LEFT JOIN services s ON h.service_id = s.id
                 WHERE h.patient_id = ?
                 ORDER BY h.admission_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $patient_id);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Obtenir toutes les hospitalisations actives
     */
    public function getActive() {
        $query = "SELECT h.*, 
                 CONCAT(p.first_name, ' ', p.last_name) as patient_name,
                 CONCAT(u.full_name) as doctor_name,
                 s.name as service_name
                 FROM " . $this->table . " h
                 LEFT JOIN patients p ON h.patient_id = p.id
                 LEFT JOIN users u ON h.doctor_id = u.id
                 LEFT JOIN services s ON h.service_id = s.id
                 WHERE h.status IN ('Admis', 'Hospitalisé')
                 ORDER BY h.admission_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Générer un numéro hospitalisation unique
     */
    public function generateHospitalizationNumber() {
        $year = date('Y');
        $month = date('m');
        
        $query = "SELECT MAX(CAST(SUBSTRING(hospitalization_number, 4) AS UNSIGNED)) as max_number 
                 FROM " . $this->table . " 
                 WHERE hospitalization_number LIKE ?";
        
        $stmt = $this->conn->prepare($query);
        $prefix = "HOS$year$month%";
        $stmt->bind_param("s", $prefix);
        $stmt->execute();
        
        $result = $stmt->get_result()->fetch_assoc();
        $nextNumber = ($result['max_number'] ?? 0) + 1;
        
        return "HOS" . $year . $month . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}
?>
