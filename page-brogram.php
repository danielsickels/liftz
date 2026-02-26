<?php
get_header();

$workout_index = isset($_GET['workout']) ? (int) $_GET['workout'] : null;
$show_workout = ($workout_index !== null && $workout_index >= 0 && $workout_index <= 29);
?>

<main id="brogram-main" class="brogram-main <?php echo $show_workout ? 'brogram-main--workout' : 'brogram-main--grid'; ?>" role="main">
    <?php if ($show_workout) : ?>
        <?php
        set_query_var('workout_index', $workout_index);
        get_template_part('template-parts/brogram', 'workout');
        ?>
    <?php else : ?>
        <?php echo do_shortcode('[brogram_grid]'); ?>
    <?php endif; ?>
</main>

<?php get_footer(); ?>