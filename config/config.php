<?php
/**
 * Global application configuration.
 * Not web-accessible directly (blocked by .htaccess in this folder).
 *
 * NOTE: Caliship has its OWN database (`caliship`). It never touches `calipos` or `calimax`.
 */

// ---- Database ---------------------------------------------------------
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'caliship');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ---- App ----------------------------------------------------------------
define('APP_NAME', 'Caliship');
define('APP_TAGLINE', 'Freight Forwarding ERP');
define('APP_URL', 'http://localhost/caliship');
define('APP_ENV', 'development'); // 'development' | 'production'

// ---- Session / security --------------------------------------------------
define('SESSION_NAME', 'caliship_sid');
define('SESSION_LIFETIME', 60 * 60 * 8); // 8 hours
define('LOGIN_MAX_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_MINUTES', 15);

// ---- Uploads --------------------------------------------------------------
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_UPLOAD_BYTES', 8 * 1024 * 1024); // 8MB

// ---- Error reporting --------------------------------------------------
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}
ini_set('log_errors', '1');
date_default_timezone_set('Asia/Colombo');
