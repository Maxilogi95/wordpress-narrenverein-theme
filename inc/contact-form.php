<?php
declare(strict_types=1);
/**
 * Narrenverein — inc/contact-form.php
 * Handles contact form submission via wp_mail().
 * No DB storage. Redirect-after-POST pattern.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'narrenverein_handle_contact' );

function narrenverein_handle_contact(): void {

    // Only process when form submitted
    if ( ! isset( $_POST['narrenverein_contact_submit'] ) ) {
        return;
    }

    // Verify nonce
    if (
        ! isset( $_POST['narrenverein_contact_nonce'] ) ||
        ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['narrenverein_contact_nonce'] ) ), 'narrenverein_contact' )
    ) {
        narrenverein_redirect_contact( 'error' );
        return;
    }

    // Honeypot — if filled, silently succeed (don't reveal honeypot)
    if ( ! empty( $_POST['narrenverein_website'] ) ) {
        narrenverein_redirect_contact( 'success' );
        return;
    }

    // ── Collect & sanitize ───────────────────────────────────────────────
    $name    = sanitize_text_field( wp_unslash( $_POST['narrenverein_name']    ?? '' ) );
    $email   = sanitize_email( wp_unslash( $_POST['narrenverein_email']        ?? '' ) );
    $subject = sanitize_text_field( wp_unslash( $_POST['narrenverein_subject'] ?? '' ) );
    $message = sanitize_textarea_field( wp_unslash( $_POST['narrenverein_message'] ?? '' ) );
    $consent = isset( $_POST['narrenverein_dsgvo'] );

    // ── Validate required fields ─────────────────────────────────────────
    if (
        empty( $name )       ||
        ! is_email( $email ) ||
        empty( $message )    ||
        ! $consent
    ) {
        narrenverein_redirect_contact( 'error' );
        return;
    }

    // ── Build email ──────────────────────────────────────────────────────
    $to      = (string) get_option( 'narrenverein_email', get_bloginfo( 'admin_email' ) );
    $mail_subject = sprintf(
        /* translators: %s: sender name */
        __( 'Neue Kontaktanfrage von %s', 'narrenverein' ),
        $name
    );

    $group_name = narrenverein_get_group_name();
    $body  = sprintf( __( 'Neue Kontaktanfrage über %s:', 'narrenverein' ), $group_name ) . "\n\n";
    $body .= __( 'Name:', 'narrenverein' )     . ' ' . $name    . "\n";
    $body .= __( 'E-Mail:', 'narrenverein' )   . ' ' . $email   . "\n";
    if ( $subject ) {
        $body .= __( 'Betreff:', 'narrenverein' ) . ' ' . $subject . "\n";
    }
    $body .= "\n" . __( 'Nachricht:', 'narrenverein' ) . "\n" . $message . "\n";
    $body .= "\n---\n";
    $body .= __( 'DSGVO-Zustimmung erteilt.', 'narrenverein' ) . "\n";

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>',
    ];

    $sent = wp_mail( $to, $mail_subject, $body, $headers );

    narrenverein_redirect_contact( $sent ? 'success' : 'mail-error' );
}

/**
 * Redirect back to Kontakt page with status query arg.
 */
function narrenverein_redirect_contact( string $status ): void {
    $page = get_page_by_path( 'kontakt' );
    $url  = $page
        ? add_query_arg( 'kontakt', $status, get_permalink( $page ) )
        : add_query_arg( 'kontakt', $status, home_url( '/' ) );

    wp_safe_redirect( $url );
    exit;
}
