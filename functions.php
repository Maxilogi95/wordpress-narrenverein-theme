<?php
declare(strict_types=1);

/**
 * Narrenverein — functions.php
 * Autoloader only. All logic lives in /inc/*.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ── Autoload all /inc files ────────────────────────────────────────────────
$narrenverein_inc_files = [
    'helpers',
    'theme-setup',
    'enqueue',
    'customizer',
    'security',
    'post-types',
    'options',
    'contact-form',
];

foreach ( $narrenverein_inc_files as $file ) {
    $path = get_template_directory() . '/inc/' . $file . '.php';
    if ( file_exists( $path ) ) {
        require_once $path;
    }
}
