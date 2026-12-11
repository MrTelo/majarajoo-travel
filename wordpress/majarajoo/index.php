<?php
/**
 * Fallback template, required by WordPress. The home page is in front-page.php.
 */
if (!defined('ABSPATH')) {
    exit;
}

require get_template_directory() . '/front-page.php';
