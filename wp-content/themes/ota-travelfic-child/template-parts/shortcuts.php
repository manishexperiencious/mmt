<?php
defined('ABSPATH') || exit;
$service = wt_page()==='home'?'flights':wt_page();
$local = in_array($service,['hotels','homestays','activities'],true);
$routes = [
    'flights'=>['Delhi|Mumbai','Mumbai|Goa','Bengaluru|Delhi','Kochi|Hyderabad','Chennai|Kolkata','Jaipur|Pune'],
    'holidays'=>['Delhi|Goa','Mumbai|Kochi','Bengaluru|Jaipur','Mumbai|Agra','Delhi|Kolkata','Chennai|Goa'],
    'trains'=>['Delhi|Agra','Mumbai|Pune','Chennai|Bengaluru','Delhi|Jaipur','Mumbai|Ahmedabad','Bengaluru|Kochi'],
];
$choices = $local ? ['Goa','Jaipur','Kochi','Agra','Mumbai','Delhi'] :
    ($routes[$service] ?? ['Delhi|Jaipur','Mumbai|Pune','Bengaluru|Chennai','Delhi|Agra','Hyderabad|Bengaluru','Jaipur|Agra']);
$titles=['buses'=>'Popular bus routes','cabs'=>'Intercity cab routes','trains'=>'Popular train routes','flights'=>'Popular flight routes','holidays'=>'Holiday ideas','hotels'=>'Find hotels by city','activities'=>'Things to do by city','homestays'=>'Explore homestays by city'];
?>
<section class="wt-quick">
<div class="line"><h2><?php echo esc_html($titles[$service]); ?></h2><button aria-expanded="false" aria-controls="wt-routes" id="wt-all">Show all ↓</button></div>
<div id="wt-routes">
<?php foreach ($choices as $i=>$choice) :
    $pair=explode('|',$choice); ?>
    <button type="button" data-route="<?php echo esc_attr($choice); ?>" <?php if ($i>=3) echo 'hidden'; ?>>
        <?php echo wt_icon(WT_SERVICES[$service][1]); ?>
        <span><?php echo esc_html(implode(' → ',$pair)); ?><small>Search <?php echo esc_html(strtolower(WT_SERVICES[$service][0])); ?></small></span>
        <?php echo wt_icon('arrow-right'); ?>
    </button>
<?php endforeach; ?>
</div>
</section>
