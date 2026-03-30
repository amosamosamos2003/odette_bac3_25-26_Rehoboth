<?php
/**
 * Contrôleur Patients
 */

require_once APP_PATH . '/app/controllers/BaseController.php';
require_once APP_PATH . '/app/models/Patient.php';

class PatientController extends BaseController {
    private $patientModel;
    
    public function __construct() {
        parent::__construct();
        $this->patientModel = new Patient($this->conn);
    }
    
    /**
     * Créer un nouveau patient
     */
    public function create() {
        $this->checkAuth();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents("php://input"), true) ?? $_POST;
            
            // Générer le numéro patient
            $data['patient_number'] = $this->patientModel->generatePatientNumber();
            
            if ($this->patientModel->create($data)) {
                $this->success('Patient créé avec succès', ['patient_number' => $data['patient_number']]);
            } else {
                $this->error('Erreur lors de la création du patient');
            }
        }
    }
    
    /**
     * Obtenir un patient
     */
    public function getById($id) {
        $this->checkAuth();
        
        $patient = $this->patientModel->getById($id);
        
        if ($patient) {
            $this->success('Patient trouvé', $patient);
        } else {
            http_response_code(404);
            $this->error('Patient non trouvé');
        }
    }
    
    /**
     * Obtenir tous les patients
     */
    public function getAll() {
        $this->checkAuth();
        
        $limit = $_GET['limit'] ?? 50;
        $offset = $_GET['offset'] ?? 0;
        
        $patients = $this->patientModel->getAll($limit, $offset);
        
        $this->success('Patients récupérés', $patients);
    }
    
    /**
     * Rechercher un patient
     */
    public function search() {
        $this->checkAuth();
        
        $keyword = $_GET['q'] ?? '';
        
        if (empty($keyword)) {
            $this->error('Mot-clé de recherche requis');
        }
        
        $patients = $this->patientModel->search($keyword);
        
        $this->success('Résultats de recherche', $patients);
    }
    
    /**
     * Mettre à jour un patient
     */
    public function update($id) {
        $this->checkAuth();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PUT') {
            $data = json_decode(file_get_contents("php://input"), true) ?? $_POST;
            
            if ($this->patientModel->update($id, $data)) {
                $this->success('Patient mis à jour avec succès');
            } else {
                $this->error('Erreur lors de la mise à jour du patient');
            }
        }
    }
}
?>
