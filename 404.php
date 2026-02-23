<?php
declare(strict_types=1);
/**
 * Narrenverein — 404.php
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="main-content" class="site-main">
    <div class="nv-404">
        <span class="nv-404__number">404</span>
        <h1 class="nv-404__title"><?php esc_html_e( 'Seite nicht gefunden', 'narrenverein' ); ?></h1>
        <p class="nv-404__text">
            <?php esc_html_e( 'Die gewünschte Seite konnte leider nicht gefunden werden. Vielleicht hilft ein Blick auf unsere Startseite.', 'narrenverein' ); ?>
        </p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
            <?php esc_html_e( 'Zur Startseite', 'narrenverein' ); ?>
        </a>
    </div>
</main>

<?php get_footer();
