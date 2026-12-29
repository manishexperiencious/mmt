<?php defined('ABSPATH') || exit; ?>
<footer class="wt-foot">
<section>
  <div><strong><?php echo wt_icon('send'); ?> <?php bloginfo('name'); ?></strong>
    <p>Explore India by air, rail and road. Compare sample fares, plan each day and keep your favourite trips together.</p>
    <a href="<?php echo esc_url(wt_url('home')); ?>">Start a new search →</a></div>
  <div><b>Travel services</b><?php wt_nav(); ?></div>
  <div><b>Plan your trip</b>
    <a href="<?php echo esc_url(wt_url('planner')); ?>">Itinerary builder</a>
    <a href="<?php echo esc_url(wt_url('my-trips')); ?>">Saved trips</a>
    <a href="<?php echo esc_url(wt_url('home').'#budget'); ?>">Budget calculator</a>
    <a href="#faq">Frequently asked questions</a>
    <?php echo get_the_privacy_policy_link(); ?>
  </div>
  <div><b>Destination guides</b>
    <?php foreach(array_slice(wt_destinations(),0,6,true) as $city=>$guide): ?>
      <a href="<?php echo esc_url(add_query_arg('city',rawurlencode((string)$city),wt_url('planner'))); ?>"><?php echo esc_html($city); ?></a>
    <?php endforeach; ?>
    <a href="<?php echo esc_url(wt_url('planner')); ?>">All guides →</a>
  </div>
</section>
<section class="wt-bottom"><span>© <?php echo esc_html(wp_date('Y').' '.get_bloginfo('name')); ?> · Demo only · No live bookings or charges</span><a href="#wt-top">Back to top ↑</a></section>
</footer>
