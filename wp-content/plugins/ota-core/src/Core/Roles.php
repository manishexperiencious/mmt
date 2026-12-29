<?php

declare(strict_types=1);

namespace OtaCore\Core;

defined('ABSPATH') || exit;

final class Roles
{
    public static function register(): void
    {
        $editorCaps = [
            'read'             => true,
            'upload_files'     => true,
            'edit_posts'       => true,
            'publish_posts'    => true,
            'delete_posts'     => true,
            'edit_pages'       => true,
            'ota_edit_content' => true,
        ];

        $opsCaps = [
            'read'                 => true,
            'upload_files'         => true,
            'ota_view_dashboard'   => true,
            'ota_edit_content'     => true,
            'ota_view_bookings'    => true,
            'ota_manage_bookings'  => true,
            'ota_manage_enquiries' => true,
        ];

        $supportCaps = [
            'read'                 => true,
            'ota_view_dashboard'   => true,
            'ota_view_bookings'    => true,
            'ota_manage_enquiries' => true,
            'ota_resend_voucher'   => true,
        ];

        $financeCaps = [
            'read'               => true,
            'ota_view_dashboard' => true,
            'ota_view_bookings'  => true,
            'ota_manage_refunds' => true,
            'ota_export_finance' => true,
        ];

        add_role('ota_content_editor', 'OTA Content Editor', $editorCaps);
        add_role('ota_travel_ops', 'OTA Travel Ops', $opsCaps);
        add_role('ota_support_agent', 'OTA Support Agent', $supportCaps);
        add_role('ota_finance', 'OTA Finance', $financeCaps);

        $admin = get_role('administrator');
        if ($admin !== null) {
            foreach ([
                'ota_view_dashboard',
                'ota_edit_content',
                'ota_view_bookings',
                'ota_manage_bookings',
                'ota_manage_enquiries',
                'ota_resend_voucher',
                'ota_manage_refunds',
                'ota_export_finance',
            ] as $cap) {
                $admin->add_cap($cap);
            }
        }
    }
}
