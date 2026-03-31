<?php
/**
 * Configuration de la base de données
 * Hôpital REHOBOTH - Système de Gestion de Facturation
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'rehoboth_facturation');
define('DB_PORT', 3306);

// Variable globale pour la connexion
$db_connection_error = null;
$conn = null;

// Créer la connexion
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    
    // Vérifier la connexion
    if ($conn->connect_error) {
        $db_connection_error = "Erreur de connexion: " . $conn->connect_error;
        $conn = null;
    } else {
        // Définir le jeu de caractères
        $conn->set_charset("utf8mb4");
    }
    
} catch (Exception $e) {
    $db_connection_error = "Erreur base de données: " . $e->getMessage();
    $conn = null;
}

// Constantes de l'application
define('APP_NAME', 'REHOBOTH - Gestion de Facturation');
define('HOSPITAL_NAME', 'Hôpital REHOBOTH');
define('HOSPITAL_CITY', 'Bukavu');
define('APP_URL', 'http://localhost/rehoboth_facturation/');
// define('APP_PATH', dirname(dirname(dirname(__FILE__))));

// Autres configurations
define('ITEMS_PER_PAGE', 15);
define('SESSION_TIMEOUT', 1800); // 30 minutes
?>
