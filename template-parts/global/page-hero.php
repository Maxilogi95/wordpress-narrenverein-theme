<?php
declare(strict_types=1);
/**
 * Narrenverein — template-parts/global/page-hero.php
 * Reusable page header with title and optional background image.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$title    = get_the_title();
$eyebrow  = get_post_meta( get_the_ID(), '_nv_eyebrow', true );
$image_id = (int) get_post_thumbnail_id();

$has_image = $image_id > 0;
?>

<div class="nv-page-hero<?php echo $has_image ? ' nv-page-hero--with-image' : ''; ?>">

    <?php if ( $has_image ) : ?>
        <div class="nv-page-hero__bg">
            <?php echo wp_get_attachment_image( $image_id, 'nv-section', false, [ 'loading' => 'eager', 'alt' => '' ] ); ?>
        </div>
        <div class="nv-page-hero__overlay"></div>
    <?php endif; ?>

    <div class="container nv-page-hero__content">
        <?php if ( $eyebrow ) : ?>
            <span class="nv-page-hero__eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
        <?php endif; ?>
        <h1 class="nv-page-hero__title"><?php echo esc_html( $title ); ?></h1>
    </div>

</div>
