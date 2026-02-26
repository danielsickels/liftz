<?php
/**
 * Liftz theme functions
 */

require get_template_directory() . '/inc/workout-data.php';

/**
 * Add body class for Brogram page (used for scoped CSS)
 */
add_filter('body_class', function ($classes) {
    if (is_page(['brogram', 'brogram-intro'])) {
        $classes[] = 'brogram-page';
    }
    return $classes;
});

/**
 * Shortcode: [brogram_intro]
 * Outputs the Brogram hero/intro content (benefits, rules, training plan).
 *
 * @param array $atts Shortcode attributes (unused).
 * @return string HTML output.
 */
add_shortcode('brogram_intro', function ($atts) {
    ob_start();
    get_template_part('template-parts/brogram', 'intro');
    return ob_get_clean();
});

/**
 * Shortcode: [brogram_grid]
 * Placeholder for the 30-workout grid.
 *
 * @param array $atts Shortcode attributes (unused).
 * @return string HTML output.
 */
add_shortcode('brogram_grid', function ($atts) {
    return '<p class="brogram-grid-placeholder">Workout Grid coming soon!</p>';
});

/**
 * Enqueue Brogram styles only on the Brogram page
 */
add_action('wp_enqueue_scripts', function () {
    if (is_page(['brogram', 'brogram-intro'])) {
        wp_enqueue_style(
            'liftz-brogram',
            get_template_directory_uri() . '/brogram.css',
            [],
            filemtime(get_template_directory() . '/brogram.css')
        );
    }
});