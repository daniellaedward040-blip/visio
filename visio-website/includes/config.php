<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration (optional - for future use)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'visio_db');

// Site configuration
define('SITE_NAME', 'VISIO');
define('SITE_URL', 'http://localhost/visio-website/');
define('SITE_PATH', dirname(__DIR__) . '/');

// Contact email
define('CONTACT_EMAIL', 'hello@visio.studio');

// Image upload paths
define('UPLOAD_PATH', SITE_PATH . 'assets/uploads/');
define('VIDEO_PATH', SITE_PATH . 'assets/videos/');

// Color scheme configuration
define('PRIMARY_GRADIENT', 'linear-gradient(135deg, #8B0000 0%, #DC143C 100%)'); // Dark Red to Crimson
define('SECONDARY_GRADIENT', 'linear-gradient(135deg, #006400 0%, #228B22 100%)'); // Dark Green to Forest Green
define('TERTIARY_GRADIENT', 'linear-gradient(135deg, #00008B 0%, #4169E1 100%)'); // Dark Blue to Royal Blue
define('ACCENT_GRADIENT', 'linear-gradient(135deg, #8B0000 0%, #006400 50%, #00008B 100%)'); // Multi-color gradient

// Create upload directories if they don't exist
if (!file_exists(UPLOAD_PATH)) {
    mkdir(UPLOAD_PATH, 0777, true);
}
if (!file_exists(VIDEO_PATH)) {
    mkdir(VIDEO_PATH, 0777, true);
}
?>