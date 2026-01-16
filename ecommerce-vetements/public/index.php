<?php
/**
 * ============================================
 * POINT D'ENTRÉE DE L'APPLICATION
 * ============================================
 * Toutes les requêtes HTTP passent par ce fichier.
 * Il initialise l'application et dispatch la requête.
 */

// Afficher les erreurs en développement
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Définir le chemin racine du projet
define('ROOT_PATH', dirname(__DIR__));

// Définir le chemin public
define('PUBLIC_PATH', __DIR__);

// Charger l'autoloader de Composer
require ROOT_PATH . '/vendor/autoload.php';

// Démarrer l'application
use Core\App;

try {
    // Obtenir l'instance de l'application (Singleton)
    $app = App::getInstance();
    
    // Exécuter l'application
    $app->run();
    
} catch (Throwable $e) {
    // Gérer les erreurs fatales
    if (($_ENV['APP_DEBUG'] ?? 'false') === 'true') {
        echo '<h1>Erreur</h1>';
        echo '<p><strong>' . htmlspecialchars($e->getMessage()) . '</strong></p>';
        echo '<p>Fichier : ' . $e->getFile() . ' (ligne ' . $e->getLine() . ')</p>';
        echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    } else {
        // En production, afficher une page d'erreur générique
        http_response_code(500);
        include ROOT_PATH . '/app/Views/errors/500.php';
    }
}