<?php
use OtaCore\Core\Travel;
defined('ABSPATH') || exit;
$key = wt_page();
get_header();
?>
<main id="tf-site-content">
<?php while (have_posts()) : the_post(); ?>
    <?php if (trim(get_the_content()) !== '' || $key==='listing') : ?>
        <section class="panel editorial">
            <?php the_content(); ?>
            <?php if ($key==='listing') :
                $service = array_search(get_post_type(),Travel::TYPES,true);
                $target = $service ?: (get_post_type()==='ota_destination'?'planner':'home'); ?>
                <a href="<?php echo esc_url(wt_url($target)); ?>">Explore trips →</a>
            <?php endif; ?>
        </section>
    <?php endif; ?>
    <?php if (in_array($key, WT_CHECKOUT, true)) : ?>
        <?php get_template_part('template-parts/'.$key); ?>
    <?php elseif ($key!=='listing') : ?>
        <section class="panel" aria-label="Travel planner">
            <nav aria-label="Travel services"><?php wt_nav(); ?></nav>
            <div id="search"><?php if ($key==='planner') get_template_part('template-parts/planner'); ?></div>
        </section>
        <section id="results" hidden></section>
        <section id="explore">
        <?php if (isset(WT_SERVICES[$key]) || $key==='home') get_template_part('template-parts/shortcuts'); ?>
        <?php if ($key==='home' && ($offers=Travel::published('ota_offer'))) : ?>
            <h2>Offers &amp; deals</h2>
            <div class="wt-offers">
            <?php foreach ($offers as $offer) : ?>
                <a class="panel" href="<?php echo esc_url(get_permalink($offer)); ?>">
                    <?php echo get_the_post_thumbnail($offer,'medium'); ?>
                    <strong><?php echo esc_html($offer->post_title); ?></strong>
                    <p><?php echo esc_html(get_the_excerpt($offer)); ?></p>
                </a>
            <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php if ($key!=='planner' && ($places=wt_destinations())) : ?>
            <div class="line"><h2>Popular destinations</h2><a href="<?php echo esc_url(wt_url('planner')); ?>">Trip planner <?php echo wt_icon('arrow-right'); ?></a></div>
            <div class="cards">
            <?php foreach ($places as $city=>$guide) : ?>
                <a href="<?php echo esc_url(add_query_arg('city',rawurlencode((string)$city),wt_url('planner'))); ?>">
                    <img loading="lazy" alt="" src="<?php echo esc_url($guide['image']); ?>">
                    <b><?php echo esc_html($city); ?></b><?php echo esc_html($guide['theme']); ?><?php echo wt_icon('arrow-right'); ?>
                </a>
            <?php endforeach; ?>
            </div>
        <?php endif; ?>
        </section>
    <?php endif; ?>
    <?php if (isset(WT_SERVICES[$key]) || in_array($key, ["home","planner"], true)) get_template_part("template-parts/tools"); ?>
    <?php get_template_part("template-parts/faq"); ?>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
