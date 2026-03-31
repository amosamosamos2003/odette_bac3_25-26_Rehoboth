<?php
/**
 * Contrôleur pour la gestion des utilisateurs
 */

class UserController extends BaseController {
    
    /**
     * Afficher la liste des utilisateurs
     */
    public function index() {
        try {
            $query = "SELECT id, username, email, full_name, role, department, is_active, created_at FROM users ORDER BY created_at DESC";
            $result = $this->conn->query($query);
            
            if ($result === false) {
                throw new Exception("Erreur de requête: " . $this->conn->error);
            }
            
            $users = [];
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
            
            $this->success('Liste des utilisateurs récupérée', $users);
        } catch (Exception $e) {
            $this->error($e->getMessage());
        }
    }
    
    /**
     * Créer un nouvel utilisateur
     */
    public function create() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $this->error('Méthode HTTP non autorisée');
            }
            
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Validation
            if (empty($data['username']) || empty($data['email']) || empty($data['password']) || empty($data['full_name']) || empty($data['role'])) {
                $this->error('Tous les champs requis doivent être remplis');
            }
            
            // Vérifier l'unicité de l'email et du username
            $check = $this->conn->query("SELECT id FROM users WHERE email = '" . $this->conn->real_escape_string($data['email']) . "' OR username = '" . $this->conn->real_escape_string($data['username']) . "'");
            
            if ($check->num_rows > 0) {
                $this->error('L\'email ou le username existe déjà');
            }
            
            // Hash du mot de passe
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            
            $query = "INSERT INTO users (username, email, password, full_name, role, department, phone, is_active) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, 1)";
            
            $stmt = $this->conn->prepare($query);
            if (!$stmt) {
                throw new Exception("Erreur de préparation: " . $this->conn->error);
            }
            
            $stmt->bind_param(
                "sssssss",
                $data['username'],
                $data['email'],
                $hashedPassword,
                $data['full_name'],
                $data['role'],
                $data['department'] ?? null,
                $data['phone'] ?? null
            );
            
            if ($stmt->execute()) {
                $this->success('Utilisateur créé avec succès', ['id' => $this->conn->insert_id]);
            } else {
                throw new Exception("Erreur lors de l'insertion: " . $stmt->error);
            }
        } catch (Exception $e) {
            $this->error($e->getMessage());
        }
    }
    
    /**
     * Mettre à jour un utilisateur
     */
    public function update($id) {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
                $this->error('Méthode HTTP non autorisée');
            }
            
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Vérifier que l'utilisateur existe
            $check = $this->conn->query("SELECT id FROM users WHERE id = $id");
            if ($check->num_rows === 0) {
                $this->error('Utilisateur non trouvé');
            }
            
            // Construire la requête UPDATE dynamiquement
            $updates = [];
            $params = [];
            $types = '';
            
            if (!empty($data['full_name'])) {
                $updates[] = "full_name = ?";
                $params[] = $data['full_name'];
                $types .= 's';
            }
            
            if (!empty($data['department'])) {
                $updates[] = "department = ?";
                $params[] = $data['department'];
                $types .= 's';
            }
            
            if (!empty($data['phone'])) {
                $updates[] = "phone = ?";
                $params[] = $data['phone'];
                $types .= 's';
            }
            
            if (!empty($data['role'])) {
                $updates[] = "role = ?";
                $params[] = $data['role'];
                $types .= 's';
            }
            
            if (isset($data['is_active'])) {
                $updates[] = "is_active = ?";
                $params[] = $data['is_active'] ? 1 : 0;
                $types .= 'i';
            }
            
            if (empty($updates)) {
                $this->error('Aucune donnée à mettre à jour');
            }
            
            $params[] = $id;
            $types .= 'i';
            
            $query = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?";
            
            $stmt = $this->conn->prepare($query);
            if (!$stmt) {
                throw new Exception("Erreur de préparation: " . $this->conn->error);
            }
            
            $stmt->bind_param($types, ...$params);
            
            if ($stmt->execute()) {
                $this->success('Utilisateur mis à jour avec succès');
            } else {
                throw new Exception("Erreur lors de la mise à jour: " . $stmt->error);
            }
        } catch (Exception $e) {
            $this->error($e->getMessage());
        }
    }
    
    /**
     * Supprimer un utilisateur
     */
    public function delete($id) {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
                $this->error('Méthode HTTP non autorisée');
            }
            
            // Vérifier que l'utilisateur existe
            $check = $this->conn->query("SELECT id FROM users WHERE id = $id");
            if ($check->num_rows === 0) {
                $this->error('Utilisateur non trouvé');
            }
            
            $query = "DELETE FROM users WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            
            if (!$stmt) {
                throw new Exception("Erreur de préparation: " . $this->conn->error);
            }
            
            $stmt->bind_param('i', $id);
            
            if ($stmt->execute()) {
                $this->success('Utilisateur supprimé avec succès');
            } else {
                throw new Exception("Erreur lors de la suppression: " . $stmt->error);
            }
        } catch (Exception $e) {
            $this->error($e->getMessage());
        }
    }
    
    /**
     * Récupérer les détails d'un utilisateur
     */
    public function getById($id) {
        try {
            $query = "SELECT id, username, email, full_name, role, department, phone, is_active, created_at, last_login FROM users WHERE id = $id";
            $result = $this->conn->query($query);
            
            if ($result === false) {
                throw new Exception("Erreur de requête: " . $this->conn->error);
            }
            
            if ($result->num_rows === 0) {
                $this->error('Utilisateur non trouvé');
            }
            
            $user = $result->fetch_assoc();
            $this->success('Utilisateur récupéré', $user);
        } catch (Exception $e) {
            $this->error($e->getMessage());
        }
    }
}
?>
