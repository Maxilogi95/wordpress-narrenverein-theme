<?php
declare(strict_types=1);
/**
 * Narrenverein — footer.php
 * Social links, footer navigation, copyright.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$group_name   = narrenverein_get_group_name();
$address      = (string) get_option( 'narrenverein_address', '' );
$email        = (string) get_option( 'narrenverein_email', '' );
$phone        = (string) get_option( 'narrenverein_phone', '' );
$instagram    = (string) get_option( 'narrenverein_instagram_url', '' );
$facebook     = (string) get_option( 'narrenverein_facebook_url', '' );
$youtube      = (string) get_option( 'narrenverein_youtube_url', '' );
$copyright    = (string) get_option( 'narrenverein_footer_copyright', '' );
$footer_tag   = (string) get_option( 'narrenverein_footer_tagline', '' );
?>

<footer class="site-footer" role="contentinfo">
    <div class="container">
        <div class="site-footer__inner">

            <div class="site-footer__brand">
                <p class="site-footer__name"><?php echo esc_html( $group_name ); ?></p>
                <?php if ( $footer_tag ) : ?>
                    <p class="site-footer__tagline"><?php echo esc_html( $footer_tag ); ?></p>
                <?php endif; ?>
                <?php if ( $address ) : ?>
                    <p class="site-footer__address"><?php echo wp_kses_post( $address ); ?></p>
                <?php endif; ?>

                <?php if ( $instagram || $facebook || $youtube ) : ?>
                    <div class="site-footer__social">
                        <?php if ( $instagram ) : ?>
                            <a href="<?php echo esc_url( $instagram ); ?>"
                               class="site-footer__social-link"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Instagram">
                                IG
                            </a>
                        <?php endif; ?>
                        <?php if ( $facebook ) : ?>
                            <a href="<?php echo esc_url( $facebook ); ?>"
                               class="site-footer__social-link"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Facebook">
                                FB
                            </a>
                        <?php endif; ?>
                        <?php if ( $youtube ) : ?>
                            <a href="<?php echo esc_url( $youtube ); ?>"
                               class="site-footer__social-link"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="YouTube">
                                YT
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Footer-Navigation', 'narrenverein' ); ?>">
                <p class="site-footer__nav-title"><?php esc_html_e( 'Navigation', 'narrenverein' ); ?></p>
                <?php
                wp_nav_menu( [
                    'theme_location' => 'footer',
                    'menu_class'     => 'site-footer__list',
                    'container'      => false,
                    'depth'          => 1,
                    'fallback_cb'    => 'narrenverein_footer_nav_fallback',
                ] );
                ?>
            </nav>

            <div class="site-footer__contact">
                <p class="site-footer__nav-title"><?php esc_html_e( 'Kontakt', 'narrenverein' ); ?></p>
                <?php if ( $email ) : ?>
                    <div class="site-footer__contact-item">
                        <span class="site-footer__contact-item-label"><?php esc_html_e( 'E-Mail', 'narrenverein' ); ?></span>
                        <a href="mailto:<?php echo esc_attr( $email ); ?>">
                            <?php echo esc_html( $email ); ?>
                        </a>
                    </div>
                <?php endif; ?>
                <?php if ( $phone ) : ?>
                    <div class="site-footer__contact-item">
                        <span class="site-footer__contact-item-label"><?php esc_html_e( 'Telefon', 'narrenverein' ); ?></span>
                        <a href="tel:<?php echo esc_attr( narrenverein_phone_link() ); ?>">
                            <?php echo esc_html( $phone ); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="site-footer__bottom">
                <p class="site-footer__copy">
                    &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
                    <span class="site-footer__copyright-text">
                        <?php echo esc_html( $copyright ?: $group_name ); ?>
                    </span>
                </p>
                <?php
                $footer_credit = (string) get_option( 'narrenverein_footer_credit', __( 'Schwäbisch-alemannische Fasnet', 'narrenverein' ) );
                if ( $footer_credit ) : ?>
                    <p class="site-footer__copy"><?php echo esc_html( $footer_credit ); ?></p>
                <?php endif; ?>
            </div>

        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
