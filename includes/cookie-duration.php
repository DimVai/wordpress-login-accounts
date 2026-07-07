<?php
/**
 * Λειτουργικότητα: Διάρκεια των cookies εισόδου (authentication cookies).
 */

if (!defined('ABSPATH')) { exit; }


////////////////  Εφαρμογή των τιμών στο authentication cookie  ////////////////
function dlas_remember_me_duration($expiration, $user_id, $remember) {
    $remember_duration = get_option('dlas_remember_duration', 30) * DAY_IN_SECONDS;
    $default_duration = get_option('dlas_default_duration', 12) * HOUR_IN_SECONDS;

    return $remember ? $remember_duration : $default_duration;
}
add_filter('auth_cookie_expiration', 'dlas_remember_me_duration', 20, 3);
