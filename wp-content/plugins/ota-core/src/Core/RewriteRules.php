<?php

declare(strict_types=1);

namespace OtaCore\Core;

defined('ABSPATH') || exit;

final class RewriteRules
{
    public static function register(): void
    {
        add_rewrite_rule(
            '^flights/([a-z0-9-]+)-to-([a-z0-9-]+)/?$',
            'index.php?post_type=ota_flight_route&name=$matches[1]-to-$matches[2]',
            'top'
        );

        add_rewrite_rule(
            '^hotels/([a-z0-9-]+)/?$',
            'index.php?pagename=hotels&ota_city=$matches[1]',
            'top'
        );

        add_rewrite_rule(
            '^sitemap_index\.xml$',
            'index.php?ota_sitemap_index=1',
            'top'
        );
    }

    /**
     * @param array<int, string> $vars
     * @return array<int, string>
     */
    public static function registerQueryVars(array $vars): array
    {
        $vars[] = 'ota_city';
        $vars[] = 'ota_sitemap_index';
        return $vars;
    }
}
