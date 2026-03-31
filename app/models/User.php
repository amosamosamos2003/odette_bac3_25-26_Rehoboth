<?php
/**
 * Modèle utilisateur
 */

class User {
    private $conn;
    private $table = 'users';
    
    public function __construct($conn) {
        if ($conn === null) {
            throw new Exception('Connexion base de données invalide');
        }
        $this->conn = $conn;
    }
    
    /**
     * Authentifier un utilisateur
     */
    public function authenticate($username, $password) {
        // DEBUG: Enregistrer les tentatives de connexion
        error_log("[AUTH] Tentative de connexion - Username: $username");
        
        // Chercher d'abord l'utilisateur SANS la condition is_active
        $query = "SELECT * FROM " . $this->table . " WHERE username = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            error_log("[AUTH] Erreur préparation: " . $this->conn->error);
            return false;
        }
        
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        error_log("[AUTH] Résultat query - Rows: " . $result->num_rows);
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            error_log("[AUTH] User trouvé - ID: " . $user['id'] . ", Username: " . $user['username'] . ", Active: " . $user['is_active']);
            
            // Vérifier que l'utilisateur est actif
            if (!$user['is_active']) {
                error_log("[AUTH] ❌ Utilisateur inactif!");
                return false;
            }
            
            error_log("[AUTH] Hash en base: " . substr($user['password'], 0, 20) . "...");
            
            // Vérifier le mot de passe avec bcrypt
            if (password_verify($password, $user['password'])) {
                error_log("[AUTH] ✅ Mot de passe correct!");
                unset($user['password']);
                return $user;
            } else {
                error_log("[AUTH] ❌ Mot de passe incorrect!");
                // DEBUG extra: essayer de vérifier avec le mot de passe en clair aussi
                if ($user['password'] === $password) {
                    error_log("[AUTH] ⚠️ Mot de passe EN CLAIR correspondrait!");
                }
                return false;
            }
        } else {
            error_log("[AUTH] ❌ Utilisateur non trouvé! Recherche pour: '$username'");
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
        // Par défaut, l'utilisateur est inactif jusqu'à ce qu'il soit activé par un administrateur
        $active = 0;
        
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
