<?php
/**
 * Liftz theme functions
 */

require get_template_directory() . '/inc/workout-data.php';
require get_template_directory() . '/inc/brogram-helpers.php';

/**
 * Disable SSL verification for loopback requests (127.0.0.1).
 * Prevents "publishing failed" when WordPress/Site Health tests self-connect.
 */
add_filter('https_local_ssl_verify', '__return_false');

/**
 * Ensure correct scheme when behind TLS-terminating proxy (Istio).
 * Wrong URLs break REST API communication and cause "publishing failed".
 */
add_filter('home_url', function ($url, $path, $orig_scheme, $blog_id) {
    if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https' && strpos($url, 'http://') === 0) {
        return 'https://' . substr($url, 7);
    }
    return $url;
}, 10, 4);
add_filter('site_url', function ($url, $path, $orig_scheme, $blog_id) {
    if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https' && strpos($url, 'http://') === 0) {
        return 'https://' . substr($url, 7);
    }
    return $url;
}, 10, 4);

/**
 * Start session for Brogram progress (guests only; logged-in users use user meta).
 * Only on Brogram pages to avoid blocking REST API and loopback requests (Site Health, block editor).
 */
add_action('wp', function () {
    if (!is_page(['brogram', 'brogram-intro'])) {
        return;
    }
    if (!session_id() && !headers_sent()) {
        session_start();
    }
});

/**
 * Close session after Brogram page renders (we're done reading).
 */
add_action('wp_footer', function () {
    if (is_page(['brogram', 'brogram-intro']) && session_id()) {
        session_write_close();
    }
}, 999);

/**
 * Before any outgoing HTTP request: close session (prevents loopback deadlock)
 * and rewrite loopback URL to 127.0.0.1 (pods often can't reach external hostname).
 *
 * Uses HTTP on port 8080 regardless of external scheme because:
 * - Istio terminates TLS; backend receives HTTP.
 * - HTTPS to 127.0.0.1:8443 can fail SSL verification (cert mismatch).
 * Bitnami WordPress container listens on 8080 (HTTP) and 8443 (HTTPS).
 */
add_filter('pre_http_request', function ($preempt, $args, $url) {
    static $in_loopback = false;
    if ($in_loopback) {
        return $preempt;
    }

    if (session_id()) {
        session_write_close();
    }

    $site_host = parse_url(home_url(), PHP_URL_HOST);
    $req_host = parse_url($url, PHP_URL_HOST);
    if ($site_host && $req_host && strtolower($site_host) === strtolower($req_host)) {
        $in_loopback = true;
        $parsed = parse_url($url);
        $path = $parsed['path'] ?? '/';
        $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';
        $new_url = 'http://127.0.0.1:8080' . $path . $query;
        $args['headers'] = array_merge($args['headers'] ?? [], ['Host' => $site_host]);
        $args['sslverify'] = false;
        $result = wp_remote_request($new_url, $args);
        $in_loopback = false;
        return $result;
    }

    return $preempt;
}, 0, 3);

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

    brogram_save_workout(
        $workout_index,
        $weights,
        $_POST['brogram_action'] === 'complete'
    );

    session_write_close();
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
        wp_enqueue_script(
            'liftz-brogram',
            get_template_directory_uri() . '/brogram.js',
            [],
            filemtime(get_template_directory() . '/brogram.js'),
            true
        );
    }
});