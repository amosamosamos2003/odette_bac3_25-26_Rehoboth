<?php
/**
 * Endpoint de test d'authentification avec debug complet
 * Accédez à: http://localhost/rehoboth_facturation/api/auth/test
 * 
 * Simule exactement la même logique que le login mais avec du debug
 */

define('APP_PATH', dirname(dirname(dirname(__FILE__))));
require_once APP_PATH . '/app/config/database.php';
require_once APP_PATH . '/app/models/User.php';

// Debug: Enregistrer tout
$debug = [
    'timestamp' => date('Y-m-d H:i:s'),
    'method' => $_SERVER['REQUEST_METHOD'],
    'content_type' => $_SERVER['CONTENT_TYPE'] ?? 'Pas défini',
    'php_input_raw' => null,
    'json_decoded' => null,
    'post_data' => $_POST,
    'username' => null,
    'password' => null,
    'db_connected' => $conn !== null,
    'db_error' => $db_connection_error,
    'user_found' => false,
    'password_verification' => null,
    'final_result' => null,
    'errors' => []
];

// Test 1: Lecture des données
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Essayer de lire le JSON
    $raw_input = file_get_contents("php://input");
    $debug['php_input_raw'] = substr($raw_input, 0, 200); // Premiers 200 caractères
    
    // Décoder le JSON
    $json_data = json_decode($raw_input, true);
    $debug['json_decoded'] = $json_data;
    
    // Obtenir les données
    $data = $json_data ?? $_POST;
    $debug['data_used'] = $data;
    
    $username = $data['username'] ?? null;
    $password = $data['password'] ?? null;
    
    $debug['username'] = $username;
    $debug['password'] = $password ? '***' : null; // Ne pas afficher le vrai mot de passe
    
    // Test 2: Vérifier la base de données
    if ($conn === null) {
        $debug['errors'][] = "❌ Connexion base de données échouée: " . $db_connection_error;
    } else {
        // Test 3: Vérifier si la table existe
        $result = $conn->query("SHOW TABLES LIKE 'users'");
        if ($result === false) {
            $debug['errors'][] = "❌ Erreur SQL: " . $conn->error;
        } elseif ($result->num_rows === 0) {
            $debug['errors'][] = "❌ La table 'users' n'existe pas";
        } else {
            // Test 4: Chercher l'utilisateur
            if (empty($username) || empty($password)) {
                $debug['errors'][] = "❌ Username ou password manquant";
            } else {
                try {
                    $userModel = new User($conn);
                    $user = $userModel->authenticate($username, $password);
                    
                    if ($user) {
                        $debug['user_found'] = true;
                        $debug['password_verification'] = 'SUCCESS';
                        $debug['final_result'] = "✅ Authentification réussie!";
                        $debug['user_data'] = $user;
                    } else {
                        $debug['password_verification'] = 'FAILED';
                        $debug['errors'][] = "❌ Authentification échouée - identifiants incorrects";
                        
                        // Faire un debug plus poussé
                        $stmt = $conn->prepare("SELECT username, email FROM users WHERE username = ?");
                        if ($stmt) {
                            $stmt->bind_param("s", $username);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            if ($result->num_rows === 0) {
                                $debug['errors'][] = "→ Utilisateur '$username' n'existe pas en base";
                                $debug['errors'][] = "→ Utilisateurs disponibles:";
                                $all_users = $conn->query("SELECT username, id FROM users");
                                while ($row = $all_users->fetch_assoc()) {
                                    $debug['errors'][] = "  - " . $row['username'] . " (ID: " . $row['id'] . ")";
                                }
                            } else {
                                $debug['errors'][] = "→ Utilisateur '$username' existe mais mot de passe incorrect";
                                $debug['errors'][] = "→ Vérifiez votre mot de passe";
                            }
                            $stmt->close();
                        }
                    }
                } catch (Exception $e) {
                    $debug['errors'][] = "❌ Exception: " . $e->getMessage();
                }
            }
        }
    }
}

// Retourner le debug en JSON
header('Content-Type: application/json; charset=utf-8');
http_response_code(200);
echo json_encode($debug, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
