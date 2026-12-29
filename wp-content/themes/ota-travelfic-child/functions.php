<?php
/**
 * WanderTrip OTA Child Theme Functions
 * 
 * Child Theme for Travelfic 1.3.3 (Free)
 * 
 * @package OTA_Travelfic_Child
 * @version 1.0.0
 */

defined('ABSPATH') || exit;

/**
 * Defensive guard for is_plugin_active()
 * Travelfic parent theme calls is_plugin_active() in inc/travelfic-enqueue.php and inc/travelfic-theme-setup.php
 * Load plugin.php early to prevent "Call to undefined function" errors
 */
if (!function_exists('is_plugin_active')) {
    require_once ABSPATH . 'wp-admin/includes/plugin.php';
}

/**
 * Theme Constants
 */
define('OTA_CHILD_VERSION', '1.0.0');
define('OTA_CHILD_DIR', get_stylesheet_directory());
define('OTA_CHILD_URI', get_stylesheet_directory_uri());

/**
 * Header & Footer Override (Travelfic 1.3.3 Integration)
 * 
 * Travelfic uses filters 'travelfic_header' and 'travelfic_footer' to render header/footer.
 * We remove the default callbacks and attach our own to prevent double headers/footers.
 * 
 * Priority: 20 (runs after parent theme setup at priority 10)
 */
function ota_child_override_travelfic_header_footer() {
    // Remove Travelfic default header callback
    remove_filter('travelfic_header', 'travelfic_header_callback', 10);
    
    // Remove Travelfic default footer callback
    remove_filter('travelfic_footer', 'travelfic_footer_callback', 10);
    
    // Attach our custom header callback
    add_filter('travelfic_header', 'ota_child_render_header', 20);
    
    // Attach our custom footer callback
    add_filter('travelfic_footer', 'ota_child_render_footer', 20);
}
add_action('after_setup_theme', 'ota_child_override_travelfic_header_footer', 20);

/**
 * Render Custom OTA Header
 */
function ota_child_render_header() {
    get_template_part('template-parts/header', 'ota');
}

/**
 * Render Custom OTA Footer
 */
function ota_child_render_footer() {
    get_template_part('template-parts/footer', 'ota');
}

/**
 * Register Additional Menu Locations
 */
function ota_child_register_menus() {
    register_nav_menu('ota_utility', __('OTA Utility Menu (Top Bar)', 'ota-travelfic-child'));
}
add_action('after_setup_theme', 'ota_child_register_menus');

/**
 * Enqueue Parent Theme Stylesheet (Optional)
 * 
 * Note: Parent Travelfic CSS can be heavy. For maximum CWV performance,
 * consider dequeuing parent CSS on booking screens and load only child CSS.
 */
function ota_child_enqueue_parent_styles() {
    // Enqueue parent theme stylesheet
    wp_enqueue_style(
        'travelfic-parent-style',
        get_template_directory_uri() . '/style.css',
        [],
        '1.3.3'
    );
}
add_action('wp_enqueue_scripts', 'ota_child_enqueue_parent_styles', 10);

/**
 * Enqueue Child Theme Styles & Scripts
 */
function ota_child_enqueue_assets() {
    // Design tokens (CSS custom properties)
    wp_enqueue_style(
        'ota-tokens',
        OTA_CHILD_URI . '/assets/css/tokens.css',
        [],
        OTA_CHILD_VERSION
    );
    
    // OTA component styles
    wp_enqueue_style(
        'ota-components',
        OTA_CHILD_URI . '/assets/css/ota-components.css',
        ['ota-tokens'],
        OTA_CHILD_VERSION
    );
    
    // Responsive styles
    wp_enqueue_style(
        'ota-responsive',
        OTA_CHILD_URI . '/assets/css/responsive.css',
        ['ota-components'],
        OTA_CHILD_VERSION
    );
    
    // Child theme main stylesheet
    wp_enqueue_style(
        'ota-child-style',
        get_stylesheet_uri(),
        ['ota-responsive'],
        OTA_CHILD_VERSION
    );
    
    // UI shell JavaScript (menu toggles, sticky header, etc.)
    wp_enqueue_script(
        'ota-ui-shell',
        OTA_CHILD_URI . '/assets/js/ui-shell.js',
        [],
        OTA_CHILD_VERSION,
        true
    );
    
    // Pass PHP data to JS
    wp_localize_script('ota-ui-shell', 'otaConfig', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'restUrl' => rest_url('ota/v1/'),
        'nonce' => wp_create_nonce('wp_rest'),
        'siteUrl' => home_url('/'),
        'currency' => get_option('ota_default_currency', 'INR'),
    ]);
}
add_action('wp_enqueue_scripts', 'ota_child_enqueue_assets', 20);

