<?php
/**
 * Global Configuration
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error reporting (Set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Site URL and Paths
define('SITE_URL', 'http://localhost/projects/apartmentmanagement');
define('BASE_PATH', dirname(__DIR__));

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Load Database
require_once BASE_PATH . '/config/db.php';

// Helper Functions
require_once BASE_PATH . '/includes/functions.php';

// Fetch Settings from DB
$settings = [];
$result = $conn->query("SELECT setting_key, setting_value FROM settings");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

// Define setting-based constants
define('APP_NAME', $settings['app_name'] ?? 'Apartment Manager');
define('CURRENCY', $settings['currency'] ?? '₹');
define('THEME_COLOR', $settings['theme_color'] ?? '#7c4a33');
