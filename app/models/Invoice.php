<?php
/**
 * Modèle Invoice (Facture)
 */

class Invoice {
    private $conn;
    private $table = 'invoices';
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * Créer une facture
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . "
                (invoice_number, patient_id, invoice_date, due_date, status, 
                 subtotal, discount_amount, discount_percentage, tax_amount, 
                 total_amount, amount_paid, amount_due, payment_method, notes, created_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param(
            "sidsddddddddssi",
            $data['invoice_number'],
            $data['patient_id'],
            $data['invoice_date'],
            $data['due_date'],
            $data['status'],
            $data['subtotal'],
            $data['discount_amount'],
            $data['discount_percentage'],
            $data['tax_amount'],
            $data['total_amount'],
            $data['amount_paid'],
            $data['amount_due'],
            $data['payment_method'],
            $data['notes'],
            $data['created_by']
        );
        
        return $stmt->execute() ? $this->conn->insert_id : false;
    }
    
    /**
     * Ajouter un détail de facture
     */
    public function addDetail($invoice_id, $data) {
        $query = "INSERT INTO invoice_details
                (invoice_id, service_id, consultation_id, hospitalization_id, 
                 surgical_procedure_id, pharmacy_item_id, description, quantity, 
                 unit_price, total_price)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bind_param(
            "iiiiiisidD",
            $invoice_id,
            $data['service_id'] ?? null,
            $data['consultation_id'] ?? null,
            $data['hospitalization_id'] ?? null,
            $data['surgical_procedure_id'] ?? null,
            $data['pharmacy_item_id'] ?? null,
            $data['description'],
            $data['quantity'],
            $data['unit_price'],
            $data['total_price']
        );
        
        return $stmt->execute();
    }
    
    /**
     * Obtenir une facture avec ses détails
     */
    public function getInvoiceWithDetails($invoice_id) {
        // Obtenir les informations de la facture
        $query = "SELECT inv.*, 
                 p.patient_number, CONCAT(p.first_name, ' ', p.last_name) as patient_name,
                 p.phone as patient_phone, p.email as patient_email, p.address, p.city,
                 u.full_name as created_by_name
                 FROM " . $this->table . " as inv
                 LEFT JOIN patients p ON inv.patient_id = p.id
                 LEFT JOIN users u ON inv.created_by = u.id
                 WHERE inv.id = ? LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $invoice_id);
        $stmt->execute();
        $invoice = $stmt->get_result()->fetch_assoc();
        
        if (!$invoice) {
            return null;
        }
        
        // Obtenir les détails
        $detailQuery = "SELECT * FROM invoice_details WHERE invoice_id = ? ORDER BY id ASC";
        $detailStmt = $this->conn->prepare($detailQuery);
        $detailStmt->bind_param("i", $invoice_id);
        $detailStmt->execute();
        
        $invoice['details'] = $detailStmt->get_result()->fetch_all(MYSQLI_ASSOC);
        
        return $invoice;
    }
    
    /**
     * Obtenir les factures d'un patient
     */
    public function getByPatient($patient_id, $limit = 50, $offset = 0) {
        $query = "SELECT id, invoice_number, invoice_date, status, total_amount, amount_paid, amount_due, created_at
                 FROM " . $this->table . "
                 WHERE patient_id = ?
                 ORDER BY invoice_date DESC
                 LIMIT ? OFFSET ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("iii", $patient_id, $limit, $offset);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Obtenir toutes les factures avec filtres sécurisés
     */
    public function getAll($limit = 50, $offset = 0, $filters = []) {
        $query = "SELECT inv.id, inv.invoice_number, inv.invoice_date, inv.status, 
                 inv.total_amount, inv.amount_paid, inv.amount_due, 
                 CONCAT(p.first_name, ' ', p.last_name) as patient_name
                 FROM " . $this->table . " as inv
                 LEFT JOIN patients p ON inv.patient_id = p.id
                 WHERE 1=1";
        
        $params = [];
        $types = "";
        
        // Valider et ajouter le filtre de statut
        if (isset($filters['status']) && !empty($filters['status'])) {
            $valid_statuses = ['Brouillon', 'Émise', 'Payée', 'Partiellement payée', 'Annulée'];
            if (in_array($filters['status'], $valid_statuses)) {
                $query .= " AND inv.status = ?";
                $params[] = $filters['status'];
                $types .= "s";
            }
        }
        
        // Ajouter le filtre de date de début
        if (isset($filters['date_from']) && !empty($filters['date_from'])) {
            $query .= " AND inv.invoice_date >= ?";
            $params[] = $filters['date_from'];
            $types .= "s";
        }
        
        // Ajouter le filtre de date de fin
        if (isset($filters['date_to']) && !empty($filters['date_to'])) {
            $query .= " AND inv.invoice_date <= ?";
            $params[] = $filters['date_to'];
            $types .= "s";
        }
        
        $query .= " ORDER BY inv.invoice_date DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        $types .= "ii";
        
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return [];
        }
        
        // Utiliser call_user_func_array pour bind_param avec un nombre variable de paramètres
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Mettre à jour le statut de la facture
     */
    public function updateStatus($invoice_id, $status) {
        $valid_statuses = ['Brouillon', 'Émise', 'Payée', 'Partiellement payée', 'Annulée'];
        
        if (!in_array($status, $valid_statuses)) {
            return false;
        }
        
        $query = "UPDATE " . $this->table . " SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("si", $status, $invoice_id);
        
        return $stmt->execute();
    }
    
    /**
     * Générer un numéro facture unique
     */
    public function generateInvoiceNumber() {
        $year = date('Y');
        $month = date('m');
        
        $query = "SELECT MAX(CAST(SUBSTRING(invoice_number, 8) AS UNSIGNED)) as max_number 
                 FROM " . $this->table . " 
                 WHERE invoice_number LIKE ?";
        
        $stmt = $this->conn->prepare($query);
        $prefix = "FAC$year$month%";
        $stmt->bind_param("s", $prefix);
        $stmt->execute();
        
        $result = $stmt->get_result()->fetch_assoc();
        $nextNumber = ($result['max_number'] ?? 0) + 1;
        
        return "FAC" . $year . $month . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}
?>
