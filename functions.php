<?php
/**
 * Liftz theme functions
 */

/**
 * Add body class for Brogram page (used for scoped CSS)
 */
add_filter('body_class', function ($classes) {
    if (is_page('brogram')) {
        $classes[] = 'brogram-page';
    }
    return $classes;
});

/**
 * Enqueue Brogram styles only on the Brogram page
 */
add_action('wp_enqueue_scripts', function () {
    if (is_page('brogram')) {
        wp_enqueue_style(
            'liftz-brogram',
            get_template_directory_uri() . '/brogram.css',
            [],
            filemtime(get_template_directory() . '/brogram.css')
        );
    }
});