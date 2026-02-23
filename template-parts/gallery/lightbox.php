<?php
declare(strict_types=1);
/**
 * Narrenverein — template-parts/gallery/lightbox.php
 * Lightbox overlay markup. Populated and controlled by lightbox.js.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="nv-lightbox" id="nv-lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Bildansicht', 'narrenverein' ); ?>" hidden>
    <button class="nv-lightbox__close" id="nv-lightbox-close" aria-label="<?php esc_attr_e( 'Schließen', 'narrenverein' ); ?>">
        &times;
    </button>
    <button class="nv-lightbox__prev" id="nv-lightbox-prev" aria-label="<?php esc_attr_e( 'Vorheriges Bild', 'narrenverein' ); ?>">
        &larr;
    </button>
    <!-- eslint-disable-next-line -->
    <img class="nv-lightbox__img" id="nv-lightbox-img" src="" alt="">
    <button class="nv-lightbox__next" id="nv-lightbox-next" aria-label="<?php esc_attr_e( 'Nächstes Bild', 'narrenverein' ); ?>">
        &rarr;
    </button>
    <div class="nv-lightbox__counter" id="nv-lightbox-counter" aria-live="polite"></div>
</div>
