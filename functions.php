<?php
/**
 * Liftz theme functions
 */

require get_template_directory() . '/inc/workout-data.php';

/**
 * Start session for Brogram progress (Phase 5 will add user meta for logged-in users)
 */
add_action('init', function () {
    if (!session_id() && !headers_sent()) {
        session_start();
    }
}, 1);

/**
 * Handle Brogram form submission (Save & Exit / Complete)
 */
add_action('template_redirect', function () {
    if (!is_page('brogram') || $_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['brogram_nonce']) || empty($_POST['brogram_action'])) {
        return;
    }

    $workout_index = isset($_GET['workout']) ? (int) $_GET['workout'] : -1;
    if ($workout_index < 0 || $workout_index > 29) {
        wp_safe_redirect(get_permalink());
        exit;
    }

    if (!wp_verify_nonce($_POST['brogram_nonce'], 'brogram_save_' . $workout_index)) {
        wp_safe_redirect(get_permalink());
        exit;
    }

    $weights = [];
    if (!empty($_POST['weights']) && is_array($_POST['weights'])) {
        foreach ($_POST['weights'] as $name => $val) {
            $weights[sanitize_text_field($name)] = sanitize_text_field($val);
        }
    }

    if (!isset($_SESSION['brogram'])) {
        $_SESSION['brogram'] = [];
    }
    $_SESSION['brogram'][$workout_index] = [
        'weights' => $weights,
        'isComplete' => ($_POST['brogram_action'] === 'complete'),
    ];

    wp_safe_redirect(get_permalink());
    exit;
});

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
    ob_start();
    get_template_part('template-parts/brogram', 'grid');
    return ob_get_clean();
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
        wp_enqueue_style(
            'font-awesome',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css',
            [],
            '6.7.2'
        );
    }
});