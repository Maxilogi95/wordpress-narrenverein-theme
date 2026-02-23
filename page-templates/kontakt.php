<?php
declare(strict_types=1);
/**
 * Template Name: Kontakt
 * Template Post Type: page
 *
 * Narrenverein — page-templates/kontakt.php
 * Contact form + contact info + OSM map.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
the_post();

$email    = (string) get_option( 'narrenverein_email', '' );
$phone    = (string) get_option( 'narrenverein_phone', '' );
$address  = (string) get_option( 'narrenverein_address', '' );
$instagram= (string) get_option( 'narrenverein_instagram_url', '' );
$facebook = (string) get_option( 'narrenverein_facebook_url', '' );
$youtube  = (string) get_option( 'narrenverein_youtube_url', '' );
?>

<main id="main-content" class="site-main">

    <?php get_template_part( 'template-parts/global/page-hero' ); ?>

    <section class="nv-section nv-section--dark">
        <div class="container">
            <div class="nv-2col" style="align-items:start">

                <!-- Form -->
                <div>
                    <h2 style="margin-bottom:1.5rem"><?php esc_html_e( 'Schreib uns', 'narrenverein' ); ?></h2>
                    <?php get_template_part( 'template-parts/kontakt/contact-form' ); ?>
                </div>

                <!-- Info -->
                <div>
                    <h2 style="margin-bottom:1.5rem"><?php esc_html_e( 'Kontakt', 'narrenverein' ); ?></h2>
                    <div class="nv-contact-info">
                        <?php if ( $email ) : ?>
                            <div class="nv-contact-info__item">
                                <span class="nv-contact-info__label"><?php esc_html_e( 'E-Mail', 'narrenverein' ); ?></span>
                                <span class="nv-contact-info__value">
                                    <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
                                </span>
                            </div>
                        <?php endif; ?>
                        <?php if ( $phone ) : ?>
                            <div class="nv-contact-info__item">
                                <span class="nv-contact-info__label"><?php esc_html_e( 'Telefon', 'narrenverein' ); ?></span>
                                <span class="nv-contact-info__value">
                                    <a href="tel:<?php echo esc_attr( narrenverein_phone_link() ); ?>"><?php echo esc_html( $phone ); ?></a>
                                </span>
                            </div>
                        <?php endif; ?>
                        <?php if ( $address ) : ?>
                            <div class="nv-contact-info__item">
                                <span class="nv-contact-info__label"><?php esc_html_e( 'Adresse', 'narrenverein' ); ?></span>
                                <span class="nv-contact-info__value"><?php echo wp_kses_post( $address ); ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if ( $instagram || $facebook || $youtube ) : ?>
                            <div class="nv-contact-info__item">
                                <span class="nv-contact-info__label"><?php esc_html_e( 'Social', 'narrenverein' ); ?></span>
                                <span class="nv-contact-info__value" style="display:flex;gap:0.5rem;flex-wrap:wrap">
                                    <?php if ( $instagram ) : ?>
                                        <a href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener noreferrer">Instagram</a>
                                    <?php endif; ?>
                                    <?php if ( $facebook ) : ?>
                                        <a href="<?php echo esc_url( $facebook ); ?>" target="_blank" rel="noopener noreferrer">Facebook</a>
                                    <?php endif; ?>
                                    <?php if ( $youtube ) : ?>
                                        <a href="<?php echo esc_url( $youtube ); ?>" target="_blank" rel="noopener noreferrer">YouTube</a>
                                    <?php endif; ?>
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- OSM Map -->
    <section class="nv-section">
        <div class="container">
            <h2 style="margin-bottom:1.5rem;text-align:center"><?php esc_html_e( 'Standort', 'narrenverein' ); ?></h2>
            <?php get_template_part( 'template-parts/kontakt/osm-map' ); ?>
        </div>
    </section>

</main>

<?php get_footer();
