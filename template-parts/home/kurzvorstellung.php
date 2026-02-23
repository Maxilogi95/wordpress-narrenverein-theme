<?php
declare(strict_types=1);
/**
 * Narrenverein — template-parts/home/kurzvorstellung.php
 * Section 2: 2-column text + image.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$text      = (string) get_option( 'narrenverein_intro_text', '' );
$image_id  = (int) get_option( 'narrenverein_intro_image_id', 0 );
$cta_text  = (string) get_option( 'narrenverein_intro_cta_text', 'Über uns' );
$cta_url   = (string) get_option( 'narrenverein_intro_cta_url', '' );
if ( ! $cta_url ) {
    $pg = get_page_by_path( 'ueber-uns' );
    if ( $pg ) {
        $cta_url = (string) get_permalink( $pg );
    }
}

$group_name = narrenverein_get_group_name();

if ( ! $text && ! $image_id ) {
    return;
}
?>

<section class="nv-section nv-section--dark">
    <div class="container">
        <div class="nv-intro">

            <div class="nv-intro__text">
                <span class="nv-section__eyebrow"><?php esc_html_e( 'Willkommen', 'narrenverein' ); ?></span>
                <h2><?php echo esc_html( $group_name ); ?></h2>
                <span class="nv-divider"></span>
                <?php if ( $text ) : ?>
                    <div class="nv-richtext"><?php echo wp_kses_post( $text ); ?></div>
                <?php endif; ?>
                <?php if ( $cta_text && $cta_url ) : ?>
                    <a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--outline" style="margin-top:1.5rem">
                        <?php echo esc_html( $cta_text ); ?>
                    </a>
                <?php endif; ?>
            </div>

            <?php if ( $image_id ) : ?>
                <div class="nv-intro__image">
                    <?php echo wp_get_attachment_image( $image_id, 'nv-section', false, [ 'alt' => esc_attr( $group_name ) ] ); ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
