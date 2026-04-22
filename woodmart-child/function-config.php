<?php

if (!defined('GENERATE_VERSION')) {

    define('GENERATE_VERSION', '1.1.5');

}

require_once get_theme_file_path('/inc-custom/function-custom.php');

require_once get_theme_file_path('/inc-custom/function-root.php');

require_once get_theme_file_path('/inc-custom/function-woo.php');

require_once get_theme_file_path('/inc-custom/function-field.php');

// Override checkout steps position - move from page title banner to main content
require_once get_theme_file_path('/inc-custom/checkout-steps-override.php');

// Custom checkout modifications (shipping, discount, button text)
require_once get_theme_file_path('/inc-custom/checkout-custom.php');

// Custom checkout fields (merge name, reorder, shipping zones)
require_once get_theme_file_path('/inc-custom/checkout-fields-custom.php');