<?php
/**
 * Λειτουργικότητα: Στήλη "Ημερομηνία δημιουργίας" στη σελίδα των χρηστών
 * και επιπλέον σελίδα "Πρόσφατοι χρήστες" στο μενού Χρήστες.
 */

if (!defined('ABSPATH')) { exit; }

// Αν η ρύθμιση είναι απενεργοποιημένη, δεν ενεργοποιούμε τίποτα από τα παρακάτω
if (!get_option('dlas_registered_column', 0)) { return; }


////////////////  Προσθήκη νέας στήλης στη λίστα χρηστών  ////////////////
function dlas_registered_column($columns) {
    $columns['registered_date'] = __('Ημερομηνία δημιουργίας', 'dim-login-accounts');
    return $columns;
}
add_filter('manage_users_columns', 'dlas_registered_column');


////////////////  Συμπλήρωση της νέας στήλης με δεδομένα  ////////////////
function dlas_registered_column_value($value, $column_name, $user_id) {
    if ($column_name == 'registered_date') {
        $user = get_userdata($user_id);
        return date('Y-m-d H:i', strtotime($user->user_registered));
    }
    return $value;
}
add_filter('manage_users_custom_column', 'dlas_registered_column_value', 10, 3);


////////////////  Η στήλη γίνεται sortable  ////////////////
function dlas_registered_column_sortable($columns) {
    $columns['registered_date'] = 'registered';
    return $columns;
}
add_filter('manage_users_sortable_columns', 'dlas_registered_column_sortable');


////////////////  Λογική ταξινόμησης (όταν ο χρήστης αλλάζει ταξινόμηση, ανακατευθύνεται σε νέα σελίδα με κατάλληλες GET παραμέτρους)  ////////////////
function dlas_registered_column_orderby($query) {
    if (!is_admin() || $query->get('orderby') !== 'registered') {
        return;
    }
    $query->set('orderby', 'user_registered');
}
add_action('pre_get_users', 'dlas_registered_column_orderby');


////////////////  Προσθήκη νέας σελίδας users.php στο μενού Χρήστες με συγκεκριμένες GET παραμέτρους  ////////////////
function dlas_recent_users_page() {
    add_users_page(
        __('Πρόσφατοι χρήστες', 'dim-login-accounts'), // Τίτλος Σελίδας
        __('Πρόσφατοι χρήστες', 'dim-login-accounts'), // Όνομα στο Μενού
        'list_users', // Δικαιώματα (ίδια με το μενού "Χρήστες")
        'users.php?orderby=registered&order=desc' // URL με ταξινόμηση
    );
}
add_action('admin_menu', 'dlas_recent_users_page');
