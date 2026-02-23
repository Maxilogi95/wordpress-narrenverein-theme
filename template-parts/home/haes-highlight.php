<?php
declare(strict_types=1);
/**
 * Narrenverein — template-parts/home/haes-highlight.php
 * Section 4: Full-width image overlay for Häs.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$image_id = (int) get_option( 'narrenverein_haes_highlight_image_id', 0 );
$title    = (string) get_option( 'narrenverein_haes_highlight_title', 'Das Häs' );
$text     = (string) get_option( 'narrenverein_haes_highlight_text', '' );
$cta_text = (string) get_option( 'narrenverein_haes_highlight_cta_text', 'Zum Häs' );
$cta_url  = (string) get_option( 'narrenverein_haes_highlight_cta_url', '' );
if ( ! $cta_url ) {
    $pg = get_page_by_path( 'haes' );
    if ( $pg ) {
        $cta_url = (string) get_permalink( $pg );
    }
}

if ( ! $image_id && ! $title ) {
    return;
}
?>

<section class="nv-haes-highlight" aria-label="<?php esc_attr_e( 'Das Häs', 'narrenverein' ); ?>">

    <?php if ( $image_id ) : ?>
        <div class="nv-haes-highlight__bg">
            <?php echo wp_get_attachment_image( $image_id, 'nv-hero', false, [ 'alt' => '' ] ); ?>
        </div>
    <?php else : ?>
        <div class="nv-haes-highlight__bg" style="background:var(--color-surface-alt)"></div>
    <?php endif; ?>

    <div class="nv-haes-highlight__overlay"></div>

    <div class="container">
        <div class="nv-haes-highlight__content">
            <span class="nv-haes-highlight__eyebrow"><?php esc_html_e( 'Tracht & Brauchtum', 'narrenverein' ); ?></span>
            <h2 class="nv-haes-highlight__title"><?php echo esc_html( $title ); ?></h2>
            <span class="nv-divider" style="margin-left:0"></span>
            <?php if ( $text ) : ?>
                <p class="nv-haes-highlight__text"><?php echo esc_html( $text ); ?></p>
            <?php endif; ?>
            <?php if ( $cta_text && $cta_url ) : ?>
                <a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--accent">
                    <?php echo esc_html( $cta_text ); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>

</section>
