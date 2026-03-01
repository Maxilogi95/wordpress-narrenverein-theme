<?php
declare(strict_types=1);
/**
 * Narrenverein — inc/helpers.php
 * Shared utility functions: sanitizers, formatters, output helpers.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ── OSM map ──────────────────────────────────────────────────────────────────

/**
 * Build an OpenStreetMap embed URL from stored coordinates.
 */
function narrenverein_osm_embed_url(): string {
    $lat  = (float) get_option( 'narrenverein_osm_lat', '48.087400' );
    $lng  = (float) get_option( 'narrenverein_osm_lng', '9.218900' );
    $zoom = 0.002;

    $bbox = implode( ',', [
        number_format( $lng - $zoom, 6, '.', '' ),
        number_format( $lat - $zoom, 6, '.', '' ),
        number_format( $lng + $zoom, 6, '.', '' ),
        number_format( $lat + $zoom, 6, '.', '' ),
    ] );

    return 'https://www.openstreetmap.org/export/embed.html'
        . '?bbox=' . $bbox
        . '&layer=mapnik'
        . '&marker=' . number_format( $lat, 6, '.', '' ) . ',' . number_format( $lng, 6, '.', '' );
}

// ── Sanitizers ───────────────────────────────────────────────────────────────

/**
 * Sanitize a decimal coordinate value.
 */
function narrenverein_sanitize_coordinate( string $value ): string {
    if ( $value === '' ) {
        return '';
    }
    $float = (float) $value;
    return number_format( $float, 6, '.', '' );
}

/**
 * Sanitize the Häs Bestandteile repeater JSON from the admin form.
 *
 * @param mixed $raw Raw POST value (JSON string).
 * @return array<int, array{name: string, image_id: int, description: string, detail: string}>
 */
function narrenverein_sanitize_haes_bestandteile( $raw ): array {
    if ( ! is_string( $raw ) || empty( $raw ) ) {
        return [];
    }
    $decoded = json_decode( $raw, true );
    if ( ! is_array( $decoded ) ) {
        return [];
    }
    $clean = [];
    foreach ( array_values( $decoded ) as $item ) {
        if ( ! is_array( $item ) ) {
            continue;
        }
        $name = sanitize_text_field( $item['name'] ?? '' );
        if ( ! $name ) {
            continue;
        }
        $clean[] = [
            'name'        => $name,
            'image_id'    => absint( $item['image_id'] ?? 0 ),
            'description' => sanitize_text_field( $item['description'] ?? '' ),
            'detail'      => wp_kses_post( $item['detail'] ?? '' ),
        ];
    }
    return $clean;
}

/**
 * Sanitize the Impressionen images JSON array.
 *
 * @param mixed $raw Raw POST value (JSON string of attachment IDs).
 * @return array<int, int>
 */
function narrenverein_sanitize_impressionen_images( $raw ): array {
    if ( ! is_string( $raw ) || empty( $raw ) ) {
        return [];
    }
    $decoded = json_decode( $raw, true );
    if ( ! is_array( $decoded ) ) {
        return [];
    }
    $ids = array_map( 'absint', $decoded );
    $ids = array_filter( $ids );
    return array_values( array_slice( $ids, 0, 6 ) );
}

/**
 * Sanitize the Ansprechpartner JSON repeater.
 *
 * @param mixed $raw Raw POST value (JSON string).
 * @return array<int, array{role:string,name:string,email:string,phone:string}>
 */
function narrenverein_sanitize_ansprechpartner( $raw ): array {
    if ( ! is_string( $raw ) || empty( $raw ) ) {
        return [];
    }
    $decoded = json_decode( $raw, true );
    if ( ! is_array( $decoded ) ) {
        return [];
    }
    $clean = [];
    foreach ( array_values( $decoded ) as $item ) {
        if ( ! is_array( $item ) ) {
            continue;
        }
        $name = sanitize_text_field( $item['name'] ?? '' );
        if ( ! $name ) {
            continue;
        }
        $clean[] = [
            'role'  => sanitize_text_field( $item['role'] ?? '' ),
            'name'  => $name,
            'email' => sanitize_email( $item['email'] ?? '' ),
            'phone' => sanitize_text_field( $item['phone'] ?? '' ),
        ];
    }
    return $clean;
}

// ── Color overrides ──────────────────────────────────────────────────────────

/**
 * Convert a hex color string to an rgba() CSS value.
 */
function narrenverein_hex_to_rgba( string $hex, float $alpha ): string {
    $hex = ltrim( $hex, '#' );
    if ( strlen( $hex ) === 3 ) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    return sprintf(
        'rgba(%d,%d,%d,%s)',
        hexdec( substr( $hex, 0, 2 ) ),
        hexdec( substr( $hex, 2, 2 ) ),
        hexdec( substr( $hex, 4, 2 ) ),
        $alpha
    );
}

/**
 * Output inline <style> overriding CSS custom properties for admin-set colors.
 * Hooked to wp_head at priority 99.
 */
