<?php
/**
 * ============================================
 * CONFIGURATION GÉNÉRALE DE L'APPLICATION
 * ============================================
 */

return [
    
    // ==========================================
    // Informations de l'application
    // ==========================================
    'name'      => $_ENV['APP_NAME'] ?? 'E-Commerce Vêtements',
    'url'       => $_ENV['APP_URL'] ?? 'http://localhost',
    'env'       => $_ENV['APP_ENV'] ?? 'production',
    'debug'     => ($_ENV['APP_DEBUG'] ?? 'false') === 'true',
    'timezone'  => $_ENV['APP_TIMEZONE'] ?? 'Africa/Douala',
    'locale'    => $_ENV['APP_LOCALE'] ?? 'fr',
    
    // ==========================================
    // Pagination
    // ==========================================
    'per_page' => 12,
    'admin_per_page' => 20,
    
    // ==========================================
    // Upload de fichiers
    // ==========================================
    'upload' => [
        'max_size'      => (int) ($_ENV['UPLOAD_MAX_SIZE'] ?? 5242880), // 5MB
        'allowed_types' => explode(',', $_ENV['UPLOAD_ALLOWED_TYPES'] ?? 'jpg,jpeg,png,gif,webp'),
        'path'          => ROOT_PATH . '/public/uploads',
        'products_path' => ROOT_PATH . '/public/uploads/products',
        'shops_path'    => ROOT_PATH . '/public/uploads/shops',
        'users_path'    => ROOT_PATH . '/public/uploads/users',
    ],
    
    // ==========================================
    // Devise et monnaie
    // ==========================================
    'currency' => [
        'code'      => 'XAF',
        'symbol'    => 'FCFA',
        'position'  => 'after',  // 'before' ou 'after'
        'decimals'  => 0,
        'dec_point' => ',',
        'thousands' => ' ',
    ],
    
    // ==========================================
    // Frais de livraison
    // ==========================================
    'shipping' => [
        'default_fee'   => 1000,  // 1000 FCFA par défaut
        'free_from'     => 25000, // Gratuit à partir de 25 000 FCFA
    ],
    
    // ==========================================
    // Statuts des commandes
    // ==========================================
    'order_statuses' => [
        'pending'    => ['label' => 'En attente',     'color' => 'yellow', 'icon' => '⏳'],
        'paid'       => ['label' => 'Payée',          'color' => 'blue',   'icon' => '💳'],
        'preparing'  => ['label' => 'En préparation', 'color' => 'orange', 'icon' => '📦'],
        'shipped'    => ['label' => 'Expédiée',       'color' => 'purple', 'icon' => '🚚'],
        'delivered'  => ['label' => 'Livrée',         'color' => 'green',  'icon' => '✅'],
        'cancelled'  => ['label' => 'Annulée',        'color' => 'red',    'icon' => '❌'],
    ],
    
    // ==========================================
    // Statuts des paiements
    // ==========================================
    'payment_statuses' => [
        'pending'  => ['label' => 'En attente', 'color' => 'yellow'],
        'success'  => ['label' => 'Réussi',     'color' => 'green'],
        'failed'   => ['label' => 'Échoué',     'color' => 'red'],
        'refunded' => ['label' => 'Remboursé',  'color' => 'gray'],
    ],
    
    // ==========================================
    // Méthodes de paiement
    // ==========================================
    'payment_methods' => [
        'mock'             => ['label' => 'Paiement Test',       'icon' => '🧪', 'enabled' => true],
        'mobile_money'     => ['label' => 'Mobile Money',        'icon' => '📱', 'enabled' => false],
        'cash_on_delivery' => ['label' => 'Paiement à livraison','icon' => '💵', 'enabled' => true],
    ],
    
    // ==========================================
    // Rôles utilisateurs
    // ==========================================
    'roles' => [
        'client'     => ['label' => 'Client',        'level' => 1],
        'vendor'     => ['label' => 'Vendeur',       'level' => 2],
        'admin'      => ['label' => 'Administrateur','level' => 3],
        'superadmin' => ['label' => 'Super Admin',   'level' => 4],
    ],
    
    // ==========================================
    // Statuts des boutiques
    // ==========================================
    'shop_statuses' => [
        'pending'   => ['label' => 'En attente',  'color' => 'yellow'],
        'approved'  => ['label' => 'Approuvée',   'color' => 'green'],
        'rejected'  => ['label' => 'Refusée',     'color' => 'red'],
        'suspended' => ['label' => 'Suspendue',   'color' => 'gray'],
    ],
    
    // ==========================================
    // Tailles de vêtements
    // ==========================================
    'sizes' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'],
    
    // ==========================================
    // Couleurs prédéfinies
    // ==========================================
    'colors' => [
        'noir'    => '#000000',
        'blanc'   => '#FFFFFF',
        'rouge'   => '#EF4444',
        'bleu'    => '#3B82F6',
        'vert'    => '#22C55E',
        'jaune'   => '#EAB308',
        'orange'  => '#F97316',
        'violet'  => '#8B5CF6',
        'rose'    => '#EC4899',
        'gris'    => '#6B7280',
        'marron'  => '#92400E',
        'beige'   => '#D4A574',
    ],
];