<?php
if (!defined('ABSPATH')) { exit; }
?>

<footer class="footer-wrapper footer-layout1">
  <div class="widget-area position-relative" data-bg-src="<?php echo esc_attr( get_template_directory_uri() . '/assets/img/bg/footer-bg-1-1.jpg'); ?>">
    <div class="container">
      <div class="row g-4 justify-content-xl-center">
        <div class="col-xl-4 col-md-6">
          <div class="widget footer-widget">
            <?php if (is_active_sidebar('footer-1')) { dynamic_sidebar('footer-1'); } else { ?>
              <div class="vs-widget-about">
                <div class="footer-logo">
                  <a href="<?php echo esc_url(home_url('/')); ?>">
                    <?php if (function_exists('the_custom_logo') && has_custom_logo()) { the_custom_logo(); } else { ?>
                      <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/logo.svg'); ?>" alt="logo">
                    <?php } ?>
                  </a>
                </div>
                <p class="footer-text"><?php echo esc_html( get_bloginfo('description') ); ?></p>
                <div class="contact-box">
                  <span class="icon"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/icon/call-icon.svg'); ?>" alt="icon"></span>
                  <div class="contact-content">
                    <?php
                      $f_phone_display = get_theme_mod('helpline_phone', '+88(0) 1237 6421');
                      $f_phone_tel = preg_replace('/\D+/', '', $f_phone_display);
                      $f_phone_href = $f_phone_tel ? '+'.$f_phone_tel : '+012325621563';
                    ?>
                    <h6 class="contact-title"><a href="<?php echo esc_url('tel:' . $f_phone_href); ?>"><?php echo esc_html($f_phone_display); ?></a></h6>
                    <p class="contact-text"><?php echo esc_html__('call 24/7', 'dainguyen'); ?></p>
                  </div>
                </div>
                <div class="social-style1">
                  <span class="social-title"><?php echo esc_html__('Follow On :', 'dainguyen'); ?></span>
                  <div class="social-icon">
                    <?php
                    // Quick defaults; replace with Social widget if used
                    $socials = [
                      'facebook' => '#',
                      'linkedin' => '#',
                      'instagram' => '#',
                    ];
                    foreach ($socials as $key => $url) {
                      $icon = $key === 'linkedin' ? 'fab fa-linkedin-in' : 'fab fa-' . $key;
                      echo '<a href="' . esc_url($url) . '"><i class="' . esc_attr($icon) . '"></i></a>';
                    }
                    ?>
                  </div>
                </div>
              </div>
            <?php } ?>
          </div>
        </div>

        <div class="col-xl-5 col-md-6 ">
          <div class="widget widget_categories footer-widget">
            <h3 class="widget_title"><?php esc_html_e('Useful Links', 'dainguyen'); ?></h3>
            <?php
              if (has_nav_menu('footer')) {
                wp_nav_menu([
                  'theme_location' => 'footer',
                  'container'      => false,
                  'menu_class'     => '',
                  'items_wrap'     => '<ul>%3$s</ul>',
                  'depth'          => 1,
                ]);
              } elseif (is_active_sidebar('footer-2')) {
                dynamic_sidebar('footer-2');
              } else {
                echo '<ul>';
                wp_list_pages(['title_li' => '']);
                echo '</ul>';
              }
            ?>
          </div>
        </div>

        <div class="col-xl-3 col-md-6">
          <div class="widget footer-widget">
            <?php if (is_active_sidebar('footer-3')) { dynamic_sidebar('footer-3'); } else { ?>
              <h3 class="widget_title"><?php esc_html_e('Instagram', 'dainguyen'); ?></h3>
              <div class="sidebar-gallery">
                <?php
                  $gbase = get_template_directory_uri() . '/assets/img/gallery';
                  foreach (['gallery-img-1-1.jpg','gallery-img-1-2.jpg','gallery-img-1-3.jpg','gallery-img-1-4.jpg','gallery-img-1-5.jpg','gallery-img-1-6.jpg'] as $img) {
                    echo '<div class="gallery-thumb">'
                       . '<img src="' . esc_url($gbase . '/' . $img) . '" alt="Gallery Image" class="w-100">'
                       . '<a href="' . esc_url($gbase . '/' . $img) . '" class="popup-image gal-btn"><i class="far fa-search-plus"></i></a>'
                       . '</div>';
                  }
                ?>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
    <div class="common-line shape-mockup d-none d-xxl-block" style="top: -7px;">
      <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/shapes/line-shep.png'); ?>" alt="shapes">
    </div>
  </div>
  <div class="copyright-wrap">
    <div class="container">
      <div class="row justify-content-xl-between justify-content-center align-items-center">
        <div class="col-auto">
          <div class="copyright-text">
            <?php if (is_active_sidebar('footer-bottom')) { dynamic_sidebar('footer-bottom'); } else { ?>
              <p class="mb-0" style="color:#fff;">&copy; 2025 mbs <?php esc_html_e('All rights reserved.', 'dainguyen'); ?></p>
            <?php } ?>
          </div>
        </div>
        <div class="col-auto">
          <div class="copyright-img">
            <a href="#"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/default/payment-img.svg'); ?>" alt="payment img"></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Scroll To Top -->
<button class="back-to-top" id="backToTop" aria-label="Back to Top">
        <span class="progress-circle">
                <svg viewBox="0 0 100 100">
                    <circle class="bg" cx="50" cy="50" r="40"></circle>
                    <circle class="progress" cx="50" cy="50" r="40"></circle>
                </svg>
                <span class="progress-percentage" id="progressPercentage">0%</span>
        </span>
    </button>
<?php wp_footer(); ?>
</body>
</html>
