<?php
/**
 * Λειτουργικότητα: Απενεργοποίηση του endpoint χρηστών (/wp/v2/users) του REST API.
 */

if (!defined('ABSPATH')) { exit; }

// Αν η ρύθμιση είναι απενεργοποιημένη, δεν ενεργοποιούμε τίποτα από τα παρακάτω
if (!get_option('dlas_disable_api_users', 0)) { return; }


////////////////  Φιλτράρισμα των REST endpoints χρηστών  ////////////////
/**
 * - Μη συνδεδεμένοι: αφαιρούνται ΟΛΕΣ οι διαδρομές /wp/v2/users* (GET και
 *   POST). Το endpoint φαίνεται εντελώς ανύπαρκτο (αυθεντικό rest_no_route
 *   404, ούτε στο discovery) και κλείνει και το user enumeration μέσω του
 *   ανώνυμου GET (λίστα συντακτών δημοσιευμένων άρθρων).
 * - Συνδεδεμένοι: αφαιρείται μόνο το POST (δημιουργία), ώστε να συνεχίσουν
 *   να δουλεύουν όσα admin features διαβάζουν χρήστες μέσω REST
 *   (π.χ. το dropdown συντάκτη του Gutenberg).
 */
function dlas_filter_rest_user_endpoints($endpoints) {
    if (!is_user_logged_in()) {
        foreach (array_keys($endpoints) as $route) {
            if ('/wp/v2/users' === $route || 0 === strpos($route, '/wp/v2/users/')) {
                unset($endpoints[$route]);
            }
        }
        return $endpoints;
    }

    // Αν το endpoint δεν υπάρχει (π.χ. το έχει ήδη αφαιρέσει άλλο πρόσθετο), δεν κάνουμε τίποτα
    if (empty($endpoints['/wp/v2/users']) || !is_array($endpoints['/wp/v2/users'])) {
        return $endpoints;
    }

    foreach ($endpoints['/wp/v2/users'] as $index => $handler) {
        if (!is_int($index) || !isset($handler['methods'])) {
            continue;
        }

        // Το 'methods' μπορεί να είναι string ('POST' ή 'GET, POST') ή array.
        $methods = $handler['methods'];
        if (is_string($methods)) {
            $methods = array_map('trim', explode(',', $methods));
        }

        if (in_array('POST', (array) $methods, true)) {
            unset($endpoints['/wp/v2/users'][$index]);
        }
    }

    return $endpoints;
}
add_filter('rest_endpoints', 'dlas_filter_rest_user_endpoints');
