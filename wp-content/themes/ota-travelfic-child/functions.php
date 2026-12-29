<?php
use OtaCore\Core\Travel;

defined('ABSPATH') || exit;

// Travelfic 1.3.3 checks plugin activation from frontend hooks.
if (!function_exists('is_plugin_active')) {
    require_once ABSPATH . 'wp-admin/includes/plugin.php';
}

const WT_VERSION = '1.3.0';
const WT_SERVICES = [
    'flights'=>['Flights','plane'], 'hotels'=>['Hotels','hotel'],
    'trains'=>['Trains','train-front'], 'buses'=>['Buses','bus'],
    'cabs'=>['Cabs','car'], 'holidays'=>['Holiday Packages','tree-palm'],
    'homestays'=>['Homestays','house'], 'activities'=>['Activities','binoculars'],
];
const WT_CHECKOUT = ['trip-details','travellers','payment','confirmation'];

function wt_page(): string {
    if (!class_exists(Travel::class) || !is_singular() || post_password_required()) return '';
    if (is_singular(array_merge(array_values(Travel::TYPES), ['ota_offer','ota_destination']))) return 'listing';
    if (!is_page()) return '';
    return (string) array_search(get_queried_object_id(), Travel::pages(), true);
}

function wt_url(string $key): string {
    $id = Travel::pages()[$key] ?? 0;
    return $id && get_post_status($id)==='publish' ? get_permalink($id) : home_url('/');
}

function wt_assets(): string {
    return get_stylesheet_directory_uri().'/assets/app/';
}

function wt_icon(string $name): string {
    return '<svg aria-hidden="true"><use href="'.esc_url(wt_assets().'icons.svg#'.$name).'"></use></svg>';
}

function wt_nav(): void {
    $active = wt_page()==='home' ? 'flights' : wt_page();
    foreach (WT_SERVICES as $key=>[$label,$icon]) {
        if (empty(Travel::pages()[$key]) || get_post_status(Travel::pages()[$key])!=='publish') continue;
        printf('<a href="%s"%s>%s%s</a>',esc_url(wt_url($key)), $key===$active?' aria-current="page"':'',wt_icon($icon),esc_html($label));
    }
}

function wt_destinations(): array {
    $guides = [];
    foreach (Travel::published('ota_destination') as $place) {
        $stops = preg_split('/\R/',get_post_meta($place->ID,'_wt_stops',true));
        $stops = array_values(array_filter(array_map('trim',$stops)));
        if (!$stops || !$place->post_title) continue;
        $slug = sanitize_title($place->post_title);
        $image = in_array($slug,['agra','goa','kerala','jaipur'],true) ? $slug.'.jpg' : 'wing.jpg';
        $guides[$place->post_title] = [
            'stops'=>array_slice($stops,0,4),
            'theme'=>wp_strip_all_tags($place->post_excerpt),
            'image'=>get_the_post_thumbnail_url($place,'large') ?: wt_assets().$image,
        ];
    }
    foreach (require __DIR__.'/guides.php' as $city=>$guide) {
        if (!isset($guides[$city])) {
            $guide['image']=get_stylesheet_directory_uri().'/assets/discover/'.strtolower($city).'.jpg';
            $guides[$city]=$guide;
        }
    }
    return $guides;
}

// Keep the parent's header.php, footer.php, document hooks and ordinary blog templates.
add_action('wp', static function () {
    if (!wt_page()) return;
    remove_filter('travelfic_header','travelfic_header_callback');
    remove_filter('travelfic_footer','travelfic_footer_callback');
    foreach (['header','footer'] as $part) {
        add_filter('travelfic_'.$part, static function () use ($part) {
            ob_start();
            get_template_part('template-parts/'.$part,'ota');
            return ob_get_clean();
        });
    }
    remove_action('wp_enqueue_scripts','travelfic_scripts');
    remove_action('wp_enqueue_scripts','travelfic_google_fonts_scripts');
    remove_action('wp_head','travelfic_customizer_style');
    add_filter('body_class', static function ($classes) {
        $classes[]='wt-'.wt_page();
        if (in_array(wt_page(),WT_CHECKOUT,true)) $classes[]='checkout';
        return $classes;
    });
    add_filter('template_include', static fn() => get_stylesheet_directory().'/travel.php', 99);
});

