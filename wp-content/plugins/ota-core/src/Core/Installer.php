<?php

declare(strict_types=1);

namespace OtaCore\Core;

use OtaCore\Database\Schema;
use OtaCore\PostTypes\Registrar as PostTypeRegistrar;
use OtaCore\Taxonomies\Registrar as TaxonomyRegistrar;

defined('ABSPATH') || exit;

final class Installer
{
    public static function activate(): void
    {
        Schema::createTables();
        Roles::register();
        TaxonomyRegistrar::register();
        PostTypeRegistrar::register();
        RewriteRules::register();
        update_option('ota_db_version', OTA_CORE_VERSION);
        flush_rewrite_rules();
    }

    public static function deactivate(): void
    {
        flush_rewrite_rules();
    }
}
