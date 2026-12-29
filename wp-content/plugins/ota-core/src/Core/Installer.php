<?php

declare(strict_types=1);

namespace OtaCore\Core;

use OtaCore\PostTypes\Registrar as PostTypeRegistrar;
use OtaCore\Taxonomies\Registrar as TaxonomyRegistrar;

defined('ABSPATH') || exit;

final class Installer
{
    public static function activate(): void
    {
        TaxonomyRegistrar::register();
        PostTypeRegistrar::register();
        flush_rewrite_rules();
    }

    public static function deactivate(): void
    {
        flush_rewrite_rules();
    }
}
