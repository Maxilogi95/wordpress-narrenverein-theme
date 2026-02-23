<?php
declare(strict_types=1);
/**
 * Template Name: Mitmachen
 * Template Post Type: page
 *
 * Narrenverein — page-templates/mitmachen.php
 * Warum, Voraussetzungen, Ablauf, Ansprechperson.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
the_post();

$why          = (string) get_option( 'narrenverein_mitmachen_why', '' );
$requirements = (string) get_option( 'narrenverein_mitmachen_requirements', '' );
$process      = (string) get_option( 'narrenverein_mitmachen_process', '' );
$contact_name = (string) get_option( 'narrenverein_mitmachen_contact_name', '' );
$contact_role = (string) get_option( 'narrenverein_mitmachen_contact_role', '' );
$contact_email= (string) get_option( 'narrenverein_mitmachen_contact_email', '' );
$contact_phone= (string) get_option( 'narrenverein_mitmachen_contact_phone', '' );

$kontakt_page = get_page_by_path( 'kontakt' );
$kontakt_url  = $kontakt_page ? get_permalink( $kontakt_page ) : '';
?>

<main id="main-content" class="site-main">

    <?php get_template_part( 'template-parts/global/page-hero' ); ?>

    <!-- Warum mitmachen -->
    <?php if ( $why ) : ?>
    <section class="nv-section nv-section--dark">
        <div class="container">
            <div class="nv-section__header">
                <span class="nv-section__eyebrow"><?php esc_html_e( 'Motivation', 'narrenverein' ); ?></span>
                <h2 class="nv-section__title"><?php esc_html_e( 'Warum mitmachen?', 'narrenverein' ); ?></h2>
                <span class="nv-divider"></span>
            </div>
            <div class="container--narrow" style="margin:0 auto">
                <div class="nv-richtext"><?php echo wp_kses_post( $why ); ?></div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Voraussetzungen -->
    <?php if ( $requirements ) : ?>
    <section class="nv-section">
        <div class="container">
            <div class="nv-section__header">
                <span class="nv-section__eyebrow"><?php esc_html_e( 'Was brauche ich?', 'narrenverein' ); ?></span>
                <h2 class="nv-section__title"><?php esc_html_e( 'Voraussetzungen', 'narrenverein' ); ?></h2>
                <span class="nv-divider"></span>
            </div>
            <div class="container--narrow" style="margin:0 auto">
                <div class="nv-richtext"><?php echo wp_kses_post( $requirements ); ?></div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Ablauf -->
    <?php if ( $process ) : ?>
    <section class="nv-section nv-section--alt">
        <div class="container">
            <div class="nv-section__header">
                <span class="nv-section__eyebrow"><?php esc_html_e( 'So geht es', 'narrenverein' ); ?></span>
                <h2 class="nv-section__title"><?php esc_html_e( 'Wie wird man Mitglied?', 'narrenverein' ); ?></h2>
                <span class="nv-divider"></span>
            </div>
            <div class="container--narrow" style="margin:0 auto">
                <div class="nv-richtext"><?php echo wp_kses_post( $process ); ?></div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Ansprechperson -->
    <?php if ( $contact_name ) : ?>
    <section class="nv-section nv-section--dark">
        <div class="container">
            <div class="nv-section__header">
                <span class="nv-section__eyebrow"><?php esc_html_e( 'Kontakt', 'narrenverein' ); ?></span>
                <h2 class="nv-section__title"><?php esc_html_e( 'Ansprechperson', 'narrenverein' ); ?></h2>
                <span class="nv-divider"></span>
            </div>
            <div class="container--narrow" style="margin:0 auto">
                <div class="nv-contact-info">
                    <div class="nv-contact-info__item">
                        <span class="nv-contact-info__label"><?php esc_html_e( 'Name', 'narrenverein' ); ?></span>
                        <span class="nv-contact-info__value"><?php echo esc_html( $contact_name ); ?></span>
                    </div>
                    <?php if ( $contact_role ) : ?>
                    <div class="nv-contact-info__item">
                        <span class="nv-contact-info__label"><?php esc_html_e( 'Funktion', 'narrenverein' ); ?></span>
                        <span class="nv-contact-info__value"><?php echo esc_html( $contact_role ); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if ( $contact_email ) : ?>
                    <div class="nv-contact-info__item">
                        <span class="nv-contact-info__label"><?php esc_html_e( 'E-Mail', 'narrenverein' ); ?></span>
                        <span class="nv-contact-info__value">
                            <a href="mailto:<?php echo esc_attr( $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a>
                        </span>
                    </div>
                    <?php endif; ?>
                    <?php if ( $contact_phone ) : ?>
                    <div class="nv-contact-info__item">
                        <span class="nv-contact-info__label"><?php esc_html_e( 'Telefon', 'narrenverein' ); ?></span>
                        <span class="nv-contact-info__value">
                            <a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+\-]/', '', $contact_phone ) ); ?>"><?php echo esc_html( $contact_phone ); ?></a>
                        </span>
                    </div>
                    <?php endif; ?>
                </div>
                <?php if ( $kontakt_url ) : ?>
                    <div style="margin-top:1.5rem;text-align:center">
                        <a href="<?php echo esc_url( $kontakt_url ); ?>" class="btn btn--primary">
                            <?php esc_html_e( 'Kontaktformular öffnen', 'narrenverein' ); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

</main>

<?php get_footer();