function narrenverein_output_color_overrides(): void {
    $map = [
        '--color-bg'            => get_option( 'narrenverein_color_bg', '' ),
        '--color-surface'       => get_option( 'narrenverein_color_surface', '' ),
        '--color-surface-alt'   => get_option( 'narrenverein_color_surface_alt', '' ),
        '--color-surface-light' => get_option( 'narrenverein_color_surface_light', '' ),
        '--color-primary'       => get_option( 'narrenverein_color_primary', '' ),
        '--color-primary-dark'  => get_option( 'narrenverein_color_primary_dark', '' ),
        '--color-primary-light' => get_option( 'narrenverein_color_primary_light', '' ),
        '--color-accent'        => get_option( 'narrenverein_color_accent', '' ),
        '--color-accent-light'  => get_option( 'narrenverein_color_accent_light', '' ),
        '--color-accent-dark'   => get_option( 'narrenverein_color_accent_dark', '' ),
        '--color-text'          => get_option( 'narrenverein_color_text', '' ),
        '--color-text-muted'    => get_option( 'narrenverein_color_text_muted', '' ),
        '--color-text-inverse'  => get_option( 'narrenverein_color_text_inverse', '' ),
        '--color-border'        => get_option( 'narrenverein_color_border', '' ),
        '--color-border-light'  => get_option( 'narrenverein_color_border_light', '' ),
        '--color-success'       => get_option( 'narrenverein_color_success', '' ),
        '--color-error'         => get_option( 'narrenverein_color_error', '' ),
    ];
    $css = '';
    foreach ( $map as $var => $val ) {
        if ( $val && preg_match( '/^#[0-9a-fA-F]{3,6}$/', $val ) ) {
            $css .= $var . ':' . $val . ';';
        }
    }
    $success = get_option( 'narrenverein_color_success', '' );
    if ( $success && preg_match( '/^#[0-9a-fA-F]{3,6}$/', $success ) ) {
        $css .= '--color-success-bg:' . narrenverein_hex_to_rgba( $success, 0.15 ) . ';';
    }
    $error = get_option( 'narrenverein_color_error', '' );
    if ( $error && preg_match( '/^#[0-9a-fA-F]{3,6}$/', $error ) ) {
        $css .= '--color-error-bg:' . narrenverein_hex_to_rgba( $error, 0.15 ) . ';';
    }
    $overlay_op  = narrenverein_sanitize_opacity( get_option( 'narrenverein_hero_overlay_opacity', '0.62' ) );
    $vignette_op = narrenverein_sanitize_opacity( get_option( 'narrenverein_hero_vignette_opacity', '0.35' ) );
    $css .= '--hero-overlay-opacity:' . $overlay_op . ';';
    $css .= '--hero-vignette-opacity:' . $vignette_op . ';';

    if ( $css ) {
        echo '<style id="nv-color-overrides">:root{' . esc_html( $css ) . '}</style>' . "\n";
    }
}
add_action( 'wp_head', 'narrenverein_output_color_overrides', 99 );

// ── Formatters ───────────────────────────────────────────────────────────────

/**
 * Format a date string (YYYY-MM-DD) with day, month text, and year.
 * Returns an array for big-date display in event cards.
 *
 * @return array{day: string, month: string, year: string}
 */
function narrenverein_format_event_date( string $date_str ): array {
    $dt = \DateTimeImmutable::createFromFormat( 'Y-m-d', $date_str, wp_timezone() );
    if ( ! $dt ) {
        return [ 'day' => '', 'month' => '', 'year' => '' ];
    }
    return [
        'day'   => $dt->format( 'j' ),
        'month' => narrenverein_german_month( (int) $dt->format( 'n' ) ),
        'year'  => $dt->format( 'Y' ),
    ];
}

/**
 * Return German month name for a 1-12 month number.
 */
function narrenverein_german_month( int $month ): string {
    $months = [
        1  => 'Januar', 2  => 'Februar', 3  => 'März',
        4  => 'April',  5  => 'Mai',     6  => 'Juni',
        7  => 'Juli',   8  => 'August',  9  => 'September',
        10 => 'Oktober',11 => 'November',12 => 'Dezember',
    ];
    return $months[ $month ] ?? '';
}

/**
 * Get group name from options, with fallback to blog name.
 */
function narrenverein_get_group_name(): string {
    $name = (string) get_option( 'narrenverein_group_name', '' );
    return $name ?: get_bloginfo( 'name' );
}

/**
 * Get an image URL by attachment ID and size.
 * Returns empty string if no ID or image not found.
 */
function narrenverein_get_image_url( int $attachment_id, string $size = 'full' ): string {
    if ( ! $attachment_id ) {
        return '';
    }
    $src = wp_get_attachment_image_src( $attachment_id, $size );
    return $src ? $src[0] : '';
}

/**
 * Get the phone number formatted for tel: links.
 */
function narrenverein_phone_link(): string {
    $phone = (string) get_option( 'narrenverein_phone', '' );
    $clean = preg_replace( '/[^\d+\-]/', '', $phone ) ?? '';
    return $clean;
}

/**
 * Get upcoming events query args for the homepage teaser.
 *
 * @return array<string, mixed>
 */
function narrenverein_get_termine_teaser_query_args(): array {
    $count = absint( get_option( 'narrenverein_termine_teaser_count', 3 ) );
    $count = max( 3, min( 5, $count ) );
    return [
        'post_type'      => 'events',
        'posts_per_page' => $count,
        'meta_key'       => 'narrenverein_event_date',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
        'meta_query'     => [
            [
                'key'     => 'narrenverein_event_date',
                'value'   => gmdate( 'Y-m-d' ),
                'compare' => '>=',
                'type'    => 'DATE',
            ],
        ],
    ];
}
