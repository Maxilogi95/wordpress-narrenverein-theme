<?php
declare(strict_types=1);
/**
 * Narrenverein — front-page.php
 * Startseite: 6 Sections.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="main-content" class="site-main">

    <?php get_template_part( 'template-parts/home/hero' ); ?>

    <?php get_template_part( 'template-parts/home/kurzvorstellung' ); ?>

    <?php get_template_part( 'template-parts/home/termine-teaser' ); ?>

    <?php get_template_part( 'template-parts/home/haes-highlight' ); ?>

    <?php get_template_part( 'template-parts/home/impressionen' ); ?>

    <?php get_template_part( 'template-parts/home/cta' ); ?>

</main>

<?php get_footer();
