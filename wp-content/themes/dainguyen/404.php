<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<section class="error-wrapper space text-center">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-8">
        <div class="error-content wow animate__fadeInUp" data-wow-delay="0.25s">
          <div class="error-img mb-4">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/default/error-img.svg'); ?>" alt="404">
          </div>
          <h1 class="sec-title mb-3"><?php esc_html_e('Oops! Page Not Found', 'dainguyen'); ?></h1>
          <p class="mb-4"><?php esc_html_e('The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'dainguyen'); ?></p>

          <div class="error-actions d-flex justify-content-center gap-3 flex-wrap">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="vs-btn2"><?php esc_html_e('Back To Home', 'dainguyen'); ?> <i class="far fa-long-arrow-right"></i></a>
            <form role="search" method="get" action="<?php echo esc_url( home_url('/') ); ?>" class="search-form d-inline-flex align-items-center">
              <label class="visually-hidden" for="error-search-input"><?php esc_html_e('Search for:', 'dainguyen'); ?></label>
              <input id="error-search-input" type="search" name="s" class="border-theme me-2" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e('Type keywords…', 'dainguyen'); ?>" />
              <button type="submit" class="vs-btn" aria-label="Submit search"><i class="fal fa-search"></i></button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <span class="shape-mockup" style="right: 0; top: 0px;"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/shapes/service-shape-1.png'); ?>" alt="shape"></span>
  <span class="shape-mockup z-index-n1" style="left: 0; bottom: 0px;"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/shapes/team-shep3.png'); ?>" alt="shape"></span>
</section>

<?php get_footer(); ?>

