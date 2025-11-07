<?php
/**
 * Plugin Name: Bissi ACF Validator
 * Description: Checks all Bissi custom post types to show posts that don't have all ACF fields filled in.
 * Version: 1.0.0
 * Author: Bissi
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Text Domain: bissi-acf-validator
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

// Check if ACF is active
if (!function_exists('acf_get_field_groups')) {
    add_action('admin_notices', function () {
        echo '<div class="notice notice-error"><p>';
        echo esc_html__('Bissi ACF Validator requires Advanced Custom Fields plugin to be installed and active.', 'bissi-acf-validator');
        echo '</p></div>';
    });
    return;
}

// Define plugin constants
define('BISSI_ACF_VALIDATOR_VERSION', '1.0.0');
define('BISSI_ACF_VALIDATOR_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('BISSI_ACF_VALIDATOR_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include required files
require_once BISSI_ACF_VALIDATOR_PLUGIN_DIR . 'includes/class-bissi-acf-validator-admin.php';
require_once BISSI_ACF_VALIDATOR_PLUGIN_DIR . 'includes/class-bissi-acf-validator-list-table.php';

// Initialize the plugin
add_action('plugins_loaded', 'bissi_acf_validator_init');

function bissi_acf_validator_init(): void
{
    if (is_admin()) {
        $admin = new Bissi_ACF_Validator_Admin();
        $admin->init();
    }
}

