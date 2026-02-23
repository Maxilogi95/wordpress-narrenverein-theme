<?php
declare(strict_types=1);
/**
 * Narrenverein — page.php
 * Generic page fallback.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
the_post();
?>

<main id="main-content" class="site-main">

    <?php get_template_part( 'template-parts/global/page-hero' ); ?>

    <div class="nv-section">
        <div class="container container--narrow">
            <div class="nv-richtext">
                <?php the_content(); ?>
            </div>
        </div>
    </div>

</main>

<?php get_footer();
