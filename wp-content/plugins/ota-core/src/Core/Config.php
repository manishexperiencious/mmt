<?php

declare(strict_types=1);

namespace OtaCore\Core;

defined('ABSPATH') || exit;

final class Config
{
    public static function env(string $key, string $default = ''): string
    {
        if (defined($key)) {
            return (string) constant($key);
        }
        $val = getenv($key);
        return $val === false ? $default : (string) $val;
    }

    public static function isProduction(): bool
    {
        return strtolower(self::env('WP_ENVIRONMENT_TYPE', 'production')) === 'production';
    }

    public static function defaultCurrency(): string
    {
        $brand = get_option('ota_brand_settings', []);
        $currency = is_array($brand) && !empty($brand['default_currency']) ? strtoupper((string) $brand['default_currency']) : 'INR';
        return in_array($currency, ['INR', 'USD', 'EUR', 'GBP', 'AED'], true) ? $currency : 'INR';
    }
}
