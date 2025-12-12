<?php

/**
 * The Header for our theme
 *
 * Displays all of the <head> section and everything up till <div id="main">
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title><?php wp_title('|', true, 'right'); ?></title>
  <meta name="theme-color" content="black">
  <!-- STYLE CSS LINKS -->
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <!-- <div id="prelodaer"></div> -->

  <!-- HEADER START HERE -->
  <header class="header">
    <div class="container">
      <div class="header-wrapper">
        <div class="logo">
          <a href="<?php echo home_url(); ?>"><img src="<?php echo header_image(); ?>" alt=""></a>
        </div>
        <div class="nav-links-wrapper">
          <span class="toggle-menu"><i class="fa-sharp fa-solid fa-bars-sort"></i></span>
          <div class="nav_and_mail">
            <nav class="nav_sec">
              <?php
              wp_nav_menu(array(
                'theme_location' => 'header-menu',
              ));
              ?>
              <!-- <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Services</a>
                  <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Services</a>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Blogs</a></li>
                  </ul>
                </li>
                <li>
                  <a href="#">Products & Solutions</a>
                  <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Services</a>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Blogs</a></li>
                  </ul>
                </li>
                <li><a href="#">Careers</a></li>
                <li><a href="#">Blogs</a></li>
              </ul> -->
            </nav>
          </div>
        </div>
        <div class="header-btn cmn-btn">
          <a href="<?php echo get_field('header_button_link', 2); ?>"><?php echo get_field('header_button_text', 2); ?><i class="fa-solid fa-arrow-right-long"></i></a>
        </div>
      </div>
    </div>
  </header>
  <!-- HEADER END HERE -->