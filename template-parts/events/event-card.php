<?php
declare(strict_types=1);
/**
 * Narrenverein — template-parts/events/event-card.php
 * Reusable event card: big date, title, location, button.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$event_date = get_post_meta( get_the_ID(), 'narrenverein_event_date', true );
$time       = get_post_meta( get_the_ID(), 'narrenverein_event_time', true );
$time_end   = get_post_meta( get_the_ID(), 'narrenverein_event_time_end', true );
$location   = get_post_meta( get_the_ID(), 'narrenverein_event_location', true );
$loc_url    = get_post_meta( get_the_ID(), 'narrenverein_event_location_url', true );
$cancelled  = (bool) get_post_meta( get_the_ID(), 'narrenverein_event_cancelled', true );

$date_parts = $event_date ? narrenverein_format_event_date( $event_date ) : [];

$event_types = get_the_terms( get_the_ID(), 'event_type' );
$type_name   = ( $event_types && ! is_wp_error( $event_types ) ) ? $event_types[0]->name : '';
?>

<article class="nv-event-card<?php echo $cancelled ? ' nv-event-card--cancelled' : ''; ?>" id="post-<?php the_ID(); ?>">

    <?php if ( ! empty( $date_parts ) ) : ?>
        <div class="nv-event-card__date" aria-label="<?php echo esc_attr( $event_date ); ?>">
            <span class="nv-event-card__day"><?php echo esc_html( $date_parts['day'] ); ?></span>
            <span class="nv-event-card__month"><?php echo esc_html( $date_parts['month'] ); ?></span>
            <span class="nv-event-card__year"><?php echo esc_html( $date_parts['year'] ); ?></span>
        </div>
    <?php endif; ?>

    <div class="nv-event-card__body">

        <?php if ( $type_name ) : ?>
            <p class="nv-event-card__type"><?php echo esc_html( $type_name ); ?></p>
        <?php endif; ?>

        <h3 class="nv-event-card__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <div class="nv-event-card__meta">
            <?php if ( $time ) : ?>
                <span>
                    <?php echo esc_html( $time ); ?>
                    <?php if ( $time_end ) : ?>– <?php echo esc_html( $time_end ); ?><?php endif; ?>
                    <?php esc_html_e( 'Uhr', 'narrenverein' ); ?>
                </span>
            <?php endif; ?>
            <?php if ( $location ) : ?>
                <span class="nv-event-card__meta-location" title="<?php echo esc_attr( $location ); ?>">
                    <?php if ( $loc_url ) : ?>
                        <a href="<?php echo esc_url( $loc_url ); ?>" target="_blank" rel="noopener noreferrer">
                            <?php echo esc_html( $location ); ?>
                        </a>
                    <?php else : ?>
                        <?php echo esc_html( $location ); ?>
                    <?php endif; ?>
                </span>
            <?php endif; ?>
        </div>

        <?php if ( $cancelled ) : ?>
            <span class="nv-event-card__cancelled-badge">
                <?php esc_html_e( 'Abgesagt', 'narrenverein' ); ?>
            </span>
        <?php else : ?>
            <a href="<?php the_permalink(); ?>" class="btn btn--outline btn--sm">
                <?php esc_html_e( 'Details', 'narrenverein' ); ?>
            </a>
        <?php endif; ?>

    </div>

</article>
