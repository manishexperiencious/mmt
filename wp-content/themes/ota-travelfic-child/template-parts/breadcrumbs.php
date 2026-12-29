<?php
/**
 * Simple semantic breadcrumbs for inner pages & single CPT views.
 */

defined('ABSPATH') || exit;

if (is_front_page()) {
    return;
}
?>
<nav class="ota-breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'ota-travelfic-child'); ?>">
    <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'ota-travelfic-child'); ?></a>
    <span aria-hidden="true"> &rsaquo; </span>
    <span aria-current="page"><?php echo esc_html(wp_get_document_title()); ?></span>
</nav>
