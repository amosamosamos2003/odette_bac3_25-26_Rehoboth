<?php
/**
 * Contrôleur d'authentification
 */

require_once APP_PATH . '/app/controllers/BaseController.php';
require_once APP_PATH . '/app/models/User.php';

class AuthController extends BaseController {
    private $userModel;
    
    public function __construct() {
        parent::__construct();
        $this->userModel = new User($this->conn);
    }
    
    /**
     * Connexion utilisateur
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents("php://input"), true) ?? $_POST;
            
            $username = $data['username'] ?? '';
            $password = $data['password'] ?? '';
            
            if (empty($username) || empty($password)) {
                $this->error('Identifiant ou mot de passe requis');
            }
            
            $user = $this->userModel->authenticate($username, $password);
            
            if ($user) {
                // Démarrer la session
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['email'] = $user['email'];
                
                // Mettre à jour le dernier accès
                $this->userModel->updateLastLogin($user['id']);
                
                $this->success('Connexion réussie', $user);
            } else {
                $this->error('Identifiant ou mot de passe incorrect');
            }
        }
    }
    
    /**
     * Déconnexion
     */
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        session_destroy();
        $this->success('Déconnexion réussie');
    }
    
    /**
     * Vérifier la session actuelle
     */
    public function checkSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (isset($_SESSION['user_id'])) {
            $this->success('Session active', $_SESSION);
        } else {
            http_response_code(401);
            $this->error('Pas de session active');
        }
    }
}
?>