add_action('wp_enqueue_scripts', static function () {
    $page = wt_page();
    if (!$page) return;
    $base = wt_assets();
    $checkout = in_array($page,WT_CHECKOUT,true);
    wp_enqueue_style('wt-app',$base.'travel.css',[],WT_VERSION);
    wp_enqueue_style('wt-child',get_stylesheet_uri(),['wt-app'],WT_VERSION);
    if ($checkout) wp_enqueue_style('wt-checkout',$base.'checkout.css',['wt-app'],WT_VERSION);
    wp_enqueue_script('wt-modules',get_stylesheet_directory_uri().'/assets/modules.js',[],WT_VERSION,true);
    if ($page==='home') {
        wp_enqueue_style('wt-discover',get_stylesheet_directory_uri().'/assets/discover.css',['wt-child'],WT_VERSION);
        wp_enqueue_script('wt-discover',get_stylesheet_directory_uri().'/assets/discover.js',[],WT_VERSION,true);
    }
    if ($page==='listing') return;
    $urls = [];
    foreach (Travel::pages() as $key=>$id) $urls[$key]=wt_url($key);
    $config = ['page'=>$page, 'urls'=>$urls, 'assets'=>$base];
    $service = $page==='home' ? 'flights' : $page;
    if (isset(Travel::TYPES[$service])) $config['listings']=Travel::listings($service);
    if ($page==='planner') $config['destinations']=wt_destinations();
    wp_enqueue_script('wt-travel',$base.'travel.js',[],WT_VERSION,true);
    wp_add_inline_script('wt-travel','window.wtConfig = '.wp_json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT).';','before');
    if ($checkout || $page==='planner') {
        wp_enqueue_script('wt-step',$base.($checkout?'checkout':'planner').'.js',['wt-travel'],WT_VERSION,true);
    }
},20);

add_action('admin_notices',static function () {
    if (!current_user_can('manage_options')) return;
    if (!class_exists(Travel::class)) {
        echo '<div class="notice notice-warning"><p>Install and activate WanderTrip OTA Core for travel search and demo checkout.</p></div>';
    } elseif (!Travel::pages()) {
        echo '<div class="notice notice-info"><p><a href="'.esc_url(admin_url('admin.php?page=wandertrip')).'">Set up WanderTrip pages and sample listings</a></p></div>';
    }
});

// Do not advertise a second demo importer on the travel setup screen.
add_action('current_screen', static function ($screen) {
    if ($screen->id==='toplevel_page_wandertrip' || str_starts_with($screen->post_type ?? '', 'ota_')) {
        remove_action('admin_notices','travelfic_starter_template_activation_admin_notice');
    }
});

// Existing FAQ posts stay internal until an editor chooses a public placement.
add_action('add_meta_boxes_ota_faq', static function () {
    add_meta_box('wt_placement', 'Show on website', static function ($post) {
        wp_nonce_field('wt_faq_'.$post->ID, 'wt_faq_token');
        $current = get_post_meta($post->ID, '_wt_placement', true);
        echo '<label>Display this published FAQ on <select name="wt_placement">';
        foreach ([''=>'Internal only','all'=>'All travel pages','home'=>'Homepage'] + array_map(static fn($service) => $service[0], WT_SERVICES) as $key=>$name) {
            printf('<option value="%s" %s>%s</option>',esc_attr($key),selected($current,$key,false),esc_html($name));
        }
        echo '</select></label>';
    }, 'ota_faq', 'side');
});
add_action('save_post_ota_faq', static function ($id) {
    if (!isset($_POST['wt_faq_token'], $_POST['wt_placement']) || !current_user_can('edit_post',$id)
        || wp_is_post_autosave($id) || wp_is_post_revision($id)
        || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wt_faq_token'])),'wt_faq_'.$id)) return;
    $choice = sanitize_key(wp_unslash($_POST['wt_placement']));
    if (isset(WT_SERVICES[$choice]) || in_array($choice,['','home','all'],true)) {
        update_post_meta($id,'_wt_placement',$choice);
    }
});
