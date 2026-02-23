<?php
declare(strict_types=1);
/**
 * Narrenverein — single-gallery.php
 * Single gallery view with lightbox.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
the_post();

$gallery_date = get_post_meta( get_the_ID(), 'narrenverein_gallery_date', true );
$images_json  = get_post_meta( get_the_ID(), 'narrenverein_gallery_images', true );
$images       = $images_json ? json_decode( $images_json, true ) : [];
if ( ! is_array( $images ) ) {
    $images = [];
}
$images = array_map( 'absint', $images );
$images = array_filter( $images );

$event_link_id = (int) get_post_meta( get_the_ID(), 'narrenverein_gallery_event_link', true );
$date_parts    = $gallery_date ? narrenverein_format_event_date( $gallery_date ) : [];
?>

<main id="main-content" class="site-main">

    <div class="nv-page-hero">
        <div class="container nv-page-hero__content">
            <span class="nv-page-hero__eyebrow">
                <?php
                if ( ! empty( $date_parts ) ) {
                    echo esc_html( $date_parts['day'] . '. ' . $date_parts['month'] . ' ' . $date_parts['year'] );
                } else {
                    esc_html_e( 'Galerie', 'narrenverein' );
                }
                ?>
            </span>
            <h1 class="nv-page-hero__title"><?php the_title(); ?></h1>
        </div>
    </div>

    <div class="nv-section">
        <div class="container">

            <?php if ( $event_link_id ) : ?>
                <p style="margin-bottom:1.5rem">
                    <?php esc_html_e( 'Zugehöriger Termin:', 'narrenverein' ); ?>
                    <a href="<?php echo esc_url( get_permalink( $event_link_id ) ); ?>">
                        <?php echo esc_html( get_the_title( $event_link_id ) ); ?>
                    </a>
                </p>
            <?php endif; ?>

            <?php if ( ! empty( $images ) ) : ?>
                <p class="nv-text-muted" style="margin-bottom:1.5rem">
                    <?php
                    printf(
                        /* translators: %d: number of photos */
                        esc_html( _n( '%d Foto', '%d Fotos', count( $images ), 'narrenverein' ) ),
                        count( $images )
                    );
                    ?>
                </p>

                <div class="nv-gallery-single__grid">
                    <?php foreach ( $images as $i => $img_id ) : ?>
                        <?php
                        $full_src = wp_get_attachment_image_src( $img_id, 'full' );
                        $full_url = $full_src ? $full_src[0] : '';
                        $alt      = get_post_meta( $img_id, '_wp_attachment_image_alt', true );
                        ?>
                        <button
                            type="button"
                            class="nv-gallery-single__item"
                            data-lightbox-src="<?php echo esc_url( $full_url ); ?>"
                            data-lightbox-index="<?php echo esc_attr( $i ); ?>"
                            aria-label="<?php echo esc_attr( sprintf( __( 'Foto %d öffnen', 'narrenverein' ), $i + 1 ) ); ?>"
                        >
                            <?php echo wp_get_attachment_image( $img_id, 'nv-thumb', false, [ 'alt' => esc_attr( $alt ) ] ); ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <?php get_template_part( 'template-parts/gallery/lightbox' ); ?>

            <?php else : ?>
                <div class="nv-no-results">
                    <p><?php esc_html_e( 'Diese Galerie enthält noch keine Bilder.', 'narrenverein' ); ?></p>
                </div>
            <?php endif; ?>

            <div style="margin-top:2rem">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'gallery' ) ); ?>" class="btn btn--outline btn--sm">
                    &larr; <?php esc_html_e( 'Alle Galerien', 'narrenverein' ); ?>
                </a>
            </div>

        </div>
    </div>

</main>

<?php get_footer();
