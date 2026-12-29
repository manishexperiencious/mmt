<?php
/**
 * Fixed mobile bottom navigation bar (< 768px).
 */

defined('ABSPATH') || exit;
?>
<nav class="ota-mobile-bottom-nav" aria-label="<?php esc_attr_e('Mobile Bottom Navigation', 'ota-travelfic-child'); ?>">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="<?php echo is_front_page() ? 'is-active' : ''; ?>">
        <span aria-hidden="true">&#127968;</span>
        <span><?php esc_html_e('Home', 'ota-travelfic-child'); ?></span>
    </a>
    <a href="<?php echo esc_url(home_url('/offers/')); ?>" class="<?php echo is_page('offers') || is_post_type_archive('ota_offer') ? 'is-active' : ''; ?>">
        <span aria-hidden="true">&#127991;</span>
        <span><?php esc_html_e('Offers', 'ota-travelfic-child'); ?></span>
    </a>
    <a href="<?php echo esc_url(home_url('/my-trips/')); ?>" class="<?php echo is_page('my-trips') ? 'is-active' : ''; ?>">
        <span aria-hidden="true">&#129523;</span>
        <span><?php esc_html_e('My Trips', 'ota-travelfic-child'); ?></span>
    </a>
    <a href="<?php echo esc_url(home_url('/support/')); ?>" class="<?php echo is_page('support') ? 'is-active' : ''; ?>">
        <span aria-hidden="true">&#128172;</span>
        <span><?php esc_html_e('Support', 'ota-travelfic-child'); ?></span>
    </a>
</nav>
