<?php
use OtaCore\Core\Travel;
defined('ABSPATH') || exit;
$images=get_stylesheet_directory_uri().'/assets/discover/';
$places=wt_destinations();
$collections=[];
foreach (['hotels','holidays'] as $service) {
    $holiday=$service==='holidays';
    $cities=$holiday ? ['Jaipur','Goa','Kochi','Mumbai','Delhi','Agra'] : ['Goa','Bengaluru','Jaipur','Delhi','Mumbai','Kochi'];
    $photos=$holiday ? ['pinkcity','beach','canal','mumbai','delhi','agra'] : ['resort','suite','room','pool','terrace','hotels'];
    $items=[];
    $posts=Travel::published(Travel::TYPES[$service]);
    // New admin listings get first position. City-neutral listings can be explored in several cities.
    foreach (array_reverse($posts) as $post_item) {
        $price=(int)get_post_meta($post_item->ID,'_wt_price',true);
        if (!$price) continue;
        $items[]=['price'=>$price,'name'=>$post_item->post_title,'image'=>get_the_post_thumbnail_url($post_item,'large'),
            'to'=>get_post_meta($post_item->ID,'_wt_to',true),'from'=>get_post_meta($post_item->ID,'_wt_from',true),
            'link'=>get_permalink($post_item)];
    }
    $cards=[];
    $seen=[];
    for ($pass=0; $pass<count($cities) && ($pass===0 || count($cards)<6); $pass++) {
        foreach ($items as $item) {
            $i=count($cards)%count($cities);
            $to=$item['to'] ?: $cities[$i];
            $from=$item['from'] ?: ($to==='Delhi'?'Mumbai':'Delhi');
            if ($holiday && $from===$to) continue;
            $identity=$item['link'].'|'.$to;
            if (isset($seen[$identity])) continue;
            $seen[$identity]=true;
            $photo=$photos[$i];
            if ($holiday) $photo=['Kochi'=>'canal','Jaipur'=>'pinkcity','Goa'=>'beach'][$to] ?? strtolower($to);
            $src=$images.$photo.'.jpg';
            if ($photo==='agra') $src=wt_assets().'agra.jpg';
            elseif (!in_array($photo,['pinkcity','canal','beach','delhi','mumbai','bengaluru','resort','suite','room','pool','terrace'],true))
                $src=get_stylesheet_directory_uri().'/assets/scenes/'.$service.'.jpg';
            $params=['to'=>$to,'departure'=>wp_date('Y-m-d',strtotime('+2 days'))];
            if ($holiday) $params['from']=$from;
            $cards[]=$item+['city'=>$to,'photo'=>$item['image'] ?: $src,'search'=>add_query_arg($params,wt_url($service))];
            if ($pass && count($cards)>=6) break;
        }
    }
    $collections[$service]=$cards;
}
$offers=[];
foreach (array_reverse(Travel::published('ota_offer')) as $offer) {
    $offers[]=['Offer',$offer->post_title,wp_trim_words(get_the_excerpt($offer),14),get_the_post_thumbnail_url($offer,'medium') ?: $images.'beach.jpg',get_permalink($offer),'View offer'];
}
$ideas=[
    ['hotels',0,'A night away','Check stays'],
    ['holidays',0,'Three days','Explore packages'],
    ['hotels',1,'City break','Check stays'],
    ['holidays',2,'A short break','Explore packages'],
];
foreach ($ideas as [$service,$index,$headline,$cta]) {
    $pick=$collections[$service][$index] ?? null;
    if (!$pick) continue;
    $hotel=$service==='hotels';
    $offers[]=[$hotel?'Hotels':'Holidays',$headline.' in '.$pick['city'],'Sample price ₹'.number_format_i18n($pick['price']).($hotel?' per room/night':' per person for 3 days'),($hotel && !$index ? $images.'terrace.jpg' : $pick['photo']),$pick['search'],$cta];
}
$offers[]=['Flights','Fly from Delhi to Mumbai','Explore sample fares for your next city break.',$images.'air.jpg',wt_url('flights'),'Find flights'];
?>
<section class="wt-shelf panel" id="offers" aria-label="Offers carousel">
 <div class="shelf-title"><h2>Offers &amp; deals</h2>
 <button class="wt-view" aria-controls="deal-list" aria-expanded="false">View all →</button>
 <div class="wt-arrows"><button aria-label="Previous offer">‹</button><button aria-label="Next offer">›</button></div></div>
 <div class="deal-tabs">
 <?php foreach (array_unique(array_merge(['All'],array_column($offers,0))) as $label): ?>
  <button aria-pressed="<?php echo $label==='All'?'true':'false'; ?>"><?php echo esc_html($label); ?></button>
 <?php endforeach; ?>
 </div>
 <div class="deal-row" id="deal-list">
 <?php foreach ($offers as [$tag,$headline,$description,$photo,$href,$cta]): ?>
  <a href="<?php echo esc_url($href); ?>" data-category="<?php echo esc_attr($tag); ?>">
   <img src="<?php echo esc_url($photo); ?>" alt="">
   <span><small><?php echo esc_html($tag); ?></small><strong><?php echo esc_html($headline); ?></strong>
    <em><?php echo esc_html($description); ?></em><b><?php echo esc_html($cta); ?> →</b></span>
  </a>
 <?php endforeach; ?>
 </div>
