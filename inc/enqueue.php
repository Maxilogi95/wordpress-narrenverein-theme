<?php
declare(strict_types=1);
/**
 * Narrenverein — inc/enqueue.php
 * CSS + JS, conditional per template.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_enqueue_scripts', 'narrenverein_enqueue_assets' );

function narrenverein_enqueue_assets(): void {

    $ver = wp_get_theme()->get( 'Version' );
    $dir = get_template_directory_uri();

    // ── Fonts (self-hosted, no CDN) ─────────────────────────────────────
    wp_enqueue_style(
        'nv-fonts',
        $dir . '/assets/fonts/fonts.css',
        [],
        $ver
    );

    // ── Main stylesheet ──────────────────────────────────────────────────
    wp_enqueue_style(
        'nv-main',
        $dir . '/assets/css/main.css',
        [ 'nv-fonts' ],
        $ver
    );

    // ── Print stylesheet ─────────────────────────────────────────────────
    wp_enqueue_style(
        'nv-print',
        $dir . '/assets/css/print.css',
        [ 'nv-main' ],
        $ver,
        'print'
    );

    // ── Navigation JS (all pages) ─────────────────────────────────────────
    wp_enqueue_script(
        'nv-navigation',
        $dir . '/assets/js/navigation.js',
        [],
        $ver,
        [ 'strategy' => 'defer', 'in_footer' => true ]
    );

    // ── Event filter JS (only on events archive) ──────────────────────────
    if ( is_post_type_archive( 'events' ) || is_tax( 'event_type' ) ) {
        wp_enqueue_script(
            'nv-event-filter',
            $dir . '/assets/js/event-filter.js',
            [],
            $ver,
            [ 'strategy' => 'defer', 'in_footer' => true ]
        );
    }

    // ── Lightbox JS (only on single gallery) ─────────────────────────────
    if ( is_singular( 'gallery' ) ) {
        wp_enqueue_script(
            'nv-lightbox',
            $dir . '/assets/js/lightbox.js',
            [],
            $ver,
            [ 'strategy' => 'defer', 'in_footer' => true ]
        );
    }

    // ── OSM consent JS (only on Kontakt template) ─────────────────────────
    if ( is_page_template( 'page-templates/kontakt.php' ) ) {
        wp_enqueue_script(
            'nv-osm-consent',
            $dir . '/assets/js/osm-consent.js',
            [],
            $ver,
            [ 'strategy' => 'defer', 'in_footer' => true ]
        );
        wp_enqueue_script(
            'nv-contact-form',
            $dir . '/assets/js/contact-form.js',
            [],
            $ver,
            [ 'strategy' => 'defer', 'in_footer' => true ]
        );
    }
}

// ── Customizer preview JS ─────────────────────────────────────────────────────
add_action( 'customize_preview_init', 'narrenverein_customize_preview_scripts' );

function narrenverein_customize_preview_scripts(): void {
    wp_enqueue_script(
        'nv-customizer-preview',
        get_template_directory_uri() . '/assets/js/customizer-preview.js',
        [ 'customize-preview' ],
        wp_get_theme()->get( 'Version' ),
        true
    );
}

/**
 * Remove unnecessary default WordPress styles.
 */
add_action( 'wp_enqueue_scripts', 'narrenverein_dequeue_defaults', 20 );

function narrenverein_dequeue_defaults(): void {
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    wp_dequeue_style( 'global-styles' );
}
