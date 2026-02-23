<?php
declare(strict_types=1);
/**
 * Template Name: Über uns
 * Template Post Type: page
 *
 * Narrenverein — page-templates/ueber-uns.php
 * Intro, Geschichte/Brauchtum, Zunftleben.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
the_post();

$intro_text        = (string) get_option( 'narrenverein_ueber_intro_text', '' );
$intro_image_id    = (int) get_option( 'narrenverein_ueber_intro_image_id', 0 );
$brauchtum_text    = (string) get_option( 'narrenverein_brauchtum_text', '' );
$brauchtum_img     = (int) get_option( 'narrenverein_brauchtum_image_id', 0 );
$zunftleben_text   = (string) get_option( 'narrenverein_zunftleben_text', '' );
$zunftleben_img    = (int) get_option( 'narrenverein_zunftleben_image_id', 0 );
$group_name        = narrenverein_get_group_name();
?>

<main id="main-content" class="site-main">

    <?php get_template_part( 'template-parts/global/page-hero' ); ?>

    <!-- Intro -->
    <?php if ( $intro_text || $intro_image_id ) : ?>
    <section class="nv-content-section nv-section--dark" style="padding:var(--space-20) 0">
        <div class="container">
            <div class="nv-2col">
                <div class="nv-2col__content">
                    <span class="nv-section__eyebrow"><?php esc_html_e( 'Wir über uns', 'narrenverein' ); ?></span>
                    <h2><?php echo esc_html( $group_name ); ?></h2>
                    <span class="nv-divider" style="margin-left:0"></span>
                    <?php if ( $intro_text ) : ?>
                        <div class="nv-richtext"><?php echo wp_kses_post( $intro_text ); ?></div>
                    <?php endif; ?>
                </div>
                <?php if ( $intro_image_id ) : ?>
                    <div class="nv-2col__image">
                        <?php echo wp_get_attachment_image( $intro_image_id, 'nv-section', false, [ 'alt' => esc_attr( $group_name ) ] ); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Brauchtum -->
    <?php if ( $brauchtum_text || $brauchtum_img ) : ?>
    <section class="nv-content-section" style="padding:var(--space-20) 0">
        <div class="container">
            <div class="nv-2col nv-2col--reverse">
                <?php if ( $brauchtum_img ) : ?>
                    <div class="nv-2col__image">
                        <?php echo wp_get_attachment_image( $brauchtum_img, 'nv-section', false, [ 'alt' => esc_attr__( 'Brauchtum', 'narrenverein' ) ] ); ?>
                    </div>
                <?php endif; ?>
                <div class="nv-2col__content">
                    <span class="nv-section__eyebrow"><?php esc_html_e( 'Tradition', 'narrenverein' ); ?></span>
                    <h2><?php esc_html_e( 'Brauchtum & Geschichte', 'narrenverein' ); ?></h2>
                    <span class="nv-divider" style="margin-left:0"></span>
                    <?php if ( $brauchtum_text ) : ?>
                        <div class="nv-richtext"><?php echo wp_kses_post( $brauchtum_text ); ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Zunftleben -->
    <?php if ( $zunftleben_text || $zunftleben_img ) : ?>
    <section class="nv-content-section nv-section--dark" style="padding:var(--space-20) 0">
        <div class="container">
            <div class="nv-2col">
                <div class="nv-2col__content">
                    <span class="nv-section__eyebrow"><?php esc_html_e( 'Gemeinschaft', 'narrenverein' ); ?></span>
                    <h2><?php esc_html_e( 'Zunftleben', 'narrenverein' ); ?></h2>
                    <span class="nv-divider" style="margin-left:0"></span>
                    <?php if ( $zunftleben_text ) : ?>
                        <div class="nv-richtext"><?php echo wp_kses_post( $zunftleben_text ); ?></div>
                    <?php endif; ?>
                </div>
                <?php if ( $zunftleben_img ) : ?>
                    <div class="nv-2col__image">
                        <?php echo wp_get_attachment_image( $zunftleben_img, 'nv-section', false, [ 'alt' => esc_attr__( 'Zunftleben', 'narrenverein' ) ] ); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Page content fallback -->
    <?php if ( get_the_content() ) : ?>
    <div class="nv-section">
        <div class="container container--narrow">
            <div class="nv-richtext"><?php the_content(); ?></div>
        </div>
    </div>
    <?php endif; ?>

</main>

<?php get_footer();
