<?php
/**
 * MMT-style 12-band homepage shell.
 * Delegates interactive widgets to ota-core shortcodes / Gutenberg blocks with graceful fallbacks.
 */

defined('ABSPATH') || exit;

get_header();

$has_shortcode = static function (string $tag): bool {
    return shortcode_exists($tag);
};
?>
<main id="tf-site-content" class="ota-main ota-home-main">
    <!-- Band 1: Hero + Floating Tabbed Search Card -->
    <section class="ota-hero-band" aria-label="<?php esc_attr_e('Travel Search', 'ota-travelfic-child'); ?>">
        <div class="ota-container">
            <?php if ($has_shortcode('ota_search_hero')) : ?>
                <?php echo do_shortcode('[ota_search_hero default_tab="flights"]'); ?>
            <?php else : ?>
                <div class="ota-search-placeholder ota-card">
                    <h1><?php echo esc_html(ota_child_brand_name()); ?> — <?php esc_html_e('Flights, Hotels & Holiday Packages', 'ota-travelfic-child'); ?></h1>
                    <p><?php esc_html_e('Activate the ota-core plugin to enable live tabbed travel search, offers, and booking.', 'ota-travelfic-child'); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Band 2: Explore More Strip -->
    <section class="ota-section ota-explore-strip">
        <div class="ota-container">
            <div class="ota-pill-strip" role="navigation" aria-label="<?php esc_attr_e('Explore More', 'ota-travelfic-child'); ?>">
                <a class="ota-explore-pill" href="<?php echo esc_url(home_url('/blog/')); ?>"><?php esc_html_e('Travel Guides', 'ota-travelfic-child'); ?></a>
                <a class="ota-explore-pill" href="<?php echo esc_url(home_url('/support/?topic=insurance')); ?>"><?php esc_html_e('Travel Insurance', 'ota-travelfic-child'); ?></a>
                <a class="ota-explore-pill" href="<?php echo esc_url(home_url('/support/?topic=forex')); ?>"><?php esc_html_e('Forex Card', 'ota-travelfic-child'); ?></a>
                <a class="ota-explore-pill" href="<?php echo esc_url(home_url('/offers/?category=gift-cards')); ?>"><?php esc_html_e('Gift Cards', 'ota-travelfic-child'); ?></a>
                <a class="ota-explore-pill" href="<?php echo esc_url(home_url('/support/?topic=corporate')); ?>"><?php esc_html_e('Group / Corporate', 'ota-travelfic-child'); ?></a>
                <a class="ota-explore-pill" href="<?php echo esc_url(home_url('/support/?topic=visa')); ?>"><?php esc_html_e('Visa Assist', 'ota-travelfic-child'); ?></a>
            </div>
        </div>
    </section>

    <!-- Band 3: Offers Tabbed Carousel -->
    <section class="ota-section">
        <div class="ota-container">
            <div class="ota-card ota-section-card">
                <div class="ota-section-head">
                    <h2><?php esc_html_e('Offers & Deals', 'ota-travelfic-child'); ?></h2>
                    <a class="ota-view-all" href="<?php echo esc_url(home_url('/offers/')); ?>"><?php esc_html_e('View All', 'ota-travelfic-child'); ?> &rarr;</a>
                </div>
                <?php echo $has_shortcode('ota_offers_carousel') ? do_shortcode('[ota_offers_carousel vertical="all" limit="8"]') : ''; ?>
            </div>
        </div>
    </section>

    <!-- Band 4: Flagship Hotel Stores / Featured Stays -->
    <section class="ota-section">
        <div class="ota-container">
            <div class="ota-card ota-section-card">
                <div class="ota-section-head">
                    <h2><?php esc_html_e('Flagship Stays & Hotels', 'ota-travelfic-child'); ?></h2>
                    <a class="ota-view-all" href="<?php echo esc_url(home_url('/hotels/')); ?>"><?php esc_html_e('Explore Hotels', 'ota-travelfic-child'); ?> &rarr;</a>
                </div>
                <?php echo $has_shortcode('ota_hotel_cards') ? do_shortcode('[ota_hotel_cards limit="4" flagship="1"]') : ''; ?>
            </div>
        </div>
    </section>

    <!-- Band 5: Handpicked Collections -->
    <section class="ota-section">
        <div class="ota-container">
            <div class="ota-card ota-section-card">
                <h2><?php esc_html_e('Handpicked Collections for You', 'ota-travelfic-child'); ?></h2>
                <?php echo $has_shortcode('ota_destination_grid') ? do_shortcode('[ota_destination_grid limit="6"]') : ''; ?>
            </div>
        </div>
    </section>

    <!-- Band 6: Unlock Lesser-Known Wonders -->
    <section class="ota-section">
        <div class="ota-container">
            <div class="ota-card ota-section-card">
                <h2><?php esc_html_e('Unlock Lesser-Known Wonders', 'ota-travelfic-child'); ?></h2>
                <?php echo $has_shortcode('ota_destination_grid') ? do_shortcode('[ota_destination_grid limit="4" offbeat="1"]') : ''; ?>
            </div>
        </div>
    </section>

    <!-- Band 7: Popular Flight & Hotel Routes -->
    <section class="ota-section">
        <div class="ota-container">
            <div class="ota-card ota-section-card">
                <h2><?php esc_html_e('Popular Flight Routes', 'ota-travelfic-child'); ?></h2>
                <?php echo $has_shortcode('ota_route_fares') ? do_shortcode('[ota_route_fares vertical="flight" limit="8"]') : ''; ?>
            </div>
        </div>
    </section>

    <!-- Band 8: Multi-CMS Inspiration / Travel Guides -->
    <section class="ota-section">
        <div class="ota-container">
            <?php echo $has_shortcode('ota_cms_zone') ? do_shortcode('[ota_cms_zone zone="home-featured" sources="wordpress"]') : ''; ?>
        </div>
    </section>

    <!-- Band 9: Deal Alerts / Newsletter & Callback -->
    <section class="ota-section">
        <div class="ota-container">
            <div class="ota-card ota-section-card ota-promo-card">
                <h2><?php esc_html_e('Get Exclusive Fare Alerts & Holiday Deals', 'ota-travelfic-child'); ?></h2>
                <?php echo $has_shortcode('ota_enquiry_form') ? do_shortcode('[ota_enquiry_form type="newsletter"]') : ''; ?>
            </div>
        </div>
    </section>

    <!-- Band 10: Trust Strip -->
    <section class="ota-section">
        <div class="ota-container">
            <?php echo $has_shortcode('ota_trust_badges') ? do_shortcode('[ota_trust_badges]') : ''; ?>
        </div>
    </section>

    <!-- Band 11: Travel FAQs (FAQPage JSON-LD) -->
    <section class="ota-section">
        <div class="ota-container">
            <div class="ota-card ota-section-card">
                <h2><?php esc_html_e('Frequently Asked Questions', 'ota-travelfic-child'); ?></h2>
                <?php echo $has_shortcode('ota_faqs') ? do_shortcode('[ota_faqs vertical="general"]') : ''; ?>
            </div>
        </div>
    </section>
</main>
<!-- Band 12: Multi-Column Footer is rendered via travelfic_footer hook -->
<?php
get_footer();
