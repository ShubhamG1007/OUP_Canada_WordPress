<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title><?php bloginfo('name'); ?></title>
  <?php wp_head(); ?>
</head>
<body>


  <header class="site-banner">
  <div class="banner-wrapper">
    <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/images/oup_banner.jpg" alt="Banner"></a>
    <a href="#"><img class="logout-sticker" src="<?php echo get_template_directory_uri(); ?>/images/Logout sticker.png" alt="Logout"></a>
  </div>
</header>



  <div class="container">
  <nav class="site-nav">
  <ul>
    <li <?php if (is_page('Home')) echo 'class="active"'; ?>><a href="<?php echo site_url('/Home'); ?>">HOME</a></li>
    <li <?php if (is_page('part-1')) echo 'class="active"'; ?>><a href="<?php echo site_url('/part-1'); ?>">PART 1 (CH. 1-4)</a></li>
    <li <?php if (is_page('part-2')) echo 'class="active"'; ?>><a href="<?php echo site_url('/part-2'); ?>">PART 2 (CH. 5-8)</a></li>
    <li <?php if (is_page('part-3')) echo 'class="active"'; ?>><a href="<?php echo site_url('/part-3'); ?>">PART 3 (CH. 9-12)</a></li>
  </ul>
  </nav>
  </div>
  
</body>
