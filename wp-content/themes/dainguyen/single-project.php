<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<section class="portfolio-Details space position-relative">
  <div class="container">
    <div class="portfolio-content pt-0">
      <div class="row gx-60 g-5">
        <div class="col-lg-4">
          <?php if (is_active_sidebar('sidebar-project')) : ?>
            <?php dynamic_sidebar('sidebar-project'); ?>
          <?php else: ?>
            <aside class="widget widget_categories style2">
              <h3 class="widget_title"><?php esc_html_e('all project', 'dainguyen'); ?></h3>
              <div class="widget_content"><p><?php esc_html_e('Add widgets to Project Sidebar in Appearance > Widgets.', 'dainguyen'); ?></p></div>
            </aside>
          <?php endif; ?>
        </div>
        <div class="col-lg-8">
          <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <?php if (has_post_thumbnail()) : ?>
              <div class="portfolio-img mb-40 wow animate__fadeInUp" data-wow-delay="0.20s">
                <?php
                  $thumb_id = get_post_thumbnail_id();
                  $orig_url = function_exists('wp_get_original_image_url') ? wp_get_original_image_url($thumb_id) : '';
                  $img_url  = $orig_url ? $orig_url : get_the_post_thumbnail_url(get_the_ID(), 'full');
                ?>
                <img class="w-100" src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
              </div>
            <?php endif; ?>

            <!-- <h2 class="portfolio-title h3 mb-20 wow animate__fadeInUp" data-wow-delay="0.25s"><?php the_title(); ?></h2> -->
            <div class="portfolio-text wow animate__fadeInUp" data-wow-delay="0.35s">
              <?php the_content(); ?>
            </div>

            <?php
              // Optional: show up to 2 attached images (excluding featured)
              $exclude = has_post_thumbnail() ? [ get_post_thumbnail_id() ] : [];
              $attachments = get_posts([
                'post_type'   => 'attachment',
                'numberposts' => 2,
                'post_status' => 'inherit',
                'post_parent' => get_the_ID(),
                'post_mime_type' => 'image',
                'exclude' => $exclude,
              ]);
              if ($attachments) :
            ?>
            <div class="row align-items-center mt-30">
              <?php foreach ($attachments as $att) : $img = wp_get_attachment_image_url($att->ID, 'large'); if (!$img) continue; ?>
                <div class="col-lg-6">
                  <div class="wow animate__fadeInUp wow-animated" data-wow-delay="0.65s">
                    <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr(get_the_title($att)); ?>">
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>

          <?php endwhile; endif; ?>
        </div>
      </div>
    </div>
  </div>
  <span class="shape-mockup" style="right: 0; bottom: 0px;"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/shapes/contact-sheap2.png'); ?>" alt="counter element"></span>
  <span class="shape-mockup z-index-n1" style="left: 0; bottom: 0px;"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/shapes/service-shape-3.png'); ?>" alt="counter element"></span>
</section>

<?php get_footer(); ?>

