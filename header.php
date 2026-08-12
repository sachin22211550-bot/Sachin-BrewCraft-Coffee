<?php
if (!defined('ABSPATH')) { exit; }
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e('Skip to content','brewcraft-coffee'); ?></a>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('BrewCraft Coffee home','brewcraft-coffee'); ?>">
      <span class="brand-mark" aria-hidden="true">☕</span>
      <span>BrewCraft Coffee</span>
    </a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu" aria-label="<?php esc_attr_e('Open menu','brewcraft-coffee'); ?>">
      <span aria-hidden="true">☰</span>
    </button>
    <nav class="primary-nav" id="primary-menu" aria-label="<?php esc_attr_e('Primary navigation','brewcraft-coffee'); ?>">
      <?php
      wp_nav_menu(array(
        'theme_location'=>'primary',
        'container'=>false,
        'fallback_cb'=>'brewcraft_fallback_menu',
      ));
      ?>
    </nav>
  </div>
</header>
