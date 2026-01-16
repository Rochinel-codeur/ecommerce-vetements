<?php
/**
 * ============================================
 * FONCTIONS HELPERS GLOBALES
 * ============================================
 * Fonctions utilitaires accessibles partout dans l'application.
 */

use App\Helpers\Session;
use App\Helpers\CSRF;

// ==========================================
// CONFIGURATION
// ==========================================

/**
 * Obtenir une valeur de configuration
 */
function config(string $key, $default = null)
{
    static $config = [];
    
    // Charger le fichier de config si pas encore fait
    $parts = explode('.', $key);
    $file = $parts[0];
    
    if (!isset($config[$file])) {
        $path = ROOT_PATH . "/config/{$file}.php";
        if (file_exists($path)) {
            $config[$file] = require $path;
        } else {
            return $default;
        }
    }
    
    // Naviguer dans le tableau
    $value = $config[$file];
    array_shift($parts);
    
    foreach ($parts as $part) {
        if (is_array($value) && isset($value[$part])) {
            $value = $value[$part];
        } else {
            return $default;
        }
    }
    
    return $value;
}

/**
 * Obtenir une variable d'environnement
 */
function env(string $key, $default = null)
{
    return $_ENV[$key] ?? $default;
}

// ==========================================
// URLS ET CHEMINS
// ==========================================

/**
 * Générer une URL absolue
 */
function url(string $path = ''): string
{
    $baseUrl = rtrim(config('app.url', ''), '/');
    $path = ltrim($path, '/');
    return $path ? "{$baseUrl}/{$path}" : $baseUrl;
}

/**
 * Générer une URL vers un asset (CSS, JS, images)
 */
function asset(string $path): string
{
    return url($path);
}

/**
 * Rediriger vers une URL
 */
function redirect(string $url, int $code = 302): void
{
    header("Location: {$url}", true, $code);
    exit;
}

/**
 * Rediriger vers la page précédente
 */
function back(): void
{
    $referer = $_SERVER['HTTP_REFERER'] ?? url('/');
    redirect($referer);
}

// ==========================================
// SÉCURITÉ ET ÉCHAPPEMENT
// ==========================================

/**
 * Échapper une chaîne pour affichage HTML
 */
