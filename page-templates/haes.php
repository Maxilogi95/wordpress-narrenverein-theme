<?php
declare(strict_types=1);
/**
 * Template Name: Das Häs
 * Template Post Type: page
 *
 * Narrenverein — page-templates/haes.php
 * Hero, Übersicht, Bestandteile, Bedeutung.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
the_post();

$overview_text    = (string) get_option( 'narrenverein_haes_overview_text', '' );
$overview_img     = (int) get_option( 'narrenverein_haes_overview_image_id', 0 );
$bestandteile_raw = (array) get_option( 'narrenverein_haes_bestandteile', [] );
$bedeutung_text   = (string) get_option( 'narrenverein_haes_bedeutung_text', '' );
$bedeutung_img    = (int) get_option( 'narrenverein_haes_bedeutung_image_id', 0 );
?>

<main id="main-content" class="site-main">

    <?php get_template_part( 'template-parts/global/page-hero' ); ?>

    <!-- Übersicht -->
    <?php if ( $overview_text || $overview_img ) : ?>
    <section class="nv-section nv-section--dark">
        <div class="container">
            <div class="nv-2col">
                <div class="nv-2col__content">
                    <span class="nv-section__eyebrow"><?php esc_html_e( 'Tracht', 'narrenverein' ); ?></span>
                    <h2><?php esc_html_e( 'Das Häs', 'narrenverein' ); ?></h2>
                    <span class="nv-divider" style="margin-left:0"></span>
                    <?php if ( $overview_text ) : ?>
                        <div class="nv-richtext"><?php echo wp_kses_post( $overview_text ); ?></div>
                    <?php endif; ?>
                </div>
                <?php if ( $overview_img ) : ?>
                    <div class="nv-2col__image">
                        <?php echo wp_get_attachment_image( $overview_img, 'nv-section', false, [ 'alt' => esc_attr__( 'Das Häs', 'narrenverein' ) ] ); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Bestandteile -->
    <?php if ( ! empty( $bestandteile_raw ) ) : ?>
    <section class="nv-section">
        <div class="container">
            <div class="nv-section__header">
                <span class="nv-section__eyebrow"><?php esc_html_e( 'Die einzelnen Teile', 'narrenverein' ); ?></span>
                <h2 class="nv-section__title"><?php esc_html_e( 'Bestandteile des Häs', 'narrenverein' ); ?></h2>
                <span class="nv-divider"></span>
            </div>

            <div class="nv-bestandteile">
                <?php foreach ( $bestandteile_raw as $i => $item ) : ?>
                    <?php if ( empty( $item['name'] ) ) { continue; } ?>
                    <div class="nv-bestandteile__item">
                        <div class="nv-bestandteile__image">
                            <?php if ( ! empty( $item['image_id'] ) && (int) $item['image_id'] > 0 ) : ?>
                                <?php echo wp_get_attachment_image( (int) $item['image_id'], 'nv-portrait', false, [ 'alt' => esc_attr( $item['name'] ) ] ); ?>
                            <?php else : ?>
                                <div style="width:100%;height:100%;background:var(--color-surface-alt);display:flex;align-items:center;justify-content:center">
                                    <span class="nv-bestandteile__number"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="nv-bestandteile__content">
                            <span class="nv-bestandteile__number"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
                            <h3 class="nv-bestandteile__name"><?php echo esc_html( $item['name'] ); ?></h3>
                            <?php if ( ! empty( $item['description'] ) ) : ?>
                                <p class="nv-bestandteile__desc"><?php echo esc_html( $item['description'] ); ?></p>
                            <?php endif; ?>
                            <?php if ( ! empty( $item['detail'] ) ) : ?>
                                <div class="nv-bestandteile__detail nv-richtext"><?php echo wp_kses_post( $item['detail'] ); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Bedeutung -->
    <?php if ( $bedeutung_text || $bedeutung_img ) : ?>
    <section class="nv-section nv-section--alt">
        <div class="container">
            <div class="nv-2col nv-2col--reverse">
                <?php if ( $bedeutung_img ) : ?>
                    <div class="nv-2col__image">
                        <?php echo wp_get_attachment_image( $bedeutung_img, 'nv-section', false, [ 'alt' => esc_attr__( 'Bedeutung', 'narrenverein' ) ] ); ?>
                    </div>
                <?php endif; ?>
                <div class="nv-2col__content">
                    <span class="nv-section__eyebrow"><?php esc_html_e( 'Symbolik', 'narrenverein' ); ?></span>
                    <h2><?php esc_html_e( 'Bedeutung des Häs', 'narrenverein' ); ?></h2>
                    <span class="nv-divider" style="margin-left:0"></span>
                    <?php if ( $bedeutung_text ) : ?>
                        <div class="nv-richtext"><?php echo wp_kses_post( $bedeutung_text ); ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

</main>

<?php get_footer();
