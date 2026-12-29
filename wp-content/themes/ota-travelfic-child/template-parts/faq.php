<?php
use OtaCore\Core\Travel;
defined('ABSPATH') || exit;
$topics = [
'flights'=>['How do I compare return fares?','Choose Round trip, set both dates and select your cabin. The sample total covers both flights for all travellers.'],
'hotels'=>['How is the stay total calculated?','The room price is multiplied by the number of rooms and nights. Choose a different room type to compare estimates.'],
'buses'=>['Can I compare sleeper and seater buses?','Select Bus type below the route fields. Choose Seater, AC seater or AC sleeper and search again. Save both options to compare in My trips.'],
'trains'=>['Does this issue a PNR?','No. You can compare Sleeper and AC classes here. Use an authorised rail provider for live seat availability, tickets and PNRs.'],
'cabs'=>['Is the price per passenger?','The sample cost covers one vehicle. Confirm any additional charges for waiting time, tolls and parking with the operator.'],
'homestays'=>['Can I search for an entire home?','Choose Entire home under Stay type, then select your dates, units and guests. Check the occupancy limit with the host.'],
'holidays'=>['Can I change the length of a package?','Choose three, five or seven days in the Duration selector. Compare the inclusions listed for each result before making plans.'],
'activities'=>['How do I find food tours?','Select a city, set Interest to Food and search. The results show sample experiences for your chosen group size.'],
'planner'=>['How can I use my guide offline?','Select a destination, date and duration. Choose Plan my trip, then Download itinerary to save a text file.'],
];
$topic=$topics[wt_page()==='home'?'flights':wt_page()] ?? null;
$questions=[];
if ($topic) $questions[$topic[0]]=$topic[1];
foreach (Travel::published('ota_faq') as $post_faq) {
    if (!in_array(get_post_meta($post_faq->ID,"_wt_placement",true), ["all",wt_page()],true)) continue;
    $answer=trim(wp_strip_all_tags(strip_shortcodes($post_faq->post_content)));
    if ($answer!=='') $questions[$post_faq->post_title]=$answer;
}
$questions += [
 'How can I compare prices?'=>'Search with the same dates and group size, then use the price menu above the results to sort from lowest or highest. All amounts are illustrative and shown in INR.',
 'Where can I find my saved options?'=>'Choose Save trip beside a result and open My trips in the same browser. Remove an option there when you no longer need it. Clearing site data also removes saved options.',
 'Will I be charged at checkout?'=>'No. UPI, card and pay later are simulations. Use sample names only. No money changes hands and no reservation is created.',
 'Can I download a confirmation?'=>'After demo checkout, choose Download summary. You can reopen it from My trips in the same browser tab. A sample confirmation is not valid for travel.',
 'Why are no results showing?'=>'Try a different city or interest. Search uses published listings in this site’s catalogue. Live availability must be checked with the travel provider.',
];
?>
<section id="faq" class="panel">
<div><h2>Frequently asked questions</h2><p>Planning, sample fares and checkout</p><button type="button" aria-expanded="false" id="wt-expand">Expand all +</button></div>
<div><?php foreach ($questions as $question=>$answer): ?>
 <details><summary><?php echo esc_html($question); ?></summary><p><?php echo esc_html($answer); ?></p></details>
<?php endforeach; ?></div>
</section>
