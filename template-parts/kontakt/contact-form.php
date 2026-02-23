<?php
declare(strict_types=1);
/**
 * Narrenverein — template-parts/kontakt/contact-form.php
 * Contact form HTML with nonce and CSS-hidden honeypot.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$status = sanitize_key( $_GET['kontakt'] ?? '' );
?>

<?php if ( 'success' === $status ) : ?>
    <div class="nv-form-notice nv-form-notice--success" role="alert">
        <?php esc_html_e( 'Ihre Nachricht wurde erfolgreich gesendet. Wir melden uns so bald wie möglich.', 'narrenverein' ); ?>
    </div>
<?php elseif ( in_array( $status, [ 'error', 'mail-error' ], true ) ) : ?>
    <div class="nv-form-notice nv-form-notice--error" role="alert">
        <?php esc_html_e( 'Beim Senden ist ein Fehler aufgetreten. Bitte prüfen Sie Ihre Angaben oder kontaktieren Sie uns direkt per E-Mail.', 'narrenverein' ); ?>
    </div>
<?php endif; ?>

<form class="nv-contact-form" method="post" action="" novalidate>

    <?php wp_nonce_field( 'narrenverein_contact', 'narrenverein_contact_nonce' ); ?>

    <!-- Honeypot — hidden via CSS position, not display:none -->
    <div class="nv-honeypot" aria-hidden="true">
        <label for="narrenverein_website"><?php esc_html_e( 'Website (bitte leer lassen)', 'narrenverein' ); ?></label>
        <input type="text" id="narrenverein_website" name="narrenverein_website" value="" tabindex="-1" autocomplete="off">
    </div>

    <div class="nv-form-group">
        <label class="nv-form-label nv-form-label--required" for="narrenverein_name">
            <?php esc_html_e( 'Name', 'narrenverein' ); ?>
        </label>
        <input
            type="text"
            id="narrenverein_name"
            name="narrenverein_name"
            class="nv-form-input"
            required
            autocomplete="name"
            placeholder="<?php esc_attr_e( 'Ihr Name', 'narrenverein' ); ?>"
            value="<?php echo 'error' === $status ? esc_attr( sanitize_text_field( wp_unslash( $_POST['narrenverein_name'] ?? '' ) ) ) : ''; ?>"
        >
    </div>

    <div class="nv-form-group">
        <label class="nv-form-label nv-form-label--required" for="narrenverein_email">
            <?php esc_html_e( 'E-Mail', 'narrenverein' ); ?>
        </label>
        <input
            type="email"
            id="narrenverein_email"
            name="narrenverein_email"
            class="nv-form-input"
            required
            autocomplete="email"
            placeholder="<?php esc_attr_e( 'ihre@email.de', 'narrenverein' ); ?>"
            value="<?php echo 'error' === $status ? esc_attr( sanitize_email( wp_unslash( $_POST['narrenverein_email'] ?? '' ) ) ) : ''; ?>"
        >
    </div>

    <div class="nv-form-group">
        <label class="nv-form-label" for="narrenverein_subject">
            <?php esc_html_e( 'Betreff', 'narrenverein' ); ?>
        </label>
        <input
            type="text"
            id="narrenverein_subject"
            name="narrenverein_subject"
            class="nv-form-input"
            placeholder="<?php esc_attr_e( 'Worum geht es?', 'narrenverein' ); ?>"
            value="<?php echo 'error' === $status ? esc_attr( sanitize_text_field( wp_unslash( $_POST['narrenverein_subject'] ?? '' ) ) ) : ''; ?>"
        >
    </div>

    <div class="nv-form-group">
        <label class="nv-form-label nv-form-label--required" for="narrenverein_message">
            <?php esc_html_e( 'Nachricht', 'narrenverein' ); ?>
        </label>
        <textarea
            id="narrenverein_message"
            name="narrenverein_message"
            class="nv-form-textarea"
            required
            placeholder="<?php esc_attr_e( 'Ihre Nachricht…', 'narrenverein' ); ?>"
        ><?php echo 'error' === $status ? esc_textarea( wp_unslash( $_POST['narrenverein_message'] ?? '' ) ) : ''; ?></textarea>
    </div>

    <div class="nv-form-group">
        <label class="nv-form-checkbox">
            <input type="checkbox" name="narrenverein_dsgvo" value="1" required>
            <span class="nv-form-checkbox-label">
                <?php
                $datenschutz_page = get_page_by_path( 'datenschutzerklaerung' );
                $datenschutz_url  = $datenschutz_page ? get_permalink( $datenschutz_page ) : '#';
                printf(
                    /* translators: %1$s: open link tag, %2$s: close link tag */
                    esc_html__( 'Ich habe die %1$sDatenschutzerklärung%2$s gelesen und stimme der Verarbeitung meiner Daten zu.', 'narrenverein' ),
                    '<a href="' . esc_url( $datenschutz_url ) . '" target="_blank" rel="noopener noreferrer">',
                    '</a>'
                );
                ?>
            </span>
        </label>
    </div>

    <button type="submit" name="narrenverein_contact_submit" value="1" class="btn btn--primary">
        <?php esc_html_e( 'Nachricht senden', 'narrenverein' ); ?>
    </button>

</form>
