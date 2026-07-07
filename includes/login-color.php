<?php
/**
 * Λειτουργικότητα: Χρώμα (CSS) της οθόνης εισόδου.
 */

if (!defined('ABSPATH')) { exit; }


////////////////  Προσθήκη CSS στη σελίδα login με το επιλεγμένο χρώμα  ////////////////
function dlas_login_css() {
    $login_color = get_option('dlas_login_color', '#007cba');

    echo '<style>
        :root { --login-color: ' . esc_attr($login_color) . '; }
        .wp-core-ui .button-primary {
            background-color: var(--login-color);
            border-color: var(--login-color);
            color: #fff;
        }
        .wp-core-ui .button-primary:hover {
            background-color: hsl( from var(--login-color) h s calc(l - 10) );
            border-color: hsl( from var(--login-color) h s calc(l - 10) );
        }
        .dashicons { color: var(--login-color); }
        .language-switcher input[type="submit"], .wp-core-ui a {
            color: var(--login-color);
            border-color: var(--login-color);
        }
        .language-switcher input[type="submit"]:hover, .wp-core-ui a:hover {
            color: hsl( from var(--login-color) h s calc(l - 10) );
            border-color: hsl( from var(--login-color) h s calc(l - 10) );
        }
        form input[type=checkbox]:focus,
        form input[type=text]:focus,
        input[type=password]:focus,
        .login .button.wp-hide-pw:focus {
            border-color: var(--login-color);
            box-shadow: 0 0 0 1px var(--login-color);
            accent-color: var(--login-color);
        }
    </style>';
}
add_action('login_head', 'dlas_login_css');
