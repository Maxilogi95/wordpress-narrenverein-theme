<?php
declare(strict_types=1);
/**
 * Narrenverein — inc/customizer.php
 * WordPress Customizer: Colors + live preview panel.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'customize_register', 'narrenverein_customize_register' );

function narrenverein_customize_register( WP_Customize_Manager $wp_customize ): void {

    // ── Panel ──────────────────────────────────────────────────────────────
    $wp_customize->add_panel( 'nv_panel', [
        'title'    => __( 'Narrenverein', 'narrenverein' ),
        'priority' => 160,
    ] );

    // ── Helper: register a set of color controls into a section ───────────
    /**
     * @param array<string, array{label: string, default: string}> $controls
     */
    $register_colors = static function ( string $section, array $controls ) use ( $wp_customize ): void {
        foreach ( $controls as $id => $args ) {
            $wp_customize->add_setting( $id, [
                'type'              => 'option',
                'default'           => $args['default'],
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'postMessage',
            ] );
            $wp_customize->add_control(
                new WP_Customize_Color_Control( $wp_customize, $id, [
                    'label'   => $args['label'],
                    'section' => $section,
                ] )
            );
        }
    };

    // ── 0. Startseite / Hero ───────────────────────────────────────────────
    $wp_customize->add_section( 'nv_hero', [
        'title'    => __( 'Startseite / Hero', 'narrenverein' ),
        'panel'    => 'nv_panel',
        'priority' => 5,
    ] );

    $wp_customize->add_setting( 'narrenverein_hero_overlay_opacity', [
        'type'              => 'option',
        'default'           => '0.62',
        'sanitize_callback' => 'narrenverein_sanitize_opacity',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'narrenverein_hero_overlay_opacity', [
        'label'       => __( 'Overlay-Deckkraft', 'narrenverein' ),
        'description' => __( '0 = transparent, 1 = komplett schwarz', 'narrenverein' ),
        'section'     => 'nv_hero',
        'type'        => 'range',
        'input_attrs' => [ 'min' => '0', 'max' => '1', 'step' => '0.01' ],
    ] );

    $wp_customize->add_setting( 'narrenverein_hero_vignette_opacity', [
        'type'              => 'option',
        'default'           => '0.35',
        'sanitize_callback' => 'narrenverein_sanitize_opacity',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'narrenverein_hero_vignette_opacity', [
        'label'       => __( 'Vignette-Intensität', 'narrenverein' ),
        'description' => __( 'Zentrale Abdunkelung zur besseren Textlesbarkeit', 'narrenverein' ),
        'section'     => 'nv_hero',
        'type'        => 'range',
        'input_attrs' => [ 'min' => '0', 'max' => '1', 'step' => '0.05' ],
    ] );

    // ── 1a. Hintergründe ───────────────────────────────────────────────────
    $wp_customize->add_section( 'nv_colors_bg', [
        'title'    => __( 'Hintergründe', 'narrenverein' ),
        'panel'    => 'nv_panel',
        'priority' => 10,
    ] );
    $register_colors( 'nv_colors_bg', [
        'narrenverein_color_bg'           => [ 'label' => __( 'Seitenhintergrund',                    'narrenverein' ), 'default' => '#0F0C09' ],
        'narrenverein_color_surface'      => [ 'label' => __( 'Kartenoberfläche',                     'narrenverein' ), 'default' => '#1A1510' ],
        'narrenverein_color_surface_alt'  => [ 'label' => __( 'Abschnittshintergrund (alternativ)',   'narrenverein' ), 'default' => '#251E16' ],
        'narrenverein_color_surface_light'=> [ 'label' => __( 'Oberfläche hell',                      'narrenverein' ), 'default' => '#2E2318' ],
    ] );

    // ── 1b. Primärfarbe ────────────────────────────────────────────────────
    $wp_customize->add_section( 'nv_colors_primary', [
        'title'    => __( 'Primärfarbe', 'narrenverein' ),
        'panel'    => 'nv_panel',
        'priority' => 20,
    ] );
    $register_colors( 'nv_colors_primary', [
        'narrenverein_color_primary'       => [ 'label' => __( 'Primärfarbe',        'narrenverein' ), 'default' => '#8B1A1A' ],
        'narrenverein_color_primary_dark'  => [ 'label' => __( 'Primärfarbe dunkel', 'narrenverein' ), 'default' => '#5C0F0F' ],
        'narrenverein_color_primary_light' => [ 'label' => __( 'Primärfarbe hell',   'narrenverein' ), 'default' => '#B22222' ],
    ] );

    // ── 1c. Akzentfarbe ────────────────────────────────────────────────────
    $wp_customize->add_section( 'nv_colors_accent', [
        'title'    => __( 'Akzentfarbe', 'narrenverein' ),
        'panel'    => 'nv_panel',
        'priority' => 30,
    ] );
    $register_colors( 'nv_colors_accent', [
        'narrenverein_color_accent'       => [ 'label' => __( 'Akzentfarbe (Gold)',   'narrenverein' ), 'default' => '#C8922A' ],
        'narrenverein_color_accent_light' => [ 'label' => __( 'Akzentfarbe hell',     'narrenverein' ), 'default' => '#E8B86D' ],
        'narrenverein_color_accent_dark'  => [ 'label' => __( 'Akzentfarbe dunkel',   'narrenverein' ), 'default' => '#9A6E1F' ],
    ] );

    // ── 1d. Textfarben ─────────────────────────────────────────────────────
    $wp_customize->add_section( 'nv_colors_text', [
        'title'    => __( 'Textfarben', 'narrenverein' ),
        'panel'    => 'nv_panel',
        'priority' => 40,
    ] );
    $register_colors( 'nv_colors_text', [
        'narrenverein_color_text'         => [ 'label' => __( 'Textfarbe',                              'narrenverein' ), 'default' => '#F0EBE1' ],
        'narrenverein_color_text_muted'   => [ 'label' => __( 'Textfarbe gedämpft',                     'narrenverein' ), 'default' => '#A89880' ],
        'narrenverein_color_text_inverse' => [ 'label' => __( 'Textfarbe invertiert (auf hellen Flächen)', 'narrenverein' ), 'default' => '#0F0C09' ],
    ] );

    // ── 1e. Rahmen ─────────────────────────────────────────────────────────
    $wp_customize->add_section( 'nv_colors_border', [
        'title'    => __( 'Rahmen', 'narrenverein' ),
        'panel'    => 'nv_panel',
        'priority' => 50,
    ] );
    $register_colors( 'nv_colors_border', [
        'narrenverein_color_border'       => [ 'label' => __( 'Rahmen',      'narrenverein' ), 'default' => '#3A2E22' ],
        'narrenverein_color_border_light' => [ 'label' => __( 'Rahmen hell', 'narrenverein' ), 'default' => '#4A3C2E' ],
    ] );

    // ── 1f. Statusfarben ───────────────────────────────────────────────────
    $wp_customize->add_section( 'nv_colors_state', [
        'title'    => __( 'Statusfarben', 'narrenverein' ),
        'panel'    => 'nv_panel',
        'priority' => 60,
    ] );
    $register_colors( 'nv_colors_state', [
        'narrenverein_color_success' => [ 'label' => __( 'Erfolgsmeldung', 'narrenverein' ), 'default' => '#3A7D44' ],
        'narrenverein_color_error'   => [ 'label' => __( 'Fehlermeldung',  'narrenverein' ), 'default' => '#C0392B' ],
    ] );

    // ── 2. Footer ──────────────────────────────────────────────────────────
    $wp_customize->add_section( 'nv_footer', [
        'title'    => __( 'Footer', 'narrenverein' ),
        'panel'    => 'nv_panel',
        'priority' => 70,
    ] );

    $wp_customize->add_setting( 'narrenverein_footer_credit', [
        'type'              => 'option',
        'default'           => __( 'Schwäbisch-alemannische Fasnet', 'narrenverein' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ] );

    $wp_customize->add_control( 'narrenverein_footer_credit', [
        'label'       => __( 'Footer-Zusatztext', 'narrenverein' ),
        'description' => __( 'Kleiner Text in der Fußzeile (z. B. „Schwäbisch-alemannische Fasnet"). Leer lassen zum Ausblenden.', 'narrenverein' ),
        'section'     => 'nv_footer',
        'type'        => 'text',
    ] );
}
