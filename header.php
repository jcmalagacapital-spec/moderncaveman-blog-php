<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php wp_title('|', true, 'right'); ?></title>
  <meta name="description" content="<?php bloginfo('description'); ?>">
  
  <!-- WordPress head -->
  <?php wp_head(); ?>
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
  <div class="logo">
    <a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
  </div>
  
  <nav class="main-nav">
    <ul>
      <li><a href="<?php echo esc_url(home_url('/masculinity/')); ?>">MASCULINITY</a></li>
      <li><a href="<?php echo esc_url(home_url('/faith/')); ?>">FAITH</a></li>
      <li><a href="<?php echo esc_url(home_url('/performance/')); ?>">PERFORMANCE</a></li>
      <?php if (is_user_logged_in() && current_user_can('edit_posts')) : ?>
        <li><a href="<?php echo esc_url(admin_url()); ?>" class="admin-link">ADMIN</a></li>
      <?php endif; ?>
    </ul>
  </nav>
  
  <button class="mobile-menu-btn" aria-label="Toggle mobile menu">☰</button>
</header>
