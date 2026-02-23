<?php
declare(strict_types=1);
/**
 * Narrenverein — template-parts/home/termine-teaser.php
 * Section 3: Next 3–5 upcoming events from CPT.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$args   = narrenverein_get_termine_teaser_query_args();
$events = new WP_Query( $args );

if ( ! $events->have_posts() ) {
    return;
}

$termine_url = get_post_type_archive_link( 'events' );
?>

<section class="nv-section">
    <div class="container">

        <div class="nv-section__header">
            <span class="nv-section__eyebrow"><?php esc_html_e( 'Kalender', 'narrenverein' ); ?></span>
            <h2 class="nv-section__title"><?php esc_html_e( 'Nächste Termine', 'narrenverein' ); ?></h2>
            <span class="nv-divider"></span>
        </div>

        <div class="nv-termine-teaser">
            <?php while ( $events->have_posts() ) : $events->the_post(); ?>
                <?php get_template_part( 'template-parts/events/event-card' ); ?>
            <?php endwhile; ?>
        </div>

        <?php if ( $termine_url ) : ?>
            <div class="nv-text-center" style="margin-top:2rem">
                <a href="<?php echo esc_url( $termine_url ); ?>" class="btn btn--outline">
                    <?php esc_html_e( 'Alle Termine ansehen', 'narrenverein' ); ?>
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php wp_reset_postdata();
