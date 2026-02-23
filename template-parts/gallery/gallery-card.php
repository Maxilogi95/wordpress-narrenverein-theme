<?php
declare(strict_types=1);
/**
 * Narrenverein — template-parts/gallery/gallery-card.php
 * Gallery archive card: preview image, title, date, photo count.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$gallery_date = get_post_meta( get_the_ID(), 'narrenverein_gallery_date', true );
$images_json  = get_post_meta( get_the_ID(), 'narrenverein_gallery_images', true );
$images       = $images_json ? json_decode( $images_json, true ) : [];
$image_count  = is_array( $images ) ? count( $images ) : 0;

$date_parts   = $gallery_date ? narrenverein_format_event_date( $gallery_date ) : [];
$thumb_id     = has_post_thumbnail() ? get_post_thumbnail_id() : ( $image_count > 0 ? $images[0] : 0 );
?>

<article class="nv-gallery-card" id="post-<?php the_ID(); ?>">

    <a href="<?php the_permalink(); ?>" class="nv-gallery-card__thumb" aria-label="<?php the_title_attribute(); ?>">
        <?php if ( $thumb_id ) : ?>
            <?php echo wp_get_attachment_image( (int) $thumb_id, 'nv-card', false, [ 'alt' => '' ] ); ?>
        <?php else : ?>
            <div style="background:var(--color-surface-alt);width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:var(--color-text-muted)">
                <?php esc_html_e( 'Keine Vorschau', 'narrenverein' ); ?>
            </div>
        <?php endif; ?>
    </a>

    <div class="nv-gallery-card__body">
        <h2 class="nv-gallery-card__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>
        <div class="nv-gallery-card__meta">
            <?php if ( ! empty( $date_parts ) ) : ?>
                <span>
                    <?php echo esc_html( $date_parts['day'] . '. ' . $date_parts['month'] . ' ' . $date_parts['year'] ); ?>
                </span>
            <?php endif; ?>
            <?php if ( $image_count > 0 ) : ?>
                <span>
                    <?php
                    printf(
                        /* translators: %d: number of photos */
                        esc_html( _n( '%d Foto', '%d Fotos', $image_count, 'narrenverein' ) ),
                        $image_count
                    );
                    ?>
                </span>
            <?php endif; ?>
        </div>
    </div>

</article>
