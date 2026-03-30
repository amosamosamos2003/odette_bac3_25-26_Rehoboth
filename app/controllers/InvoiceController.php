<?php
/**
 * Contrôleur Factures
 */

require_once APP_PATH . '/app/controllers/BaseController.php';
require_once APP_PATH . '/app/models/Invoice.php';

class InvoiceController extends BaseController {
    private $invoiceModel;
    
    public function __construct() {
        parent::__construct();
        $this->invoiceModel = new Invoice($this->conn);
    }
    
    /**
     * Créer une facture
     */
    public function create() {
        $this->checkRoles(['admin', 'accountant']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents("php://input"), true) ?? $_POST;
            
            if (!isset($data['patient_id'])) {
                $this->error('Patient ID requis');
            }
            
            // Générer le numéro de facture
            $data['invoice_number'] = $this->invoiceModel->generateInvoiceNumber();
            $data['invoice_date'] = $data['invoice_date'] ?? date('Y-m-d');
            $data['due_date'] = $data['due_date'] ?? date('Y-m-d', strtotime('+30 days'));
            $data['status'] = 'Brouillon';
            $data['created_by'] = $_SESSION['user_id'];
            
            $invoice_id = $this->invoiceModel->create($data);
            
            if ($invoice_id) {
                // Ajouter les détails de la facture
                if (isset($data['items']) && is_array($data['items'])) {
                    foreach ($data['items'] as $item) {
                        $this->invoiceModel->addDetail($invoice_id, $item);
                    }
                }
                
                $this->success('Facture créée avec succès', ['invoice_id' => $invoice_id, 'invoice_number' => $data['invoice_number']]);
            } else {
                $this->error('Erreur lors de la création de la facture');
            }
        }
    }
    
    /**
     * Obtenir une facture avec ses détails
     */
    public function getById($id) {
        $this->checkAuth();
        
        $invoice = $this->invoiceModel->getInvoiceWithDetails($id);
        
        if ($invoice) {
            $this->success('Facture trouvée', $invoice);
        } else {
            http_response_code(404);
            $this->error('Facture non trouvée');
        }
    }
    
    /**
     * Obtenir les factures d'un patient
     */
    public function getByPatient($patient_id) {
        $this->checkAuth();
        
        $limit = $_GET['limit'] ?? 50;
        $offset = $_GET['offset'] ?? 0;
        
        $invoices = $this->invoiceModel->getByPatient($patient_id, $limit, $offset);
        
        $this->success('Factures du patient', $invoices);
    }
    
    /**
     * Obtenir toutes les factures
     */
    public function getAll() {
        $this->checkAuth();
        
        $limit = $_GET['limit'] ?? 50;
        $offset = $_GET['offset'] ?? 0;
        
        $filters = [
            'status' => $_GET['status'] ?? null,
            'date_from' => $_GET['date_from'] ?? null,
            'date_to' => $_GET['date_to'] ?? null
        ];
        
        $invoices = $this->invoiceModel->getAll($limit, $offset, $filters);
        
        $this->success('Factures récupérées', $invoices);
    }
    
    /**
     * Mettre à jour le statut d'une facture
     */
    public function updateStatus($id) {
        $this->checkRoles(['admin', 'accountant']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PUT') {
            $data = json_decode(file_get_contents("php://input"), true) ?? $_POST;
            
            if (!isset($data['status'])) {
                $this->error('Statut requis');
            }
            
            if ($this->invoiceModel->updateStatus($id, $data['status'])) {
                $this->success('Statut de la facture mis à jour');
            } else {
                $this->error('Erreur lors de la mise à jour');
            }
        }
    }
}
?>
