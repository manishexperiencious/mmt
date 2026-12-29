<?php defined('ABSPATH') || exit; ?>
<header>
  <div class="top">
    <a class="logo" href="<?php echo esc_url(wt_url('home')); ?>">
      <?php if (has_custom_logo()) :
        echo wp_get_attachment_image(get_theme_mod('custom_logo'),'medium',false,['alt'=>get_bloginfo('name')]);
      else :
        echo wt_icon('send'), esc_html(get_bloginfo('name'));
      endif; ?>
    </a>
    <a href="<?php echo esc_url(wt_url('planner')); ?>"><?php echo wt_icon('map'); ?>Trip planner</a>
    <a href="<?php echo esc_url(wt_url('my-trips')); ?>"><?php echo wt_icon('luggage'); ?>My trips</a>
  </div>
  <h1><?php echo esc_html(get_the_title(get_queried_object_id())); ?></h1>
</header>
