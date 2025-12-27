<?php
if (!defined('ABSPATH')) { exit; }
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Mobile Menu Wrapper -->
<div class="vs-menu-wrapper" aria-hidden="true">
  <div class="vs-menu-area text-center">
    <button class="vs-menu-toggle" aria-label="Close Menu"><i class="fal fa-times" aria-hidden="true"></i></button>
    <div class="mobile-logo">
      <?php
        $home_url = esc_url(home_url('/'));
        if (function_exists('the_custom_logo') && has_custom_logo()) {
            $logo_id = get_theme_mod('custom_logo');
            if ($logo_id) {
                $mobile_logo = wp_get_attachment_image($logo_id, 'full', false, [
                    'class'   => 'custom-logo',
                    'width'   => 98,
                    'style'   => 'max-width:98px;height:auto;',
                    'loading' => 'lazy',
                ]);
                if ($mobile_logo) {
                    echo '<a href="' . $home_url . '" class="custom-logo-link" rel="home">' . $mobile_logo . '</a>';
                }
            }
        } else {
            echo '<a href="' . $home_url . '" rel="home"><span class="site-title">' . esc_html(get_bloginfo('name')) . '</span></a>';
        }
      ?>
    </div>
    <div class="vs-mobile-menu" role="navigation" aria-label="Mobile Menu">
      <?php
        wp_nav_menu([
          'theme_location' => 'primary',
          'container'      => false,
          'menu_class'     => '',
          'fallback_cb'    => 'wp_page_menu',
          'depth'          => 2,
        ]);
      ?>
    </div>
  </div>
  <div class="vs-menu-overlay vs-menu-toggle" aria-hidden="true"></div>
  <!-- clicking overlay also closes menu -->
</div>
<div class="popup-search-box">
  <button class="searchClose" aria-label="Close search"><i class="fal fa-times"></i></button>
  <form role="search" method="get" action="<?php echo esc_url( home_url('/') ); ?>" class="search-form">
    <label class="visually-hidden" for="popup-search-input"><?php esc_html_e('Search for:', 'dainguyen'); ?></label>
    <input id="popup-search-input" type="search" name="s" class="border-theme" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e('Bạn đang tìm kiếm cái gì?', 'dainguyen'); ?>" />
    <button type="submit" aria-label="Submit search"><i class="fal fa-search"></i></button>
  </form>
</div>
<header class="vs-header header-layout1">
  <div class="header-top">
    <div class="main-container2">
      <div class="row justify-content-md-between justify-content-center align-items-center">
        <div class="col-auto d-md-block d-none">
          <div class="header-links">
            <ul>
              <?php
                $header_email = get_theme_mod('header_email', 'info@example.com');
                $email_href   = is_email($header_email) ? 'mailto:' . antispambot($header_email) : '#';
                $header_hours = get_theme_mod('header_hours', __('Tuesday - Saturday 8:00 Am - 5:00 Pm', 'dainguyen'));
              ?>
              <li><i class="far fa-envelope"></i><a href="<?php echo esc_url($email_href); ?>"><?php echo esc_html($header_email); ?></a></li>
              <li class="d-lg-inline d-none"><i class="far fa-clock"></i><?php echo esc_html($header_hours); ?></li>
            </ul>
          </div>
        </div>
        <div class="col-auto">
          <div class="social-style1">
            <?php $social_title = get_theme_mod('header_social_title', __('Follow Us On :', 'dainguyen')); ?>
            <span class="social-title"><?php echo esc_html($social_title); ?></span>
            <div class="social-icon">
              <?php
                $fb  = get_theme_mod('social_facebook', '#');
                $li  = get_theme_mod('social_linkedin', '#');
                $ig  = get_theme_mod('social_instagram', '#');
              ?>
              <a href="<?php echo esc_url($fb); ?>" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
              <a href="<?php echo esc_url($li); ?>" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
              <a href="<?php echo esc_url($ig); ?>" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="sticky-wrapper">
    <div class="sticky-active">
      <div class="menu-area">
        <div class="main-container2">
          <div class="row align-items-center justify-content-between">
            <div class="col-auto">
              <div class="header-logo">
                <?php
                  $home_url = esc_url(home_url('/'));
                  if (function_exists('the_custom_logo') && has_custom_logo()) {
                      $logo_id = get_theme_mod('custom_logo');
                      if ($logo_id) {
                          $header_logo = wp_get_attachment_image($logo_id, 'full', false, [
                              'class'   => 'custom-logo',
                              'width'   => 98,
                              'style'   => 'max-width:98px;height:auto;',
                              'loading' => 'lazy',
                          ]);
                          if ($header_logo) {
                              echo '<a href="' . $home_url . '" class="custom-logo-link" rel="home">' . $header_logo . '</a>';
                          }
                      }
                  } else {
                      echo '<a href="' . $home_url . '" rel="home"><span class="site-title">' . esc_html(get_bloginfo('name')) . '</span></a>';
                  }
                ?>
              </div>
            </div>
            <div class="col text-end text-lg-start">
              <nav class="main-menu menu-style1 d-none d-lg-block" aria-label="Primary Menu">
                <?php
                  wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'menu',
                    'fallback_cb'    => 'wp_page_menu',
                    'depth'          => 2,
                  ]);
                ?>
              </nav>
              <button class="vs-menu-toggle d-inline-block d-lg-none" aria-label="Menu">
                <i class="fal fa-bars"></i>
              </button>
            </div>
            <div class="col-auto d-lg-block d-none">
              <div class="header-inner">
                <div class="header-icons">
                  <button class="searchBoxTggler" aria-label="Search"><i class="fal fa-search"></i></button>
                  <?php
                    $phone_display = get_theme_mod('helpline_phone', '+88(0) 1237 6421');
                    $phone_tel = preg_replace('/\D+/', '', $phone_display);
                    $phone_href = $phone_tel ? '+'.$phone_tel : '+012325621563';
                  ?>
                  <a class="icon-btn" href="<?php echo esc_url('tel:' . $phone_href); ?>"><i class="fa-solid fa-phone"></i></a>
                </div>
                <div class="contact-content">
                  <p class="contact-text"><?php echo esc_html(get_theme_mod('helpline_label', 'Call Helpline')); ?></p>
                  <h6 class="contact-title"><a href="<?php echo esc_url('tel:' . $phone_href); ?>"><?php echo esc_html($phone_display); ?></a></h6>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>
<?php if (function_exists('dainguyen_maybe_output_breadcrumb')) { dainguyen_maybe_output_breadcrumb(); } ?>