function e(?string $string): string
{
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Alias de e()
 */
function h(?string $string): string
{
    return e($string);
}

/**
 * Générer un champ CSRF caché
 */
function csrf_field(): string
{
    return CSRF::field();
}

/**
 * Obtenir le token CSRF
 */
function csrf_token(): string
{
    return CSRF::token();
}

// ==========================================
// SESSION ET AUTHENTIFICATION
// ==========================================

/**
 * Obtenir une valeur de session
 */
function session(string $key = null, $default = null)
{
    if ($key === null) {
        return Session::class;
    }
    return Session::get($key, $default);
}

/**
 * Obtenir un message flash
 */
function flash(string $key): ?string
{
    return Session::getFlash($key);
}

/**
 * Vérifier si un message flash existe
 */
function has_flash(string $key): bool
{
    return Session::hasFlash($key);
}

/**
 * Obtenir l'utilisateur connecté
 */
function auth(): ?array
{
    if (!Session::isLoggedIn()) {
        return null;
    }
    
    return [
        'id'    => Session::get('user_id'),
        'name'  => Session::get('user_name'),
        'email' => Session::get('user_email'),
        'role'  => Session::get('user_role'),
    ];
}

/**
 * Vérifier si l'utilisateur est connecté
 */
function is_logged_in(): bool
{
    return Session::isLoggedIn();
}

/**
 * Vérifier si l'utilisateur est admin
 */
function is_admin(): bool
{
    return Session::isAdmin();
}

/**
 * Vérifier si l'utilisateur est vendeur
 */
function is_vendor(): bool
{
    return Session::isVendor();
}

// ==========================================
// FORMULAIRES
// ==========================================

/**
 * Récupérer une ancienne valeur de formulaire
 */
function old(string $key, $default = ''): string
{
    $oldInput = Session::get('old_input', []);
    $value = $oldInput[$key] ?? $default;
    Session::remove('old_input');
    return e($value);
}

/**
 * Obtenir une erreur de validation
 */
function error(string $field): ?string
{
    $errors = Session::get('errors', []);
    return $errors[$field][0] ?? null;
}

/**
 * Vérifier s'il y a une erreur sur un champ
 */
function has_error(string $field): bool
{
    $errors = Session::get('errors', []);
    return isset($errors[$field]);
}

// ==========================================
// FORMATAGE
// ==========================================

/**
 * Formater un prix
 */
function format_price($amount): string
{
    $config = config('app.currency');
    $formatted = number_format(
        (float) $amount,
        $config['decimals'],
        $config['dec_point'],
        $config['thousands']
    );
    
    if ($config['position'] === 'before') {
        return $config['symbol'] . ' ' . $formatted;
    }
    
    return $formatted . ' ' . $config['symbol'];
}

/**
 * Formater une date
 */
function format_date(?string $date, string $format = 'd/m/Y'): string
{
    if (!$date) return '';
    
    try {
        $dt = new DateTime($date);
        return $dt->format($format);
    } catch (Exception $e) {
        return '';
    }
}

/**
 * Formater une date relative (il y a X minutes, etc.)
 */
function time_ago(?string $datetime): string
{
    if (!$datetime) return '';
    
    $time = strtotime($datetime);
    $diff = time() - $time;
    
    if ($diff < 60) {
        return 'À l\'instant';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return "Il y a {$mins} min";
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return "Il y a {$hours}h";
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return "Il y a {$days}j";
    } else {
        return format_date($datetime);
    }
}

/**
 * Tronquer un texte
 */
function str_limit(string $text, int $limit = 100, string $end = '...'): string
{
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    
    return mb_substr($text, 0, $limit) . $end;
}

/**
 * Générer un slug à partir d'une chaîne
 */
function slugify(string $text): string
{
    // Remplacer les caractères accentués
    $text = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $text);
    
    // Remplacer tout ce qui n'est pas alphanumérique par des tirets
    $text = preg_replace('/[^a-z0-9]+/', '-', strtolower($text));
    
    // Supprimer les tirets en début et fin
    return trim($text, '-');
}

// ==========================================
// UTILITAIRES
// ==========================================

/**
 * Générer un numéro de commande unique
 */
function generate_order_number(): string
{
    return 'CMD-' . strtoupper(uniqid()) . '-' . date('Ymd');
}

/**
 * Générer un identifiant unique
 */
function generate_unique_id(int $length = 8): string
{
    return substr(bin2hex(random_bytes($length)), 0, $length);
}

/**
 * Vérifier si la requête est AJAX
 */
function is_ajax(): bool
{
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) 
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Obtenir l'adresse IP du client
 */
function get_client_ip(): string
{
    $keys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    
    foreach ($keys as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = explode(',', $_SERVER[$key])[0];
            if (filter_var(trim($ip), FILTER_VALIDATE_IP)) {
                return trim($ip);
            }
        }
    }
    
    return '0.0.0.0';
}

/**
 * Debug - Afficher et arrêter
 */
function dd(...$vars): void
{
    echo '<pre style="background:#1e1e1e;color:#fff;padding:20px;margin:10px;border-radius:8px;overflow:auto;">';
    foreach ($vars as $var) {
        var_dump($var);
        echo "\n---\n";
    }
    echo '</pre>';
    die();
}

/**
 * Debug - Afficher sans arrêter
 */
function dump(...$vars): void
{
    echo '<pre style="background:#1e1e1e;color:#fff;padding:20px;margin:10px;border-radius:8px;overflow:auto;">';
    foreach ($vars as $var) {
        var_dump($var);
        echo "\n---\n";
    }
    echo '</pre>';
}