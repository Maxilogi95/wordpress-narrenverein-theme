<?php
declare(strict_types=1);
/**
 * Narrenverein — template-parts/events/event-filter.php
 * Year + event-type filter form.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$current_year      = (int) gmdate( 'Y' );
$selected_year     = absint( $_GET['nv_year'] ?? 0 );
$selected_type     = sanitize_key( $_GET['event-type'] ?? '' );
$archive_url       = get_post_type_archive_link( 'events' ) ?: home_url( '/termine/' );

// Build year range: current year +/- 2
$years = range( $current_year - 1, $current_year + 2 );

$event_types = get_terms( [
    'taxonomy'   => 'event_type',
    'hide_empty' => false,
] );
?>

<form class="nv-event-filter" method="get" action="<?php echo esc_url( $archive_url ); ?>">

    <div class="nv-event-filter__group">
        <label class="nv-event-filter__label" for="nv-filter-year">
            <?php esc_html_e( 'Jahr', 'narrenverein' ); ?>
        </label>
        <select id="nv-filter-year" name="nv_year" class="nv-event-filter__select">
            <option value=""><?php esc_html_e( 'Alle Jahre', 'narrenverein' ); ?></option>
            <?php foreach ( $years as $year ) : ?>
                <option value="<?php echo esc_attr( $year ); ?>" <?php selected( $selected_year, $year ); ?>>
                    <?php echo esc_html( $year ); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <?php if ( ! is_wp_error( $event_types ) && ! empty( $event_types ) ) : ?>
        <div class="nv-event-filter__group">
            <label class="nv-event-filter__label" for="nv-filter-type">
                <?php esc_html_e( 'Art', 'narrenverein' ); ?>
            </label>
            <select id="nv-filter-type" name="event-type" class="nv-event-filter__select">
                <option value=""><?php esc_html_e( 'Alle Arten', 'narrenverein' ); ?></option>
                <?php foreach ( $event_types as $term ) : ?>
                    <option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $selected_type, $term->slug ); ?>>
                        <?php echo esc_html( $term->name ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>

    <button type="submit" class="btn btn--primary btn--sm">
        <?php esc_html_e( 'Filtern', 'narrenverein' ); ?>
    </button>

    <?php if ( $selected_year || $selected_type ) : ?>
        <a href="<?php echo esc_url( $archive_url ); ?>" class="btn btn--outline btn--sm">
            <?php esc_html_e( 'Zurücksetzen', 'narrenverein' ); ?>
        </a>
    <?php endif; ?>

</form>
