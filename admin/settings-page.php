<?php
/**
 * Σελίδα ρυθμίσεων του plugin και η θέση της στο admin μενού.
 */

if (!defined('ABSPATH')) { exit; }


////////////////  Προσθήκη σελίδας ρυθμίσεων στο μενού Χρήστες (Users)  ////////////////
function dlas_add_admin_menu() {
    add_users_page(
        __('Ρυθμίσεις εισόδου και λογαριασμών', 'dim-login-accounts'), // Τίτλος Σελίδας
        __('Ρυθμίσεις εισόδου και λογαριασμών', 'dim-login-accounts'), // Όνομα στο Μενού
        'manage_options', // Δικαιώματα
        'dim-login-accounts', // Slug Σελίδας
        'dlas_settings_page' // Callback function για την εμφάνιση της σελίδας
    );
}
add_action('admin_menu', 'dlas_add_admin_menu');


//////////////// Προσθήκη του κουμπιού "Ρυθμίσεις" στη λίστα των plugins  ////////////////
function dlas_settings_link($links) {
    $settings_link = '<a href="' . admin_url('users.php?page=dim-login-accounts') . '">' . __('Ρυθμίσεις', 'dim-login-accounts') . '</a>';
    array_unshift($links, $settings_link);
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(DLAS_PLUGIN_FILE), 'dlas_settings_link');


////////////////  Συνάρτηση ελέγχου δικαιωμάτων  ////////////////
function dlas_validate_number($input) {
    if (!current_user_can('manage_options')) {
        wp_die(__('Δεν έχετε δικαίωμα να αλλάξετε αυτές τις ρυθμίσεις.', 'dim-login-accounts'));
    }
    return absint($input);
}

function dlas_validate_checkbox($input) {
    if (!current_user_can('manage_options')) {
        wp_die(__('Δεν έχετε δικαίωμα να αλλάξετε αυτές τις ρυθμίσεις.', 'dim-login-accounts'));
    }
    return $input ? 1 : 0;
}


////////////////  Εγγραφή των ρυθμίσεων  ////////////////
function dlas_register_settings() {
    // Ρυθμίσεις διάρκειας εισόδου
    register_setting('dlas_settings_group', 'dlas_remember_duration', array(
        'type' => 'integer',
        'sanitize_callback' => 'dlas_validate_number',
        'default' => 30
    ));
    register_setting('dlas_settings_group', 'dlas_default_duration', array(
        'type' => 'integer',
        'sanitize_callback' => 'dlas_validate_number',
        'default' => 12
    ));

    // Ρύθμιση χρώματος
    register_setting('dlas_settings_group', 'dlas_login_color', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_hex_color',
        'default' => '#007cba'
    ));

    // Ρύθμιση στήλης "Ημερομηνία δημιουργίας"
    register_setting('dlas_settings_group', 'dlas_registered_column', array(
        'type' => 'boolean',
        'sanitize_callback' => 'dlas_validate_checkbox',
        'default' => 0
    ));

    // Ρύθμιση απενεργοποίησης του endpoint χρηστών του REST API
    register_setting('dlas_settings_group', 'dlas_disable_api_users', array(
        'type' => 'boolean',
        'sanitize_callback' => 'dlas_validate_checkbox',
        'default' => 0
    ));
}
add_action('admin_init', 'dlas_register_settings');


////////////////  Δημιουργία της σελίδας ρυθμίσεων στο Admin Panel  ////////////////
function dlas_settings_page() {
    // Ελέγχουμε αν ο χρήστης έχει δικαίωμα διαχείρισης
    if (!current_user_can('manage_options')) {
        wp_die(__('Δεν έχετε δικαίωμα πρόσβασης σε αυτήν τη σελίδα.', 'dim-login-accounts'));
    }

    // Ανάκτηση τιμών
    $remember_duration = get_option('dlas_remember_duration', 30);
    $default_duration = get_option('dlas_default_duration', 12);
    $login_color = get_option('dlas_login_color', '#007cba');
    $registered_column = get_option('dlas_registered_column', 0);
    $disable_api_users = get_option('dlas_disable_api_users', 0);
    ?>

    <div class="wrap">
        <h1><?php _e('Ρυθμίσεις εισόδου και λογαριασμών', 'dim-login-accounts'); ?></h1>

        <form method="post" action="options.php">
            <?php
            settings_fields('dlas_settings_group');
            do_settings_sections('dlas_settings_group');
            ?>

            <h2><?php _e('Διάρκεια εισόδου χρηστών', 'dim-login-accounts'); ?></h2>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row"><?php _e('Διάρκεια με την επιλογή "Να με θυμάσαι" (σε ημέρες)', 'dim-login-accounts'); ?></th>
                    <td><input type="number" name="dlas_remember_duration" value="<?php echo esc_attr($remember_duration); ?>" /></td>
                </tr>

                <tr valign="top">
                    <th scope="row"><?php _e('Διάρκεια χωρίς την επιλογή "Να με θυμάσαι" (σε ώρες)', 'dim-login-accounts'); ?></th>
                    <td><input type="number" name="dlas_default_duration" value="<?php echo esc_attr($default_duration); ?>" /></td>
                </tr>
            </table>

            <h2><?php _e('Εμφάνιση οθόνης εισόδου', 'dim-login-accounts'); ?></h2>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row"><?php _e('Χρώμα κουμπιού εισόδου', 'dim-login-accounts'); ?></th>
                    <td>
                        <input type="color" name="dlas_login_color" value="<?php echo esc_attr($login_color); ?>" />
                    </td>
                </tr>
            </table>

            <h2><?php _e('Λογαριασμοί χρηστών', 'dim-login-accounts'); ?></h2>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row"><?php _e('Στήλη "Ημερομηνία δημιουργίας"', 'dim-login-accounts'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="dlas_registered_column" value="1" <?php checked($registered_column, 1); ?> />
                            <?php _e('Προσθήκη στήλης "Ημερομηνία δημιουργίας" στη σελίδα των χρηστών', 'dim-login-accounts'); ?>
                        </label>
                        <p class="description"><?php _e('Θα προστεθεί μια νέα στήλη με δυνατότητα ταξινόμησης στη λίστα χρηστών, καθώς και μια επιπλέον σελίδα "Πρόσφατοι χρήστες" στο μενού Χρήστες.', 'dim-login-accounts'); ?></p>
                    </td>
                </tr>

                <tr valign="top">
                    <th scope="row"><?php _e('Endpoint χρηστών (REST API)', 'dim-login-accounts'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="dlas_disable_api_users" value="1" <?php checked($disable_api_users, 1); ?> />
                            <?php _e('Απενεργοποίηση του endpoint χρηστών του REST API - Προτείνεται για λόγους ασφάλειας', 'dim-login-accounts'); ?>
                        </label>
                        <p class="description"><?php _e('Για μη συνδεδεμένους χρήστες απενεργοποιούνται τα GET και POST (το endpoint εμφανίζεται ως ανύπαρκτο). Για συνδεδεμένους χρήστες απενεργοποιείται μόνο το POST (δημιουργία χρήστη), ώστε να συνεχίσουν να λειτουργούν οι λειτουργίες του admin που διαβάζουν χρήστες.', 'dim-login-accounts'); ?></p>
                    </td>
                </tr>
            </table>

            <?php submit_button(__('Αποθήκευση ρυθμίσεων', 'dim-login-accounts')); ?>
        </form>

        <div>
            <p><?php _e('Δημιουργία πρόσθετου: Δημήτρης Βαινανίδης', 'dim-login-accounts'); ?></p>
        </div>

    </div>

    <?php
}
