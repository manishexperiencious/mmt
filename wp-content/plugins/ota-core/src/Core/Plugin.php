<?php

declare(strict_types=1);

namespace OtaCore\Core;

use OtaCore\PostTypes\Registrar as PostTypeRegistrar;
use OtaCore\Taxonomies\Registrar as TaxonomyRegistrar;

defined('ABSPATH') || exit;

final class Plugin
{
    private static bool $booted = false;

    public static function boot(): void
    {
        if (self::$booted) {
            return;
        }
        self::$booted = true;

        add_action('init', [TaxonomyRegistrar::class, 'register'], 5);
        add_action('init', [PostTypeRegistrar::class, 'register'], 6);
        add_action('init', [RewriteRules::class, 'register'], 10);
        add_filter('query_vars', [RewriteRules::class, 'registerQueryVars']);
    }
}
