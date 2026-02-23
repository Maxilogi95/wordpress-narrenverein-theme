<?php
declare(strict_types=1);
/**
 * Narrenverein — index.php
 * Ultimate fallback template.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="main-content" class="site-main">
    <div class="container">
        <div style="padding: 4rem 0;">
            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <h1><?php the_title(); ?></h1>
                        <div class="nv-richtext"><?php the_content(); ?></div>
                    </article>
                <?php endwhile; ?>
            <?php else : ?>
                <p><?php esc_html_e( 'Kein Inhalt gefunden.', 'narrenverein' ); ?></p>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php get_footer();
