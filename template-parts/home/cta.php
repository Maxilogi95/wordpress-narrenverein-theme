<?php
declare(strict_types=1);
/**
 * Narrenverein — template-parts/home/cta.php
 * Section 6: Mitmachen / Teil werden CTA.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$group_name    = narrenverein_get_group_name();
$mitmachen_url = '';
$mitmachen_pg  = get_page_by_path( 'mitmachen' );
if ( $mitmachen_pg ) {
    $mitmachen_url = get_permalink( $mitmachen_pg );
}

$kontakt_url = '';
$kontakt_pg  = get_page_by_path( 'kontakt' );
if ( $kontakt_pg ) {
    $kontakt_url = get_permalink( $kontakt_pg );
}
?>

<section class="nv-cta" aria-label="<?php esc_attr_e( 'Jetzt mitmachen', 'narrenverein' ); ?>">
    <div class="container">
        <span class="nv-section__eyebrow"><?php esc_html_e( 'Teil der Gemeinschaft werden', 'narrenverein' ); ?></span>
        <h2 class="nv-cta__title">
            <?php
            printf(
                /* translators: %s: group name */
                esc_html__( 'Werde Teil der %s', 'narrenverein' ),
                esc_html( $group_name )
            );
            ?>
        </h2>
        <span class="nv-divider"></span>
        <p class="nv-cta__text">
            <?php esc_html_e( 'Du liebst Fasnet und möchtest aktiv dabei sein? Wir freuen uns über jedes neue Mitglied, das unsere Gemeinschaft und unser Brauchtum mitgestaltet.', 'narrenverein' ); ?>
        </p>
        <div class="nv-cta__actions">
            <?php if ( $mitmachen_url ) : ?>
                <a href="<?php echo esc_url( $mitmachen_url ); ?>" class="btn btn--primary btn--lg">
                    <?php esc_html_e( 'Jetzt mitmachen', 'narrenverein' ); ?>
                </a>
            <?php endif; ?>
            <?php if ( $kontakt_url ) : ?>
                <a href="<?php echo esc_url( $kontakt_url ); ?>" class="btn btn--outline btn--lg">
                    <?php esc_html_e( 'Kontakt aufnehmen', 'narrenverein' ); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>
