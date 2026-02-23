<?php
declare(strict_types=1);
/**
 * Narrenverein — template-parts/home/hero.php
 * Section 1: Fullscreen image hero + overlay + 2 CTAs.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$image_id = (int) get_option( 'narrenverein_hero_image_id', 0 );
$h1       = (string) get_option( 'narrenverein_hero_h1', '' );
$subline  = (string) get_option( 'narrenverein_hero_subline', '' );
$btn1_txt = (string) get_option( 'narrenverein_hero_btn1_text', 'Mitmachen' );
$btn1_url = (string) get_option( 'narrenverein_hero_btn1_url', '' );
$btn2_txt = (string) get_option( 'narrenverein_hero_btn2_text', 'Termine' );
$btn2_url = (string) get_option( 'narrenverein_hero_btn2_url', '' );
$opacity  = (float) get_option( 'narrenverein_hero_overlay_opacity', '0.62' );

if ( ! $btn1_url ) {
    $pg = get_page_by_path( 'mitmachen' );
    if ( $pg ) {
        $btn1_url = (string) get_permalink( $pg );
    }
}
if ( ! $btn2_url ) {
    // Only show the Termine button if at least one future event exists.
    $future_args = narrenverein_get_termine_teaser_query_args( 1 );
    $future_args['fields'] = 'ids';
    $future_check = new WP_Query( $future_args );
    if ( $future_check->have_posts() ) {
        $btn2_url = (string) get_post_type_archive_link( 'events' );
    }
    wp_reset_postdata();
}

$group_name = narrenverein_get_group_name();

// Fallback H1
if ( ! $h1 ) {
    $h1 = $group_name;
}

// Overlay rgba
$opacity  = max( 0, min( 1, $opacity ) );
$r        = 10; $g = 7; $b = 4;
$overlay_color = "rgba({$r},{$g},{$b},{$opacity})";
?>

<section class="nv-hero" aria-label="<?php esc_attr_e( 'Willkommen', 'narrenverein' ); ?>">

    <?php if ( $image_id ) : ?>
        <div class="nv-hero__bg">
            <?php echo wp_get_attachment_image( $image_id, 'nv-hero', false, [
                'loading' => 'eager',
                'fetchpriority' => 'high',
                'alt'     => '',
            ] ); ?>
        </div>
    <?php else : ?>
        <div class="nv-hero__bg" style="background: linear-gradient(135deg, #0F0C09 0%, #251E16 50%, #0F0C09 100%)"></div>
    <?php endif; ?>

    <div class="nv-hero__overlay" style="background:<?php echo esc_attr( $overlay_color ); ?>"></div>

    <div class="nv-hero__content">
        <span class="nv-hero__eyebrow"><?php echo esc_html( $group_name ); ?></span>
        <h1 class="nv-hero__h1 nv-hero-h1"><?php echo esc_html( $h1 ); ?></h1>
        <?php if ( $subline ) : ?>
            <p class="nv-hero__subline nv-hero-subline"><?php echo esc_html( $subline ); ?></p>
        <?php endif; ?>
        <div class="nv-hero__actions">
            <?php if ( $btn1_txt && $btn1_url ) : ?>
                <a href="<?php echo esc_url( $btn1_url ); ?>" class="btn btn--primary btn--lg nv-hero-btn1">
                    <?php echo esc_html( $btn1_txt ); ?>
                </a>
            <?php endif; ?>
            <?php if ( $btn2_txt && $btn2_url ) : ?>
                <a href="<?php echo esc_url( $btn2_url ); ?>" class="btn btn--outline-light btn--lg nv-hero-btn2">
                    <?php echo esc_html( $btn2_txt ); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="nv-hero__scroll" aria-hidden="true">
        <span><?php esc_html_e( 'Entdecken', 'narrenverein' ); ?></span>
    </div>

</section>
