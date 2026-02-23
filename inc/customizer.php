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

    // ── 1. Farben ──────────────────────────────────────────────────────────
    $wp_customize->add_section( 'nv_colors', [
        'title'    => __( 'Farben', 'narrenverein' ),
        'panel'    => 'nv_panel',
        'priority' => 10,
    ] );

    $color_controls = [
        'narrenverein_color_primary'      => [ 'label' => __( 'Primärfarbe (Rot)',     'narrenverein' ), 'default' => '#8B1A1A' ],
        'narrenverein_color_primary_dark' => [ 'label' => __( 'Primärfarbe dunkel',    'narrenverein' ), 'default' => '#5C0F0F' ],
        'narrenverein_color_accent'       => [ 'label' => __( 'Akzentfarbe (Gold)',    'narrenverein' ), 'default' => '#C8922A' ],
        'narrenverein_color_bg'           => [ 'label' => __( 'Hintergrundfarbe',      'narrenverein' ), 'default' => '#0F0C09' ],
    ];

    foreach ( $color_controls as $id => $args ) {
        $wp_customize->add_setting( $id, [
            'type'              => 'option',
            'default'           => $args['default'],
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'postMessage',
        ] );
        $wp_customize->add_control(
            new WP_Customize_Color_Control( $wp_customize, $id, [
                'label'   => $args['label'],
                'section' => 'nv_colors',
            ] )
        );
    }

    // ── 2. Footer ──────────────────────────────────────────────────────────
    $wp_customize->add_section( 'nv_footer', [
        'title'    => __( 'Footer', 'narrenverein' ),
        'panel'    => 'nv_panel',
        'priority' => 20,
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
