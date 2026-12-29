<?php
defined('ABSPATH') || exit;
// Unmanaged homepages keep the parent theme's normal rendering.
require get_template_directory() . (is_home() ? '/index.php' : '/page.php');
