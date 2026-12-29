<?php
/**
 * Redirect direct frontend hits to the configured headless storefront or WP-Admin.
 */

defined('ABSPATH') || exit;

$frontend = defined('OTA_HEADLESS_FRONTEND_URL') ? (string) OTA_HEADLESS_FRONTEND_URL : (string) getenv('OTA_HEADLESS_FRONTEND_URL');

$scheme = strtolower((string) wp_parse_url($frontend, PHP_URL_SCHEME));
if ($frontend !== '' && filter_var($frontend, FILTER_VALIDATE_URL) && in_array($scheme, ['http', 'https'], true)) {
    wp_redirect(esc_url_raw($frontend), 302);
    exit;
}

wp_safe_redirect(admin_url(), 302);
exit;