/**
 * Dequeue Heavy Parent Theme Assets on Booking Screens (Optional Performance Optimization)
 */
function ota_child_dequeue_parent_on_booking_screens() {
    // List of booking screens where we want minimal CSS/JS
    $booking_screens = ['/checkout', '/my-trips', '/booking-confirmation'];
    $request_uri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    
    foreach ($booking_screens as $screen) {
        if (strpos($request_uri, $screen) === 0) {
            // Dequeue parent Travelfic custom styles (keep core only)
            wp_dequeue_style('travelfic-custom-style');
            
            // Dequeue heavy parent scripts
            wp_dequeue_script('travelfic-custom-script');
            
            break;
        }
    }
}
add_action('wp_enqueue_scripts', 'ota_child_dequeue_parent_on_booking_screens', 100);

/**
 * Add Body Classes for Conditional Styling
 */
function ota_child_body_classes($classes) {
    // Add class for mobile detection (server-side)
    if (wp_is_mobile()) {
        $classes[] = 'ota-mobile';
    }
    
    // Add class for logged-in users
    if (is_user_logged_in()) {
        $classes[] = 'ota-logged-in';
    }
    
    // Add class for specific pages
    if (is_page('checkout')) {
        $classes[] = 'ota-checkout-page';
    }
    
    if (is_page('my-trips')) {
        $classes[] = 'ota-my-trips-page';
    }
    
    return $classes;
}
add_filter('body_class', 'ota_child_body_classes');

/**
 * Theme Support (Enhance Gutenberg & Accessibility)
 */
function ota_child_theme_support() {
    // Add support for responsive embeds
    add_theme_support('responsive-embeds');
    
    // Add support for wide and full alignment
    add_theme_support('align-wide');
    
    // Add support for editor styles
    add_theme_support('editor-styles');
    
    // Add support for dark mode (optional)
    add_theme_support('dark-editor-style');
}
add_action('after_setup_theme', 'ota_child_theme_support');

/**
 * Customize Excerpt Length (for Offer/Package Cards)
 */
function ota_child_excerpt_length($length) {
    return is_singular() ? $length : 20; // 20 words for cards
}
add_filter('excerpt_length', 'ota_child_excerpt_length', 999);

/**
 * Customize Excerpt More (for Offer/Package Cards)
 */
function ota_child_excerpt_more($more) {
    if (is_admin()) {
        return $more;
    }
    return '...';
}
add_filter('excerpt_more', 'ota_child_excerpt_more');

/**
 * Remove Emoji Scripts (Performance Optimization)
 */
function ota_child_disable_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'ota_child_disable_emojis');

/**
 * Disable WordPress Embeds (Performance Optimization)
 */
function ota_child_disable_embeds() {
    wp_deregister_script('wp-embed');
}
add_action('wp_footer', 'ota_child_disable_embeds');

/**
 * Custom Logo Support
 */
function ota_child_custom_logo_setup() {
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 180,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => ['site-title', 'site-description'],
    ]);
}
add_action('after_setup_theme', 'ota_child_custom_logo_setup');

/**
 * Healthcheck: Verify child theme is active
 */
function ota_child_healthcheck() {
    return [
        'active' => true,
        'version' => OTA_CHILD_VERSION,
        'parent_theme' => 'travelfic',
        'header_override' => has_filter('travelfic_header', 'ota_child_render_header'),
        'footer_override' => has_filter('travelfic_footer', 'ota_child_render_footer'),
    ];
}

// Log successful activation
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('[OTA_CHILD] Child theme active. Header/footer overrides in place.');
}
