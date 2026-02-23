<?php
declare(strict_types=1);
/**
 * Narrenverein — template-parts/home/impressionen.php
 * Section 5: Image grid up to 6 images from options.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$image_ids = (array) get_option( 'narrenverein_impressionen_images', [] );
$image_ids = array_filter( array_map( 'absint', $image_ids ) );
$image_ids = array_slice( array_values( $image_ids ), 0, 6 );

if ( empty( $image_ids ) ) {
    return;
}
?>

<section class="nv-section nv-section--alt">
    <div class="container">

        <div class="nv-section__header">
            <span class="nv-section__eyebrow"><?php esc_html_e( 'Galerie', 'narrenverein' ); ?></span>
            <h2 class="nv-section__title"><?php esc_html_e( 'Impressionen', 'narrenverein' ); ?></h2>
            <span class="nv-divider"></span>
        </div>

        <div class="nv-impressionen">
            <?php foreach ( $image_ids as $img_id ) : ?>
                <?php
                $galerie_url = get_post_type_archive_link( 'gallery' );
                $alt         = get_post_meta( $img_id, '_wp_attachment_image_alt', true );
                ?>
                <div class="nv-impressionen__item">
                    <?php if ( $galerie_url ) : ?>
                        <a href="<?php echo esc_url( $galerie_url ); ?>" aria-label="<?php esc_attr_e( 'Zur Galerie', 'narrenverein' ); ?>">
                    <?php endif; ?>
                    <?php echo wp_get_attachment_image( $img_id, 'nv-card', false, [ 'alt' => esc_attr( $alt ) ] ); ?>
                    <?php if ( $galerie_url ) : ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
