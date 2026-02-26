<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <title><?php bloginfo('name'); ?></title>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
    <?php if (is_page(['brogram', 'brogram-intro'])) : ?>
        <div class="site-header__brand">
            <h1 class="site-title text-gradient">The Brogram</h1>
            <p class="site-subtitle"><strong>The 30 Simple Workouts Program</strong></p>
        </div>
        <nav class="brogram-nav" aria-label="Brogram navigation">
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('brogram-intro')) ?: home_url('/brogram-intro/')); ?>" class="brogram-nav__link<?php echo is_page('brogram-intro') ? ' brogram-nav__link--active' : ''; ?>">Intro</a>
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('brogram')) ?: home_url('/brogram/')); ?>" class="brogram-nav__link<?php echo is_page('brogram') ? ' brogram-nav__link--active' : ''; ?>">Brogram</a>
        </nav>
    <?php else : ?>
        <p><?php bloginfo('name'); ?></p>
    <?php endif; ?>
</header>