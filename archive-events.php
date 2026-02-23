<?php
declare(strict_types=1);
/**
 * Narrenverein — archive-events.php
 * Termine archive with filter.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="main-content" class="site-main">

    <div class="nv-page-hero">
        <div class="container nv-page-hero__content">
            <span class="nv-page-hero__eyebrow"><?php esc_html_e( 'Kalender', 'narrenverein' ); ?></span>
            <h1 class="nv-page-hero__title"><?php esc_html_e( 'Termine', 'narrenverein' ); ?></h1>
        </div>
    </div>

    <div class="nv-section">
        <div class="container">

            <?php get_template_part( 'template-parts/events/event-filter' ); ?>

            <?php if ( have_posts() ) : ?>

                <div class="nv-events-list">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php get_template_part( 'template-parts/events/event-card' ); ?>
                    <?php endwhile; ?>
                </div>

                <div class="nv-pagination">
                    <?php
                    echo paginate_links( [
                        'type'      => 'plain',
                        'prev_text' => '&larr;',
                        'next_text' => '&rarr;',
                    ] );
                    ?>
                </div>

            <?php else : ?>
                <div class="nv-no-results">
                    <p><?php esc_html_e( 'Keine Termine gefunden.', 'narrenverein' ); ?></p>
                </div>
            <?php endif; ?>

        </div>
    </div>

</main>

<?php get_footer();
