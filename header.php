<?php
declare(strict_types=1);
/**
 * Narrenverein — header.php
 * <head>, skip-link, site-header, primary navigation.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php bloginfo( 'description' ); ?>">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main-content">
    <?php esc_html_e( 'Zum Hauptinhalt springen', 'narrenverein' ); ?>
</a>

<header class="site-header" role="banner">
    <div class="container site-header__inner">

        <div class="site-header__brand">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php endif; ?>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-header__title-link" rel="home">
                <span class="site-header__title"><?php echo esc_html( narrenverein_get_group_name() ); ?></span>
                <?php
                $tagline = (string) get_option( 'narrenverein_group_tagline', '' );
                if ( $tagline ) : ?>
                    <span class="site-header__tagline"><?php echo esc_html( $tagline ); ?></span>
                <?php endif; ?>
            </a>
        </div>

        <nav class="site-nav" id="site-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Hauptnavigation', 'narrenverein' ); ?>">
            <button
                class="site-nav__toggle"
                id="menu-toggle"
                aria-controls="primary-menu"
                aria-expanded="false"
                aria-label="<?php esc_attr_e( 'Menü öffnen', 'narrenverein' ); ?>"
            >
                <span class="site-nav__toggle-bar"></span>
                <span class="site-nav__toggle-bar"></span>
                <span class="site-nav__toggle-bar"></span>
            </button>

            <?php
            wp_nav_menu( [
                'theme_location' => 'primary',
                'menu_id'        => 'primary-menu',
                'menu_class'     => 'site-nav__list',
                'container'      => false,
                'fallback_cb'    => 'narrenverein_nav_fallback',
            ] );
            ?>
        </nav>

    </div>
</header>