</section>
<?php foreach (['hotels'=>'Featured hotels','holidays'=>'Holiday packages','destinations'=>'Popular destinations'] as $group=>$title):
    $dest=$group==='destinations';
    $rows=$dest ? $places : $collections[$group];
    $limit=$dest?6:4;
    $hotel=$group==='hotels';
?>
<section class="wt-shelf panel" id="<?php echo esc_attr($group); ?>">
 <div class="shelf-title"><h2><?php echo esc_html($title); ?></h2>
 <?php if (count($rows)>$limit): ?>
  <button class="wt-view" aria-expanded="false" aria-controls="list-<?php echo esc_attr($group); ?>">View all →</button>
 <?php else: ?>
  <a href="<?php echo esc_url(wt_url($dest?'planner':$group)); ?>">View all →</a>
 <?php endif; ?>
 </div>
 <div class="wt-gallery" id="list-<?php echo esc_attr($group); ?>">
 <?php foreach ($rows as $key=>$row): ?>
 <?php if ($dest): ?>
  <a href="<?php echo esc_url(add_query_arg('city',rawurlencode((string)$key),wt_url('planner'))); ?>">
   <img loading="lazy" src="<?php echo esc_url($row['image']); ?>" alt="">
   <strong><?php echo esc_html($key); ?></strong><small><?php echo esc_html($row['theme']); ?></small>
  </a>
 <?php else: ?>
  <div class="wt-product">
   <a href="<?php echo esc_url($row['search']); ?>">
    <img loading="lazy" src="<?php echo esc_url($row['photo']); ?>" alt="">
    <small><?php echo esc_html($row['city'].($hotel?'':' · 3 days')); ?></small>
    <strong><?php echo esc_html($row['name']); ?></strong>
    <span>₹<?php echo esc_html(number_format_i18n($row['price'])); ?> <em><?php echo $hotel?'per night':'per person'; ?></em></span>
   </a>
   <div><a href="<?php echo esc_url($row['link']); ?>">Details</a><a href="<?php echo esc_url($row['search']); ?>">Compare →</a></div>
  </div>
 <?php endif; endforeach; ?>
 </div>
 <?php if (!$rows): ?><p>New listings are coming soon. Browse another category in Explore.</p><?php elseif (!$dest): ?><small>Sample prices in INR · <?php echo $hotel?'One standard room':'Three-day trips'; ?> · No live reservations</small><?php endif; ?>
</section>
<?php endforeach; ?>
