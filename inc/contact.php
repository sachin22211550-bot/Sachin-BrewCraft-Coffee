<?php
if (!defined('ABSPATH')) { exit; }

/*
 * Contact form submission is intentionally delegated to Contact Form 7.
 * CF7 handles nonce/security, validation, sanitization, mail configuration,
 * and spam-protection integrations. No SMTP credentials are stored in this theme.
 */
function brewcraft_cf7_notice() {
    if (class_exists('WPCF7')) {
        return;
    }
}
add_action('init','brewcraft_cf7_notice');
