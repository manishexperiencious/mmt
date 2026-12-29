<?php
/**
 * MMT-inspired top utility header + compact vertical bar.
 */

defined('ABSPATH') || exit;

$brand_name = ota_child_brand_name();
$currency   = isset($_COOKIE['ota_currency']) ? strtoupper(sanitize_key((string) wp_unslash($_COOKIE['ota_currency']))) : 'INR';
if (!in_array($currency, ['INR', 'USD', 'EUR', 'GBP', 'AED'], true)) {
    $currency = 'INR';
}
$current_user = wp_get_current_user();
?>
<header class="ota-header" data-ota-header>
    <div class="ota-container ota-header-inner">
        <a class="ota-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr($brand_name); ?>">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <span class="ota-logo-mark" aria-hidden="true">W</span>
                <span class="ota-logo-text"><?php echo esc_html($brand_name); ?></span>
            <?php endif; ?>
        </a>

        <nav class="ota-utility-nav" aria-label="<?php esc_attr_e('Utility Navigation', 'ota-travelfic-child'); ?>">
            <a href="<?php echo esc_url(home_url('/support/?topic=partner')); ?>" class="ota-util-link">
                <strong><?php esc_html_e('List Your Property', 'ota-travelfic-child'); ?></strong>
                <span><?php esc_html_e('Grow your bookings', 'ota-travelfic-child'); ?></span>
            </a>
            <a href="<?php echo esc_url(home_url('/support/?topic=corporate')); ?>" class="ota-util-link">
                <strong><?php esc_html_e('Corporate Travel', 'ota-travelfic-child'); ?></strong>
                <span><?php esc_html_e('GST business fares', 'ota-travelfic-child'); ?></span>
            </a>
            <a href="<?php echo esc_url(home_url('/my-trips/')); ?>" class="ota-util-link">
                <strong><?php esc_html_e('My Trips', 'ota-travelfic-child'); ?></strong>
                <span><?php esc_html_e('Manage bookings', 'ota-travelfic-child'); ?></span>
            </a>
            <select class="ota-currency-select" data-ota-currency aria-label="<?php esc_attr_e('Display Currency', 'ota-travelfic-child'); ?>">
                <?php foreach (['INR', 'USD', 'EUR', 'GBP', 'AED'] as $code) : ?>
                    <option value="<?php echo esc_attr($code); ?>" <?php selected($currency, $code); ?>><?php echo esc_html($code); ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (is_user_logged_in()) : ?>
                <a href="<?php echo esc_url(home_url('/my-trips/')); ?>" class="ota-auth-btn">
                    <?php echo esc_html($current_user->display_name ?: __('Account', 'ota-travelfic-child')); ?>
                </a>
            <?php else : ?>
                <a href="<?php echo esc_url(home_url('/my-trips/?login=1')); ?>" class="ota-auth-btn">
                    <?php esc_html_e('Login / Sign Up', 'ota-travelfic-child'); ?>
                </a>
            <?php endif; ?>
        </nav>

        <button type="button" class="ota-menu-toggle" data-ota-drawer-open aria-label="<?php esc_attr_e('Open Menu', 'ota-travelfic-child'); ?>" aria-expanded="false">
            <span aria-hidden="true">&#9776;</span>
        </button>
    </div>

    <div class="ota-mobile-drawer" data-ota-drawer hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Mobile Navigation', 'ota-travelfic-child'); ?>">
        <div class="ota-drawer-panel">
            <button type="button" class="ota-drawer-close" data-ota-drawer-close aria-label="<?php esc_attr_e('Close Menu', 'ota-travelfic-child'); ?>">&times;</button>
            <ul class="ota-drawer-links">
                <li><a href="<?php echo esc_url(home_url('/flights/')); ?>"><?php esc_html_e('Flights', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/hotels/')); ?>"><?php esc_html_e('Hotels & Homestays', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/holidays/')); ?>"><?php esc_html_e('Holiday Packages', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/buses/')); ?>"><?php esc_html_e('Buses', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/cabs/')); ?>"><?php esc_html_e('Cabs', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/activities/')); ?>"><?php esc_html_e('Activities', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/offers/')); ?>"><?php esc_html_e('Offers & Deals', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/my-trips/')); ?>"><?php esc_html_e('My Trips', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/support/')); ?>"><?php esc_html_e('24x7 Support', 'ota-travelfic-child'); ?></a></li>
            </ul>
        </div>
    </div>
</header>
