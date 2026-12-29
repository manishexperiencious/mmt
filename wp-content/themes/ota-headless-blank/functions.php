<?php
/**
 * Minimal theme supports for Pure Headless Mode C.
 */

defined('ABSPATH') || exit;

add_action('after_setup_theme', static function (): void {
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
});
