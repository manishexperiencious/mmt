<?php
/**
 * Band 12: High-density dark navy multi-column footer matching MMT IA with original branding.
 */

defined('ABSPATH') || exit;

$brand_name = ota_child_brand_name();
$brand_opts = get_option('ota_brand_settings', []);
$disclosure = is_array($brand_opts) && !empty($brand_opts['affiliate_disclosure'])
    ? (string) $brand_opts['affiliate_disclosure']
    : __('Some travel links on this platform may direct to trusted partner suppliers. Final fares and availability are confirmed before payment.', 'ota-travelfic-child');
?>
<footer class="ota-footer">
    <div class="ota-container ota-footer-grid">
        <div>
            <h3><?php esc_html_e('Product Offering', 'ota-travelfic-child'); ?></h3>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/flights/')); ?>"><?php esc_html_e('Flights', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/hotels/')); ?>"><?php esc_html_e('Hotels & Resorts', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/hotels/?type=homestay')); ?>"><?php esc_html_e('Homestays & Villas', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/holidays/')); ?>"><?php esc_html_e('Holiday Packages', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/buses/')); ?>"><?php esc_html_e('Bus Tickets', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/cabs/')); ?>"><?php esc_html_e('Cab Bookings', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/activities/')); ?>"><?php esc_html_e('Activities & Tours', 'ota-travelfic-child'); ?></a></li>
            </ul>
        </div>
        <div>
            <h3><?php esc_html_e('About the Site', 'ota-travelfic-child'); ?></h3>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/about/')); ?>"><?php esc_html_e('About Us', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/blog/')); ?>"><?php esc_html_e('Travel Guides & Blog', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/destinations/')); ?>"><?php esc_html_e('Destinations', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/support/?topic=corporate')); ?>"><?php esc_html_e('Corporate Travel', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/support/?topic=partner')); ?>"><?php esc_html_e('List Your Property', 'ota-travelfic-child'); ?></a></li>
            </ul>
        </div>
        <div>
            <h3><?php esc_html_e('Quick Links', 'ota-travelfic-child'); ?></h3>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/offers/')); ?>"><?php esc_html_e('Offers & Coupons', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/my-trips/')); ?>"><?php esc_html_e('My Trips', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/support/')); ?>"><?php esc_html_e('24x7 Customer Support', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/sitemap_index.xml')); ?>"><?php esc_html_e('Sitemap', 'ota-travelfic-child'); ?></a></li>
            </ul>
        </div>
        <div>
            <h3><?php esc_html_e('Important Links', 'ota-travelfic-child'); ?></h3>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><?php esc_html_e('Privacy Policy', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/terms/')); ?>"><?php esc_html_e('Terms & Conditions', 'ota-travelfic-child'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/cancellation-policy/')); ?>"><?php esc_html_e('Cancellation & Refunds', 'ota-travelfic-child'); ?></a></li>
            </ul>
        </div>
    </div>

    <div class="ota-footer-bottom">
        <div class="ota-container">
            <p class="ota-footer-disclosure"><?php echo esc_html($disclosure); ?></p>
            <p class="ota-footer-copy">&copy; <?php echo esc_html(gmdate('Y') . ' ' . $brand_name); ?>. <?php esc_html_e('All rights reserved.', 'ota-travelfic-child'); ?></p>
        </div>
    </div>
</footer>
