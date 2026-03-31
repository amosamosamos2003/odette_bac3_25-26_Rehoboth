<?php
/**
 * Classe de base pour la gestion des requêtes API
 */

class BaseController {
    protected $conn;
    
    public function __construct() {
        global $conn, $db_connection_error;
        
        if ($conn === null) {
            http_response_code(503);
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'error',
                'message' => $db_connection_error ?? 'Erreur de connexion à la base de données'
            ]);
            exit;
        }
        
        $this->conn = $conn;
    }
    
    /**
     * Retourner une réponse JSON
     */
    protected function response($status, $message, $data = null) {
        header('Content-Type: application/json');
        $response = [
            'status' => $status,
            'message' => $message,
            'data' => $data
        ];
        echo json_encode($response);
        exit;
    }
    
    /**
     * Retourner une réponse de succès
     */
    protected function success($message, $data = null) {
        $this->response('success', $message, $data);
    }
    
    /**
     * Retourner une réponse d'erreur
     */
    protected function error($message, $data = null) {
        http_response_code(400);
        $this->response('error', $message, $data);
    }
    
    /**
     * Vérifier l'authentification
     */
    protected function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            $this->response('error', 'Non authentifié');
        }
    }
    
    /**
     * Vérifier les permissions
     */
    protected function checkRole($required_role) {
        $this->checkAuth();
        
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== $required_role) {
            http_response_code(403);
            $this->response('error', 'Accès refusé');
        }
    }
    
    /**
     * Vérifier les rôles autorisés
     */
    protected function checkRoles($allowed_roles = []) {
        $this->checkAuth();
        
        if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
            http_response_code(403);
            $this->response('error', 'Accès refusé');
        }
    }
}
?>
