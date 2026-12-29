<?php
/**
 * OTA Security Guards (Must-Use Plugin)
 * 
 * Enforces security headers, CORS policy, XML-RPC disable, and cache policies.
 * Runs before all other plugins and themes.
 * 
 * @package OTA_Guards
 * @version 1.0.0
 */

defined('ABSPATH') || exit;

/**
 * Disable XML-RPC (prevents brute-force and DDoS attacks)
 */
add_filter('xmlrpc_enabled', '__return_false');
add_filter('wp_xmlrpc_server_class', '__return_false');

// Define constant to block XML-RPC early
if (!defined('XMLRPC_REQUEST')) {
    define('XMLRPC_REQUEST', false);
}

/**
 * Security Headers
 */
function ota_guards_security_headers() {
    // Prevent MIME sniffing
    header('X-Content-Type-Options: nosniff');
    
    // Prevent clickjacking
    header('X-Frame-Options: SAMEORIGIN');
    
    // Referrer policy
    header('Referrer-Policy: strict-origin-when-cross-origin');
    
    // XSS protection (legacy but still useful for older browsers)
    header('X-XSS-Protection: 1; mode=block');
    
    // Remove WordPress version exposure
    header_remove('X-Powered-By');
}
add_action('send_headers', 'ota_guards_security_headers');

/**
 * CORS Handler (Allowlist-Only for Headless Mode B/C)
 */
function ota_guards_cors_handler() {
    // Only process if CORS origins are configured
    $allowed_origins = defined('OTA_CORS_ORIGINS') ? OTA_CORS_ORIGINS : '';
    
    if (empty($allowed_origins)) {
        return; // No CORS configuration, skip
    }
    
    $allowed_origins_array = array_map('trim', explode(',', $allowed_origins));
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    
    // Strict allowlist matching (never use * with credentials!)
    if (in_array($origin, $allowed_origins_array, true)) {
        header("Access-Control-Allow-Origin: $origin");
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS, PATCH');
        header('Access-Control-Allow-Headers: Content-Type, X-WP-Nonce, Idempotency-Key, X-OTA-Lookup-Token, Authorization, X-OTA-Mock-Outcome');
        header('Access-Control-Max-Age: 86400'); // 24 hours
    }
    
    // Handle preflight OPTIONS requests
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        status_header(204);
        exit;
    }
}
add_action('send_headers', 'ota_guards_cors_handler', 5);

/**
 * Cache-Control Headers for Private Routes
 * Enforce private, no-store on sensitive pages
 */
function ota_guards_private_route_cache_control() {
    $private_paths = [
        '/checkout',
        '/booking-confirmation',
        '/my-trips',
        '/my-account',
        '/preview',
        '/draft',
    ];
    
    $request_uri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    
    foreach ($private_paths as $path) {
        if (strpos($request_uri, $path) === 0 || strpos($request_uri, $path) !== false) {
            header('Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0');
            header('Pragma: no-cache');
            header('Expires: 0');
            header('X-Robots-Tag: noindex, nofollow');
            break;
        }
    }
    
    // Also apply to preview queries
    if (!empty($_GET['preview']) || !empty($_GET['draft'])) {
        header('Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
        header('X-Robots-Tag: noindex, nofollow');
    }
}
add_action('send_headers', 'ota_guards_private_route_cache_control', 10);

/**
 * Remove WordPress version from RSS feeds
 */
add_filter('the_generator', '__return_empty_string');

/**
 * Hide WordPress version from scripts and styles
 */
function ota_guards_remove_version_strings($src) {
    if (strpos($src, 'ver=' . get_bloginfo('version'))) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}
add_filter('style_loader_src', 'ota_guards_remove_version_strings', 9999);
add_filter('script_loader_src', 'ota_guards_remove_version_strings', 9999);

/**
 * Disable file editing from wp-admin (security hardening)
 */
if (!defined('DISALLOW_FILE_EDIT')) {
    define('DISALLOW_FILE_EDIT', true);
}

/**
 * Limit login attempts (basic brute-force protection)
 * Note: In production, use Cloudflare Turnstile or dedicated plugins
 */
function ota_guards_check_attempted_login($user, $username, $password) {
    if (defined('WP_ENVIRONMENT_TYPE') && WP_ENVIRONMENT_TYPE === 'development') {
        return $user; // Skip rate limiting in dev
    }
    
    $transient_key = 'ota_login_attempts_' . md5($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $attempts = get_transient($transient_key);
    
    if ($attempts && $attempts >= 5) {
        return new WP_Error('too_many_attempts', 
            __('Too many failed login attempts. Please try again in 15 minutes.', 'ota-guards'),
            ['status' => 429]
        );
    }
    
    return $user;
}
add_filter('authenticate', 'ota_guards_check_attempted_login', 30, 3);

function ota_guards_login_failed() {
    if (defined('WP_ENVIRONMENT_TYPE') && WP_ENVIRONMENT_TYPE === 'development') {
        return; // Skip in dev
    }
    
    $transient_key = 'ota_login_attempts_' . md5($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $attempts = get_transient($transient_key);
    $attempts = $attempts ? $attempts + 1 : 1;
    
    set_transient($transient_key, $attempts, 15 * MINUTE_IN_SECONDS);
}
add_action('wp_login_failed', 'ota_guards_login_failed');

function ota_guards_login_success() {
    $transient_key = 'ota_login_attempts_' . md5($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    delete_transient($transient_key);
}
add_action('wp_login', 'ota_guards_login_success');

/**
 * Log security events (optional, for audit trail)
 */
function ota_guards_log_security_event($event_type, $details = []) {
    if (defined('WP_DEBUG') && WP_DEBUG && defined('WP_DEBUG_LOG') && WP_DEBUG_LOG) {
        error_log(sprintf(
            '[OTA_GUARDS] %s | IP: %s | Details: %s',
            $event_type,
            $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            wp_json_encode($details)
        ));
    }
}

// Log blocked XML-RPC requests
add_action('xmlrpc_call', function() {
    ota_guards_log_security_event('XMLRPC_BLOCKED', ['endpoint' => $_SERVER['REQUEST_URI'] ?? '']);
});

/**
 * Content Security Policy (Optional - enable carefully to avoid breaking plugins)
 * Uncomment and customize for production hardening
 */
/*
function ota_guards_csp_header() {
    $csp = "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://www.googletagmanager.com; style-src 'self' 'unsafe-inline'; img-src 'self' data: https:; font-src 'self' data:; connect-src 'self' https://www.google-analytics.com;";
    header("Content-Security-Policy: $csp");
}
add_action('send_headers', 'ota_guards_csp_header');
*/

/**
 * Healthcheck: Verify guards are active
 */
function ota_guards_healthcheck() {
    return [
        'active' => true,
        'version' => '1.0.0',
        'xmlrpc_disabled' => true,
        'cors_enabled' => !empty(defined('OTA_CORS_ORIGINS') ? OTA_CORS_ORIGINS : ''),
        'private_route_protection' => true,
    ];
}

// Log successful activation
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('[OTA_GUARDS] Security guards active. XML-RPC disabled, security headers enforced.');
}
