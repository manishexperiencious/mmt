<?php
namespace OtaCore\Core;

defined('ABSPATH') || exit;

final class Travel
{
    public const TYPES = [
        'flights'=>'ota_flight_route', 'hotels'=>'ota_hotel', 'trains'=>'ota_train_route',
        'buses'=>'ota_bus_route', 'cabs'=>'ota_cab_route', 'holidays'=>'ota_package',
        'homestays'=>'ota_homestay', 'activities'=>'ota_activity',
    ];
    public const PAGES = [
        'home'=>'Where are you headed?', 'flights'=>'Find your next flight', 'hotels'=>'Find a hotel',
        'trains'=>'Search train journeys', 'buses'=>'Find a bus', 'cabs'=>'Plan an intercity ride',
        'holidays'=>'Plan a holiday', 'homestays'=>'Find a homestay', 'activities'=>'Explore local activities',
        'planner'=>'Build your itinerary', 'my-trips'=>'My trips', 'trip-details'=>'Trip details',
        'travellers'=>'Traveller details', 'payment'=>'Review & payment', 'confirmation'=>'Demo confirmation',
    ];

    public static function boot(): void
    {
        // Keep price, route and itinerary fields visible alongside the editor.
        add_filter('use_block_editor_for_post_type', static function ($enabled, $type) {
            return in_array($type, array_merge(array_values(self::TYPES), ['ota_destination']), true) ? false : $enabled;
        }, 10, 2);
        add_action('admin_menu', static function () {
            add_menu_page('WanderTrip', 'WanderTrip', 'manage_options', 'wandertrip', [self::class, 'screen'], 'dashicons-location-alt', 3);
        });
        add_action('admin_post_wt_setup', [self::class,'setup']);
        add_action('add_meta_boxes', static function () {
            add_meta_box('wt_fields', 'WanderTrip details', [self::class,'fields'],
                array_merge(array_values(self::TYPES), ['ota_destination']), 'normal','high');
        });
        add_action('save_post', [self::class,'save']);
    }

    public static function pages(): array
    {
        return (array) get_option('wt_pages', []);
    }

    public static function screen(): void
    {
        $pages = self::pages();
        ?>
        <div class="wrap"><h1>WanderTrip</h1>
        <?php if (get_stylesheet()!=='ota-travelfic-child') : ?>
            <p>Activate the WanderTrip child theme under Appearance → Themes.</p>
        <?php endif; ?>
        <p><?php echo count($pages); ?> of <?php echo count(self::PAGES); ?> pages configured. Edit headings and additional text under Pages.</p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="wt_setup">
            <?php wp_nonce_field('wt_setup'); ?>
            <p><label><input type="checkbox" name="front" value="1"> Set the travel page as the site homepage (changes Reading settings).</label></p>
            <?php if (!get_option('wt_seeded')) : ?>
                <p><label><input type="checkbox" name="examples" value="1"> Publish editable sample listings and four destinations.</label></p>
            <?php endif; ?>
            <?php submit_button('Create missing pages and apply selections'); ?>
        </form>
        <h2>Manage listings</h2>
        <p>Publish a listing with a title and base price. Use the city fields to limit where it appears. Drafts are hidden. Offers appear on the homepage. Destinations supply the planner.</p>
        <?php foreach (array_merge(array_values(self::TYPES), ['ota_destination','ota_offer']) as $type) : ?>
            <a class="button" href="<?php echo esc_url(admin_url('edit.php?post_type='.$type)); ?>"><?php echo esc_html(get_post_type_object($type)->labels->name); ?></a>
        <?php endforeach; ?>
        <h2>Travel pages</h2><ul>
        <?php foreach (self::PAGES as $key=>$title) :
            $id = $pages[$key] ?? 0; ?>
            <li><?php echo esc_html($key); ?> —
            <?php if ($id && get_post_status($id)) : ?>
                <a href="<?php echo esc_url(get_edit_post_link($id)); ?>">Edit</a>
                <?php if (get_post_status($id)==='publish') : ?>
                    <a href="<?php echo esc_url(get_permalink($id)); ?>">View</a>
                <?php else : ?> Unpublished <?php endif; ?>
            <?php else : ?> Pending setup <?php endif; ?></li>
        <?php endforeach; ?></ul></div>
        <?php
    }

    public static function setup(): void
    {
        if (!current_user_can('manage_options')) wp_die('Administrator access required.');
        check_admin_referer('wt_setup');
        self::install(isset($_POST['front']), isset($_POST['examples']));
        wp_safe_redirect(admin_url('admin.php?page=wandertrip'));
        exit;
    }

    private static function insert(array $data): int
    {
        $id = wp_insert_post(wp_slash($data + ['post_status'=>'publish','comment_status'=>'closed']), true);
        if (is_wp_error($id)) wp_die(esc_html($id->get_error_message()));
        return $id;
    }

