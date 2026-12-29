<?php defined('ABSPATH') || exit;
$page = wt_page();
$service = $page==='home' ? 'flights' : $page;
$intro = [
 'flights'=>'Compare flight times and cabin options for your next getaway.',
 'buses'=>'Compare departures, choose a seat or sleeper and save your route.',
 'hotels'=>'Explore rooms, compare nightly prices and plan your stay.',
 'trains'=>'Compare train times and classes for your next rail journey.',
 'homestays'=>'Find a private room, a villa or a home for the whole group.',
 'cabs'=>'Choose your pickup time and compare rides between cities.',
 'holidays'=>'Choose a destination and build a break around your dates.',
 'activities'=>'Discover food walks, sightseeing and outdoor adventures.',
];
$photo = get_the_post_thumbnail_url(get_queried_object_id(),'full');
if (!$photo && isset($intro[$service]) && $service!=='flights') $photo=get_stylesheet_directory_uri().'/assets/scenes/'.$service.'.jpg';
?>
<header class="wt-bar" id="wt-top">
  <div class="top">
    <a class="logo" href="<?php echo esc_url(wt_url('home')); ?>">
      <?php if (has_custom_logo()) :
        echo wp_get_attachment_image(get_theme_mod('custom_logo'),'medium',false,['alt'=>get_bloginfo('name')]);
      else :
        echo wt_icon('send'), esc_html(get_bloginfo('name'));
      endif; ?>
    </a>
    <details id="wt-menu"><summary>Explore ▾</summary>
      <div class="wt-menu-box"><?php wt_nav(); ?>
        <a href="<?php echo esc_url(wt_url('home').'#offers'); ?>">Offers</a>
        <a href="<?php echo esc_url(wt_url('home').'#destinations'); ?>">Destinations</a>
        <a href="<?php echo esc_url(wt_url('planner')); ?>">Trip planner</a>
        <a href="#faq">Help &amp; FAQs</a>
      </div>
    </details>
    <a class="wide" href="<?php echo esc_url(wt_url('home').'#offers'); ?>">Offers</a>
    <a class="wide" href="<?php echo esc_url(wt_url('home').'#destinations'); ?>">Destinations</a>
    <a class="wide" href="<?php echo esc_url(wt_url('planner')); ?>"><?php echo wt_icon('map'); ?>Trip planner</a>
    <a class="wide" href="#faq"><?php echo wt_icon('circle-help'); ?>Help</a>
    <a href="<?php echo esc_url(wt_url('my-trips')); ?>"><?php echo wt_icon('luggage'); ?>My trips</a>
  </div>
</header>
<div class="wt-hero">
  <img alt="" fetchpriority="high" src="<?php echo esc_url($photo ?: wt_assets().'wing.jpg'); ?>">
  <h1><?php echo esc_html(get_the_title(get_queried_object_id())); ?></h1>
  <?php if(isset($intro[$service])) : ?><p><?php echo esc_html($intro[$service]); ?></p><?php endif; ?>
</div>
