<?php
/**
 * Λειτουργικότητα: Ρόλος χρήστη "Site Manager" (site_manager).
 *
 * Επειδή ο ρόλος αποθηκεύεται μόνιμα στη βάση δεδομένων (option
 * wp_user_roles), δεν χρησιμοποιούμε το πρότυπο early-return των άλλων
 * αρχείων: εδώ ελέγχουμε τη ρύθμιση σε κάθε φόρτωση ώστε να προσθέτουμε ή
 * να αφαιρούμε τον ρόλο ανάλογα με το αν είναι ενεργοποιημένη.
 */

if (!defined('ABSPATH')) { exit; }


////////////////  Προσθήκη ή αφαίρεση του ρόλου site_manager ανάλογα με τη ρύθμιση  ////////////////
function dlas_site_manager_role() {
    $enabled = get_option('dlas_site_manager_role', 0);

    if (!$enabled) {
        if (get_role('site_manager')) {
            remove_role('site_manager');
        }
        return;
    }

    // Αν ο ρόλος υπάρχει ήδη, δεν κάνουμε τίποτα (το add_role/remove_role δεν γράφει στη βάση χωρίς λόγο)
    if (get_role('site_manager')) {
        return;
    }

    // Ξεκινάμε από τα δικαιώματα του Editor
    $editor = get_role('editor');
    $capabilities = $editor ? $editor->capabilities : array();

    // Δικαιώματα διαχείρισης εμφάνισης
    $capabilities['edit_theme_options'] = true;

    // Βασικά δικαιώματα διαχείρισης χρηστών
    $capabilities['list_users']   = true;
    $capabilities['edit_users']   = true;
    $capabilities['delete_users'] = true;

    // Δικαιώματα import export περιεχομένου
    $capabilities['import'] = true;
    $capabilities['export'] = true;

    add_role('site_manager', __('Site Manager', 'dim-login-accounts'), $capabilities);
}
add_action('init', 'dlas_site_manager_role');
