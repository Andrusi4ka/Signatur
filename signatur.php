<?php

/**
 * Plugin Name: Signatures
 * Description: Creates and manages email signature templates.
 * Version: 1.12.0
 * Author: Relevant AS
 * Plugin URI: https://relevant.no/
 * Author URI: https://relevant.no/
 * Text Domain: signatur
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Update URI: https://github.com/Andrusi4ka/Signatur
 */

if (! defined('ABSPATH')) {
    exit;
}

define('SIGNATUR_VERSION', '1.12.0');
define('SIGNATUR_DB_VERSION', '1.5.1');
define('SIGNATUR_PLUGIN_FILE', __FILE__);
define('SIGNATUR_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SIGNATUR_REPOSITORY', 'https://github.com/Andrusi4ka/Signatur/');

require_once SIGNATUR_PLUGIN_DIR . 'beacon/load.php';
require_once SIGNATUR_PLUGIN_DIR . 'includes/i18n.php';
require_once SIGNATUR_PLUGIN_DIR . 'includes/roles.php';
require_once SIGNATUR_PLUGIN_DIR . 'includes/palette.php';
require_once SIGNATUR_PLUGIN_DIR . 'includes/help.php';
require_once SIGNATUR_PLUGIN_DIR . 'includes/preview.php';
require_once SIGNATUR_PLUGIN_DIR . 'includes/wpbakery.php';
require_once SIGNATUR_PLUGIN_DIR . 'includes/database.php';
require_once SIGNATUR_PLUGIN_DIR . 'includes/admin-pages.php';
require_once SIGNATUR_PLUGIN_DIR . 'includes/actions.php';
require_once SIGNATUR_PLUGIN_DIR . 'includes/shortcode.php';

// Reports to Relevant (beacon/README.md): never on the site's own pages.
Relevant_Beacon_Loader::plugin('signatur', __FILE__, 'Signatures', SIGNATUR_CAP_EDIT, 'Andrusi4ka/Signatur');

register_activation_hook(__FILE__, 'signatur_activate');
add_action('plugins_loaded', 'signatur_load_textdomain');
add_action('plugins_loaded', 'signatur_maybe_upgrade_database');
add_action('admin_menu', 'signatur_register_admin_pages');
add_action('admin_menu', 'signatur_register_settings_page', 20);
add_action('admin_head', 'signatur_menu_icon_style');
add_action('admin_head', 'signatur_admin_colors');
add_action('admin_init', 'signatur_register_roles_setting');
add_action('admin_enqueue_scripts', 'signatur_enqueue_settings_assets');
add_filter('user_has_cap', 'signatur_grant_caps', 10, 4);
foreach (array('add_option_', 'update_option_', 'delete_option_') as $signatur_hook) {
    add_action($signatur_hook . SIGNATUR_ROLES_OPTION, 'signatur_forget_roles');
}
unset($signatur_hook);
signatur_wpbakery_init();
add_action('admin_enqueue_scripts', 'signatur_enqueue_builder_assets');
add_action('wp_enqueue_scripts', 'signatur_register_frontend_assets');
add_action('admin_post_signatur_save_signature', 'signatur_handle_save_signature');
add_action('admin_post_signatur_delete_signature', 'signatur_handle_delete_signature');
add_action('wp_ajax_signatur_upload_image', 'signatur_handle_upload_image');
add_action('wp_ajax_signatur_preview', 'signatur_handle_preview');
add_action('init', 'signatur_register_shortcode');
add_action('plugins_loaded', 'signatur_updates');

/**
 * Whether this copy is a git working copy (a ".git" folder in it): an update
 * replaces the whole folder and would wipe the work in progress, so such a
 * copy is never offered updates.
 */
function signatur_is_working_copy()
{
    return (bool) apply_filters('signatur_is_working_copy', file_exists(SIGNATUR_PLUGIN_DIR . '.git'));
}

/**
 * Updates from GitHub: a release (tag "vX.Y.Z" with the signatur.zip and
 * update.json made by .github/workflows/release.yml) shows up under Plugins
 * like any other update. The same library adds "View details" (from
 * readme.txt) and "Check for updates" under the plugin there. Not for a git
 * working copy.
 * The site reads the release's update.json (.github/update-json.php), a
 * plain file: GitHub's API allows 60 requests an hour from one server, too
 * few for many sites with many plugins on it ("HTTP status code: 403").
 */
function signatur_updates()
{
    $library = SIGNATUR_PLUGIN_DIR . 'vendor/plugin-update-checker/plugin-update-checker.php';

    if ((! is_admin() && ! wp_doing_cron()) || ! file_exists($library) || signatur_is_working_copy()) {
        return;
    }

    require_once $library;

    $checker = YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
        SIGNATUR_REPOSITORY . 'releases/latest/download/update.json',
        SIGNATUR_PLUGIN_FILE,
        'signatur'
    );

    // A file takes no questions: nothing about the site (its versions, its language) goes with the request.
    $checker->addQueryArgFilter('__return_empty_array');
}
