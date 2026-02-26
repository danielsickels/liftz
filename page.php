<?php
/**
 * Default page template
 * Displays page content (including shortcodes) for any page without a custom template.
 *
 * @package Liftz
 */
get_header();
?>

<main class="<?php echo is_page(['brogram', 'brogram-intro']) ? 'brogram-main' : 'site-main'; ?>">
    <?php
    while (have_posts()) :
        the_post();
        the_content();
    endwhile;
    ?>
</main>

<?php get_footer(); ?>
