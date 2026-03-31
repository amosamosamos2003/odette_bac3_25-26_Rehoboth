<?php
/**
 * Point d'entrée principal de l'application
 * Routeur central
 */

// Créer un fichier de log pour tracer les requêtes
$log_file = __DIR__ . '/debug_router.log';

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

// Gestion d'erreurs globale
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    debug_log("PHP Error [$errno]: $errstr in $errfile:$errline");
    
    // Ignorer les notices et warnings en production
    if ($errno === E_NOTICE || $errno === E_WARNING) {
        return false;
    }
    
    error_log("[PHP Error] $errstr in $errfile:$errline");
    
    // Vérifier si des headers ont déjà été envoyés
    if (!headers_sent()) {
        header('Content-Type: application/json');
        http_response_code(500);
    }
    
    echo json_encode(['status' => 'error', 'message' => 'Erreur serveur interne']);
    exit;
});

set_exception_handler(function($exception) {
    debug_log("Exception: " . $exception->getMessage());
    
    error_log("[Exception] " . $exception->getMessage());
    
    // Vérifier si des headers ont déjà été envoyés
    if (!headers_sent()) {
        header('Content-Type: application/json');
        http_response_code(500);
    }
    
    echo json_encode(['status' => 'error', 'message' => 'Erreur serveur interne']);
    exit;
});

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Définir le répertoire racine
define('APP_PATH', __DIR__);

// Inclure la configuration
require_once APP_PATH . '/app/config/database.php';

debug_log("DB Connection: " . ($conn !== null ? 'OK' : 'FAILED'));

// Déterminer la route
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
debug_log("Parsed REQUEST_URI: " . $request);

$request = str_replace('/rehoboth_facturation', '', $request);
debug_log("After replace: " . $request);

$method = $_SERVER['REQUEST_METHOD'];
debug_log("REQUEST_METHOD: " . $method);

// Router simple
$route_parts = array_filter(explode('/', trim($request, '/')));
debug_log("Route parts: " . json_encode($route_parts));

if (empty($route_parts)) {
    debug_log("Empty route - showing login or dashboard");
    // Afficher le login si pas connecté, sinon le dashboard
    if (!isset($_SESSION['user_id'])) {
        require_once APP_PATH . '/app/views/auth/login.php';
    } else {
        require_once APP_PATH . '/app/views/dashboard/index.php';
    }
} else {
    $controller = $route_parts[0] ?? 'home';
    $action = $route_parts[1] ?? 'index';
    $param = $route_parts[2] ?? null;
    
    debug_log("Controller: $controller, Action: $action, Param: $param");
    
    // Routage API
    if ($controller === 'api') {
        $resource = $action;
        $operation = $param;
        
        debug_log("API Request - Resource: $resource, Operation: $operation");
        
        // Déterminer le contrôleur et l'action
        switch ($resource) {
            case 'auth':
                debug_log("Loading AuthController");
                require_once APP_PATH . '/app/controllers/AuthController.php';
                $ctrl = new AuthController();
                debug_log("AuthController instantiated");
                
                if ($operation === 'login') {
                    debug_log("Calling login method");
                    $ctrl->login();
                } elseif ($operation === 'logout') {
                    debug_log("Calling logout method");
                    $ctrl->logout();
                } elseif ($operation === 'check') {
                    debug_log("Calling checkSession method");
                    $ctrl->checkSession();
                } else {
                    debug_log("Unknown operation: $operation");
                }
                break;
                
            case 'patients':
                debug_log("Loading PatientController");
                require_once APP_PATH . '/app/controllers/PatientController.php';
                $ctrl = new PatientController();
                
                if ($operation === 'create') {
                    $ctrl->create();
                } elseif ($operation === 'search') {
                    $ctrl->search();
                } elseif ($operation === 'list') {
                    $ctrl->getAll();
                } elseif (is_numeric($operation)) {
                    $ctrl->getById($operation);
                } elseif ($operation === 'update' && isset($route_parts[3])) {
                    $ctrl->update($route_parts[3]);
                }
                break;
                
            case 'invoices':
                debug_log("Loading InvoiceController");
                require_once APP_PATH . '/app/controllers/InvoiceController.php';
                $ctrl = new InvoiceController();
                
                if ($operation === 'create') {
                    $ctrl->create();
                } elseif ($operation === 'list') {
                    $ctrl->getAll();
                } elseif (is_numeric($operation)) {
                    $ctrl->getById($operation);
                } elseif ($operation === 'patient' && isset($route_parts[3])) {
                    $ctrl->getByPatient($route_parts[3]);
                } elseif ($operation === 'status' && isset($route_parts[3])) {
                    $ctrl->updateStatus($route_parts[3]);
                }
                break;
                
            default:
                debug_log("Unknown resource: $resource");
                http_response_code(404);
                echo json_encode(['status' => 'error', 'message' => 'Route non trouvée']);
                break;
        }
    } else {
        // Routage des vues
        debug_log("View routing - Controller: $controller");
        
        switch ($controller) {
            case 'patients':
                if (!isset($_SESSION['user_id'])) {
                    header('Location: /rehoboth_facturation/');
                    exit;
                }
                require_once APP_PATH . '/app/views/patients/index.php';
                break;
                
            case 'invoices':
                if (!isset($_SESSION['user_id'])) {
                    header('Location: /rehoboth_facturation/');
                    exit;
                }
                require_once APP_PATH . '/app/views/invoices/index.php';
                break;
                
            case 'dashboard':
                if (!isset($_SESSION['user_id'])) {
                    header('Location: /rehoboth_facturation/');
                    exit;
                }
                require_once APP_PATH . '/app/views/dashboard/index.php';
                break;
                
            case 'users':
                if (!isset($_SESSION['user_id'])) {
                    header('Location: /rehoboth_facturation/');
                    exit;
                }
                require_once APP_PATH . '/app/views/users/index.php';
                break;
                
            case 'services':
                if (!isset($_SESSION['user_id'])) {
                    header('Location: /rehoboth_facturation/');
                    exit;
                }
                require_once APP_PATH . '/app/views/services/index.php';
                break;
                
            case 'hospitalizations':
                if (!isset($_SESSION['user_id'])) {
                    header('Location: /rehoboth_facturation/');
                    exit;
                }
                require_once APP_PATH . '/app/views/hospitalizations/index.php';
                break;
                
            case 'payments':
                if (!isset($_SESSION['user_id'])) {
                    header('Location: /rehoboth_facturation/');
                    exit;
                }
                require_once APP_PATH . '/app/views/payments/index.php';
                break;
                
            case 'reports':
                if (!isset($_SESSION['user_id'])) {
                    header('Location: /rehoboth_facturation/');
                    exit;
                }
                require_once APP_PATH . '/app/views/reports/index.php';
                break;
                
            case 'settings':
                if (!isset($_SESSION['user_id'])) {
                    header('Location: /rehoboth_facturation/');
                    exit;
                }
                require_once APP_PATH . '/app/views/settings/index.php';
                break;
                
            case 'logout':
                session_destroy();
                header('Location: /rehoboth_facturation/');
                exit;
                break;
                
            default:
                debug_log("Unknown view: $controller");
                http_response_code(404);
                require_once APP_PATH . '/app/views/errors/404.php';
                break;
        }
    }
}

debug_log("=== FIN REQUÊTE ===");
?>
