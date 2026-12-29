<?php

declare(strict_types=1);

namespace OtaCore\Taxonomies;

defined('ABSPATH') || exit;

final class Registrar
{
    public static function register(): void
    {
        $taxonomies = [
            'ota_region' => [
                'label'        => 'Regions',
                'hierarchical' => true,
                'objects'      => ['ota_destination', 'ota_package', 'ota_hotel'],
            ],
            'ota_trip_theme' => [
                'label'        => 'Trip Themes',
                'hierarchical' => false,
                'objects'      => ['ota_destination', 'ota_package', 'ota_activity'],
            ],
            'ota_vertical' => [
                'label'        => 'Verticals',
                'hierarchical' => false,
                'objects'      => ['ota_offer', 'ota_faq', 'ota_review'],
            ],
            'ota_amenity' => [
                'label'        => 'Amenities',
                'hierarchical' => false,
                'objects'      => ['ota_hotel'],
            ],
            'ota_airline' => [
                'label'        => 'Airlines',
                'hierarchical' => false,
                'objects'      => ['ota_flight_route'],
            ],
            'ota_offer_category' => [
                'label'        => 'Offer Categories',
                'hierarchical' => true,
                'objects'      => ['ota_offer'],
            ],
        ];

        foreach ($taxonomies as $slug => $cfg) {
            $is_private = $slug === 'ota_vertical';
            register_taxonomy($slug, $cfg['objects'], [
                'label'        => $cfg['label'],
                'hierarchical' => $cfg['hierarchical'],
                'public'       => !$is_private,
                'show_ui'      => true,
                'show_in_rest' => !$is_private,
            ]);
        }
    }
}
