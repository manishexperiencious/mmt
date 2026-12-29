<?php defined('ABSPATH') || exit;
$checks = [
'flights'=>['Compare baggage allowances','Check the departure terminal','Allow time for airport transfers'],
'buses'=>['Confirm the pickup landmark','Check seater or sleeper layout','Check the arrival day for overnight trips'],
'trains'=>['Confirm the station code','Check your coach and berth class','Verify ticket status with the operator'],
'hotels'=>['Check room occupancy limits','Compare meal plans','Confirm check-in and check-out times'],
'homestays'=>['Review the house rules','Check which spaces are shared','Arrange key collection with your host'],
'cabs'=>['Share the pickup location with the driver','Confirm tolls and parking fees','Check luggage space'],
'holidays'=>['Check the daily itinerary','Review included meals and transport','Keep a free afternoon for exploring'],
'activities'=>['Find the meeting point','Confirm minimum age and equipment','Check the weather and opening hours']
];
?>
<section class="wt-tools">
<div class="panel" id="budget">
  <h2>Estimate your trip cost</h2>
  <p>Enter costs for the whole group in rupees.</p>
  <div class="wt-costs">
  <?php foreach (['Transport'=>3000,'Stay'=>4000,'Food & activities'=>2000,'Travellers'=>2] as $name=>$amount): ?>
    <label><?php echo esc_html($name); ?><input type="number" required min="<?php echo $name==='Travellers'?1:0; ?>" value="<?php echo (int)$amount; ?>"></label>
  <?php endforeach; ?>
  </div>
  <output aria-live="polite"></output>
  <button id="wt-reset">Reset estimate</button>
</div>
<div class="panel wt-check">
  <h2>Before you go</h2>
  <p>Tick off the details as you plan.</p>
  <?php foreach ($checks[wt_page()] ?? ['Compare travel options','Choose where to stay','Download your day-by-day itinerary'] as $item): ?>
    <label><input type="checkbox"><span><?php echo esc_html($item); ?></span></label>
  <?php endforeach; ?>
  <a href="<?php echo esc_url(wt_url('my-trips')); ?>">View saved trips →</a>
</div>
</section>
<section class="wt-banner">
 <h2>A few days away?</h2>
 <p>Pick a destination and download a day-by-day guide to take offline.</p>
 <a href="<?php echo esc_url(wt_url('planner')); ?>">Build my itinerary →</a>
</section>
