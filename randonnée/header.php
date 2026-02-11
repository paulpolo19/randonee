<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php wp_title(); ?></title>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header">
  <div class="container header-inner">
    <a class="logo" href="<?php echo esc_url(home_url('/index.php')); ?>">Outdoor</a>
    <nav class="nav">
      <a href="<?php echo esc_url(home_url('/randonnee/')); ?>">Randonnées</a>
    </nav>
  </div>
</header>
