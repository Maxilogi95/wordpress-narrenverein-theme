<?php
declare(strict_types=1);
/**
 * Narrenverein — single-events.php
 * Single event view.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
the_post();

$event_date  = get_post_meta( get_the_ID(), 'narrenverein_event_date', true );
$time        = get_post_meta( get_the_ID(), 'narrenverein_event_time', true );
$time_end    = get_post_meta( get_the_ID(), 'narrenverein_event_time_end', true );
$location    = get_post_meta( get_the_ID(), 'narrenverein_event_location', true );
$loc_url     = get_post_meta( get_the_ID(), 'narrenverein_event_location_url', true );
$cancelled   = (bool) get_post_meta( get_the_ID(), 'narrenverein_event_cancelled', true );

$date_parts  = $event_date ? narrenverein_format_event_date( $event_date ) : [];
$event_types = get_the_terms( get_the_ID(), 'event_type' );
$type_name   = ( $event_types && ! is_wp_error( $event_types ) ) ? $event_types[0]->name : '';
?>

<main id="main-content" class="site-main">

    <div class="nv-page-hero">
        <div class="container nv-page-hero__content">
            <?php if ( $type_name ) : ?>
                <span class="nv-page-hero__eyebrow"><?php echo esc_html( $type_name ); ?></span>
            <?php endif; ?>
            <h1 class="nv-page-hero__title"><?php the_title(); ?></h1>
        </div>
    </div>

    <div class="nv-section">
        <div class="container container--narrow">

            <?php if ( $cancelled ) : ?>
                <div class="nv-form-notice nv-form-notice--error" style="margin-bottom:2rem">
                    <?php esc_html_e( 'Diese Veranstaltung wurde abgesagt.', 'narrenverein' ); ?>
                </div>
            <?php endif; ?>

            <?php if ( ! empty( $date_parts ) || $time || $location ) : ?>
                <div class="nv-single-event__meta-grid">
                    <?php if ( ! empty( $date_parts ) ) : ?>
                        <div class="nv-meta-item">
                            <span class="nv-meta-item__label"><?php esc_html_e( 'Datum', 'narrenverein' ); ?></span>
                            <span class="nv-meta-item__value">
                                <?php echo esc_html( $date_parts['day'] . '. ' . $date_parts['month'] . ' ' . $date_parts['year'] ); ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    <?php if ( $time ) : ?>
                        <div class="nv-meta-item">
                            <span class="nv-meta-item__label"><?php esc_html_e( 'Uhrzeit', 'narrenverein' ); ?></span>
                            <span class="nv-meta-item__value">
                                <?php echo esc_html( $time ); ?>
                                <?php if ( $time_end ) : ?> – <?php echo esc_html( $time_end ); ?><?php endif; ?>
                                <?php esc_html_e( 'Uhr', 'narrenverein' ); ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    <?php if ( $location ) : ?>
                        <div class="nv-meta-item">
                            <span class="nv-meta-item__label"><?php esc_html_e( 'Ort', 'narrenverein' ); ?></span>
                            <span class="nv-meta-item__value">
                                <?php if ( $loc_url ) : ?>
                                    <a href="<?php echo esc_url( $loc_url ); ?>" target="_blank" rel="noopener noreferrer">
                                        <?php echo esc_html( $location ); ?>
                                    </a>
                                <?php else : ?>
                                    <?php echo esc_html( $location ); ?>
                                <?php endif; ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ( get_the_content() ) : ?>
                <div class="nv-richtext" style="margin-top:2rem">
                    <?php the_content(); ?>
                </div>
            <?php endif; ?>

            <div style="margin-top:2rem">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'events' ) ); ?>" class="btn btn--outline btn--sm">
                    &larr; <?php esc_html_e( 'Alle Termine', 'narrenverein' ); ?>
                </a>
            </div>

        </div>
    </div>

</main>

<?php get_footer();
