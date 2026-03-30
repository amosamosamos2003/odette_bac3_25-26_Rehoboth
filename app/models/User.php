<?php
/**
 * Modèle utilisateur
 */

class User {
    private $conn;
    private $table = 'users';
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * Authentifier un utilisateur
     */
    public function authenticate($username, $password) {
        $query = "SELECT * FROM " . $this->table . " WHERE username = ? AND is_active = TRUE LIMIT 1";
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Vérifier le mot de passe
            if (hash('sha256', $password) === $user['password'] || 
                password_verify($password, $user['password'])) {
                
                unset($user['password']);
                return $user;
            }
        }
        
        return false;
    }
    
    /**
     * Mettre à jour la connexion
     */
    public function updateLastLogin($user_id) {
        $query = "UPDATE " . $this->table . " SET last_login = NOW() WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        return $stmt->execute();
    }
    
    /**
     * Créer un nouvel utilisateur
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . "
                (username, email, password, full_name, role, department, phone, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        // Hash le mot de passe
        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
        
        $stmt->bind_param(
            "sssssssi",
            $data['username'],
            $data['email'],
            $hashedPassword,
            $data['full_name'],
            $data['role'],
            $data['department'],
            $data['phone'],
            $active
        );
        
        $active = 1;
        
        return $stmt->execute();
    }
    
    /**
     * Obtenir un utilisateur par ID
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            unset($user['password']);
            return $user;
        }
        
        return false;
    }
    
    /**
     * Obtenir tous les utilisateurs
     */
    public function getAll($limit = 50, $offset = 0) {
        $query = "SELECT id, username, email, full_name, role, department, phone, is_active, created_at 
                 FROM " . $this->table . " 
                 ORDER BY created_at DESC 
                 LIMIT ? OFFSET ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>
