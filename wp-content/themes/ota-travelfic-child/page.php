<?php
/**
 * Full-width page override bypassing Travelfic's default banner & right sidebar.
 */

defined('ABSPATH') || exit;

get_header();
?>
<main id="tf-site-content" class="ota-main ota-page-main">
    <div class="ota-container">
        <?php get_template_part('template-parts/breadcrumbs'); ?>
        <?php
        while (have_posts()) :
            the_post();
            the_content();
        endwhile;
        ?>
    </div>
</main>
<?php
get_footer();
