<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header class="farmaish-header">
  <div class="farmaish-left">
    <i class="fas fa-bars hamburger-icon" onclick="toggleSidebar()"></i>
    <div class="farmaish-logo">
      <a href="<?php echo home_url(); ?>">
        <img src="<?php echo get_template_directory_uri(); ?>/images/logo.png" alt="Logo">
      </a>
    </div>
  </div>
</header>
