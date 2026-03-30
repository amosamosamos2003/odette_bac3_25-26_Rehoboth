<?php
/**
 * Point d'entrée principal de l'application
 * Routeur central
 */

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Définir le répertoire racine
define('APP_PATH', __DIR__);

// Inclure la configuration
require_once APP_PATH . '/app/config/database.php';

// Déterminer la route
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request = str_replace('/rehoboth_facturation', '', $request);
$method = $_SERVER['REQUEST_METHOD'];

// Router simple
$route_parts = array_filter(explode('/', trim($request, '/')));

if (empty($route_parts)) {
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
    
    // Routage API
    if ($controller === 'api') {
        $resource = $action;
        $operation = $param;
        
        // Déterminer le contrôleur et l'action
        switch ($resource) {
            case 'auth':
                require_once APP_PATH . '/app/controllers/AuthController.php';
                $ctrl = new AuthController();
                if ($operation === 'login') {
                    $ctrl->login();
                } elseif ($operation === 'logout') {
                    $ctrl->logout();
                } elseif ($operation === 'check') {
                    $ctrl->checkSession();
                }
                break;
                
            case 'patients':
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
                http_response_code(404);
                echo json_encode(['status' => 'error', 'message' => 'Route non trouvée']);
                break;
        }
    } else {
        // Routage des vues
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
                
            case 'logout':
                session_destroy();
                header('Location: /rehoboth_facturation/');
                exit;
                break;
                
            default:
                http_response_code(404);
                require_once APP_PATH . '/app/views/errors/404.php';
                break;
        }
    }
}
?>
