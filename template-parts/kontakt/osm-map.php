<?php
declare(strict_types=1);
/**
 * Narrenverein — template-parts/kontakt/osm-map.php
 * OpenStreetMap embed behind a one-click consent overlay.
 * Consent stored in localStorage; map auto-loads on subsequent visits.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$embed_url = narrenverein_osm_embed_url();
?>

<div class="nv-osm-map">
    <div class="nv-osm-consent" id="osm-consent" aria-live="polite">
        <div class="nv-osm-consent__inner">
            <p class="nv-osm-consent__text">
                <?php esc_html_e( 'Die interaktive Karte wird von OpenStreetMap bereitgestellt. Beim Laden werden keine personenbezogenen Daten an OpenStreetMap übertragen.', 'narrenverein' ); ?>
            </p>
            <button type="button" id="osm-accept-btn" class="btn btn--primary">
                <?php esc_html_e( 'Karte anzeigen', 'narrenverein' ); ?>
            </button>
        </div>
    </div>
    <iframe
        class="nv-osm-map__iframe nv-osm-map__iframe--hidden"
        id="osm-iframe"
        title="<?php esc_attr_e( 'Standort auf OpenStreetMap', 'narrenverein' ); ?>"
        data-src="<?php echo esc_url( $embed_url ); ?>"
        width="100%"
        height="450"
        style="border:0"
        allowfullscreen
        loading="lazy"
    ></iframe>
    <p class="nv-osm-attribution">
        <small>
            <?php esc_html_e( 'Kartendaten:', 'narrenverein' ); ?>
            <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">
                &copy; OpenStreetMap-Mitwirkende
            </a>
        </small>
    </p>
</div>
