<?php

declare(strict_types=1);

namespace OtaCore\PostTypes;

defined('ABSPATH') || exit;

final class Registrar
{
    public static function register(): void
    {
        $public_cpts = [
            'ota_destination' => ['Destinations', 'Destination', 'destinations'],
            'ota_package'     => ['Holiday Packages', 'Holiday Package', 'holidays'],
            'ota_hotel'       => ['Hotels', 'Hotel', 'hotel'],
            'ota_homestay' => ['Homestays', 'Homestay', 'homestay'],
            'ota_train_route' => ['Trains', 'Train', 'train-route'],
            'ota_flight_route' => ['Flight Routes', 'Flight Route', 'flights'],
            'ota_bus_route'   => ['Bus Routes', 'Bus Route', 'buses'],
            'ota_cab_route'   => ['Cab Routes', 'Cab Route', 'cabs'],
            'ota_activity'    => ['Activities', 'Activity', 'activities'],
            'ota_offer'       => ['Offers', 'Offer', 'offers'],
        ];

        foreach ($public_cpts as $slug => [$plural, $singular, $rewrite_slug]) {
            register_post_type($slug, [
                'labels'       => [
                    'name'          => $plural,
                    'singular_name' => $singular,
                ],
                'public'       => true,
                'has_archive'  => in_array($slug, ['ota_destination', 'ota_offer'], true),
                'show_in_rest' => true,
                'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
                'rewrite'      => ['slug' => $rewrite_slug, 'with_front' => false],
                'menu_icon'    => 'dashicons-palmtree',
            ]);
        }

        // Non-public CPTs: show_in_rest=false prevents leaking pending reviews / verified_booking_ref via /wp/v2/.
        $private_cpts = [
            'ota_review' => ['Reviews', 'Review'],
            'ota_faq'    => ['FAQs', 'FAQ'],
        ];

        foreach ($private_cpts as $slug => [$plural, $singular]) {
            register_post_type($slug, [
                'labels'              => [
                    'name'          => $plural,
                    'singular_name' => $singular,
                ],
                'public'              => false,
                'publicly_queryable'  => false,
                'show_ui'             => true,
                'show_in_rest'        => false,
                'exclude_from_search' => true,
                'supports'            => ['title', 'editor'],
                'menu_icon'           => 'dashicons-format-chat',
            ]);
        }

        self::registerOfferPrivateMeta();
    }

    /**
     * Keep sensitive coupon/offer limits out of public WP REST API responses.
     * WordPress core enforces auth_callback on writes, not GET reads, so show_in_rest MUST be false.
     */
    private static function registerOfferPrivateMeta(): void
    {
        $auth_cb = static function (): bool {
            return current_user_can('ota_edit_content') || current_user_can('manage_options');
        };

        foreach (['_ota_total_limit', '_ota_per_user_limit', '_ota_active'] as $key) {
            register_post_meta('ota_offer', $key, [
                'type'              => 'integer',
                'single'            => true,
                'show_in_rest'      => false,
                'sanitize_callback' => 'absint',
                'auth_callback'     => $auth_cb,
            ]);
        }
    }
}
