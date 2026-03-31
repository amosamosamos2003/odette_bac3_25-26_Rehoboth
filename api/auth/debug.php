<?php
/**
 * Script de debug pour tracer le flux de la requête POST
 * Accédez à: http://localhost/rehoboth_facturation/api/auth/login avec POST
 */

// Créer un fichier de log pour tracer les requêtes
$log_file = __DIR__ . '/debug_login.log';

// Fonction pour logger
function debug_log($message) {
    global $log_file;
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] $message\n";
    file_put_contents($log_file, $log_message, FILE_APPEND);
}

// Démarrer le logging
debug_log("=== NOUVELLE REQUÊTE ===");
debug_log("REQUEST_METHOD: " . $_SERVER['REQUEST_METHOD']);
debug_log("REQUEST_URI: " . $_SERVER['REQUEST_URI']);
debug_log("SCRIPT_NAME: " . $_SERVER['SCRIPT_NAME']);
debug_log("SCRIPT_FILENAME: " . $_SERVER['SCRIPT_FILENAME']);
debug_log("PHP_SELF: " . $_SERVER['PHP_SELF']);

// Vérifier les headers
debug_log("Content-Type: " . ($_SERVER['CONTENT_TYPE'] ?? 'Non défini'));
debug_log("Content-Length: " . ($_SERVER['CONTENT_LENGTH'] ?? 'Non défini'));

// Lire le body
$input = file_get_contents("php://input");
debug_log("Body length: " . strlen($input));
debug_log("Body content: " . $input);

// Décoder le JSON
$data = json_decode($input, true);
debug_log("JSON decode error: " . json_last_error_msg());
debug_log("Decoded data: " . print_r($data, true));

// Vérifier la session
debug_log("Session status: " . session_status());
debug_log("Session ID: " . (session_id() ?: 'Non défini'));

// Inclure la configuration
define('APP_PATH', __DIR__);
require_once APP_PATH . '/app/config/database.php';

debug_log("DB Connection: " . ($conn !== null ? 'OK' : 'FAILED'));
if ($conn === null) {
    debug_log("DB Error: " . $db_connection_error);
}

// Inclure les modèles et contrôleurs
require_once APP_PATH . '/app/controllers/BaseController.php';
require_once APP_PATH . '/app/models/User.php';
require_once APP_PATH . '/app/controllers/AuthController.php';

debug_log("Controllers loaded successfully");

// Créer le contrôleur
try {
    $ctrl = new AuthController();
    debug_log("AuthController instantiated");
    
    // Appeler la méthode login
    debug_log("Calling login method");
    $ctrl->login();
} catch (Exception $e) {
    debug_log("Exception: " . $e->getMessage());
    debug_log("Stack trace: " . $e->getTraceAsString());
}

debug_log("=== FIN REQUÊTE ===");
?>
