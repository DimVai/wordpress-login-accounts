<?php
/**
 * Plugin Name: Dim Login and Accounts Settings
 * Description: Προσθέτει στο WordPress ρυθμίσεις σχετικά με τη διαχείριση λογαριασμών χρηστών και την είσοδο στο σύστημα.
 * Version:     1.1
 * Author:      Dimitris Vainanidis
 * License:     GPL-2.0+
 * Text Domain: dim-login-accounts
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) { exit; }

define('DLAS_PLUGIN_FILE', __FILE__);
define('DLAS_PLUGIN_DIR', plugin_dir_path(__FILE__));

// Load plugin textdomain
function dlas_load_textdomain() {
    load_plugin_textdomain('dim-login-accounts', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('plugins_loaded', 'dlas_load_textdomain');


////////////////  Σελίδα ρυθμίσεων και μενού  ////////////////
require_once DLAS_PLUGIN_DIR . 'admin/settings-page.php';

////////////////  Λειτουργικότητες (ένα αρχείο ανά λειτουργικότητα)  ////////////////
require_once DLAS_PLUGIN_DIR . 'includes/cookie-duration.php';
require_once DLAS_PLUGIN_DIR . 'includes/login-color.php';
require_once DLAS_PLUGIN_DIR . 'includes/registered-column.php';
require_once DLAS_PLUGIN_DIR . 'includes/disable-api-users.php';
require_once DLAS_PLUGIN_DIR . 'includes/site-manager-role.php';
