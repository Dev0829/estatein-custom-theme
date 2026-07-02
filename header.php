<?php
/**
 * The header for our theme.
 */
?><!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/gh/kenwheeler/slick@1.8.1/slick/slick.css"/>
<!-- Add the slick-theme.css if you want default styling -->
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/gh/kenwheeler/slick@1.8.1/slick/slick-theme.css"/>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
  <div class="header-inner">
    <div class="site-branding">
      <a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
        <?php if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
          the_custom_logo();
        } else { ?>
          <div class="site-title"><?php bloginfo( 'name' ); ?></div>
        <?php } ?>
      </a>
      <div class="site-description"><?php bloginfo( 'description' ); ?></div>
    </div>


    <nav class="main-navigation" aria-label="Primary Menu">
      <?php
        wp_nav_menu( array(
          'theme_location' => 'primary',
          'container'      => false,
          'menu_class'     => 'primary-menu',
          'fallback_cb'    => false,
        ) );
      ?>
    </nav>
    <div class="site-branding">
      <a class="btn-secondary" href="#">Contact Us</a>
    </div>
  </div>
</header>