    public static function install(bool $front, bool $examples): void
    {
        $pages = self::pages();
        foreach (self::PAGES as $key=>$title) {
            if (!empty($pages[$key]) && get_post_type($pages[$key])==='page' && get_post_status($pages[$key])!=='trash') continue;
            // Let WordPress uniquify occupied slugs. Never overwrite an unrelated page.
            $pages[$key] = self::insert(['post_type'=>'page','post_title'=>$title,'post_name'=>$key==='home'?'travel-home':$key]);
            update_option('wt_pages',$pages);
        }
        if ($front && get_post_status($pages['home'])==='publish') {
            update_option('page_on_front', $pages['home']);
            update_option('show_on_front','page');
        }
        if ($examples && !get_option('wt_seeded')) {
            $data = json_decode(file_get_contents(OTA_CORE_DIR.'examples.json'),true,512,JSON_THROW_ON_ERROR);
            foreach ($data as $row) {
                if (get_posts(['post_type'=>$row['post_type'],'post_status'=>'any','title'=>$row['post_title'],'numberposts'=>1])) continue;
                self::insert($row);
            }
            update_option('wt_seeded',1);
        }
        flush_rewrite_rules();
    }

    public static function fields(\WP_Post $post): void
    {
        wp_nonce_field('wt_edit_'.$post->ID,'wt_nonce');
        if ($post->post_type==='ota_destination') {
            echo '<p>Use the title for the place, the excerpt for its tagline and a featured image for the card. Add one itinerary idea per line (up to four days).</p>';
            echo '<textarea name="wt_stops" rows="5" class="widefat">'.esc_textarea(get_post_meta($post->ID,'_wt_stops',true)).'</textarea>';
            return;
        }
        echo '<p>Base price in INR per person, room-night, unit-night or vehicle. The search applies class and quantity adjustments.</p>';
        echo '<label>Price ₹ <input name="wt_price" type="number" min="1" step="1" value="'.esc_attr(get_post_meta($post->ID,'_wt_price',true)).'"></label>';
        $filters = ['to'=>'Destination'];
        if (!in_array($post->post_type, ['ota_hotel','ota_homestay','ota_activity'], true)) $filters['from']='Origin';
        foreach ($filters as $key=>$label) {
            echo '<p><label>'.esc_html($label).' <select name="wt_'.esc_attr($key).'"><option value="">Any city</option>';
            foreach (self::cities() as $city) {
                printf('<option %s>%s</option>', selected(get_post_meta($post->ID,'_wt_'.$key,true),$city,false),esc_html($city));
            }
            echo '</select></label></p>';
        }
        if ($post->post_type==='ota_activity') {
            echo '<label>Interest <select name="wt_interest">';
            foreach (['','Sightseeing','Food','Outdoors'] as $value) {
                printf('<option value="%s" %s>%s</option>',esc_attr($value),selected(get_post_meta($post->ID,'_wt_interest',true),$value,false),esc_html($value ?: 'All'));
            }
            echo '</select></label>';
        }
    }

    private static function cities(): array
    {
        return ['Delhi','Mumbai','Bengaluru','Goa','Jaipur','Chennai','Kolkata','Hyderabad','Kochi','Pune','Agra','Ahmedabad'];
    }

    public static function save(int $id): void
    {
        if (empty($_POST['wt_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wt_nonce'])),'wt_edit_'.$id)
            || !current_user_can('edit_post',$id) || wp_is_post_revision($id) || wp_is_post_autosave($id)) return;
        if (get_post_type($id)==='ota_destination') {
            update_post_meta($id,'_wt_stops',sanitize_textarea_field(wp_unslash($_POST['wt_stops'] ?? '')));
        } elseif (in_array(get_post_type($id),self::TYPES,true)) {
            update_post_meta($id,'_wt_price',max(0,(int) ($_POST['wt_price'] ?? 0)));
            foreach (['from','to','interest'] as $key) {
                $value = sanitize_text_field(wp_unslash($_POST['wt_'.$key] ?? ''));
                $allowed = $key==='interest' ? ['Sightseeing','Food','Outdoors'] : self::cities();
                update_post_meta($id,'_wt_'.$key,in_array($value,$allowed,true)?$value:'');
            }
        }
    }

    public static function published(string $type): array
    {
        return get_posts(['post_type'=>$type,'post_status'=>'publish','has_password'=>false,
            'numberposts'=>-1, 'orderby'=>'ID', 'order'=>'ASC']);
    }

    public static function listings(string $service): array
    {
        $list = [];
        foreach (self::published(self::TYPES[$service]) as $post) {
            $price = (int) get_post_meta($post->ID,'_wt_price',true);
            if ($price<1) continue;
            $item = ['name'=>$post->post_title,'price'=>$price,'link'=>get_permalink($post)];
            foreach (['from','to','interest'] as $key) $item[$key]=get_post_meta($post->ID,'_wt_'.$key,true);
            $list[]=$item;
        }
        return $list;
    }
}
