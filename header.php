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
        <h1 class="site-title text-gradient">The Brogram</h1>
        <p class="site-subtitle"><strong>The 30 Simple Workouts Program</strong></p>
    <?php else : ?>
        <p><?php bloginfo('name'); ?></p>
    <?php endif; ?>
</header>