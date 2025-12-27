<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<section class="vs-blog-wrapper space">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-9 pe-4">
        <h1 class="mb-4"><?php printf(esc_html__('Kết quả tìm kiếm cho: %s', 'dainguyen'), '<span>' . esc_html(get_search_query()) . '</span>'); ?></h1>
        <div class="row gx-4 gy-4">
          <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <div class="col-md-6">
              <div class="vs-blog blog-single wow animate__fadeInUp wow-animated">
                <div class="blog-img">
                  <a href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()) { echo get_the_post_thumbnail(get_the_ID(), 'large'); } ?>
                  </a>
                </div>
                <div class="blog-content">
                  <div class="blog-inner-author">
                    <span><?php echo esc_html__('Written by:', 'dainguyen'); ?> <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"><?php the_author(); ?></a></span>
                    <a href="<?php the_permalink(); ?>" class="blog-date"><i class="fa-regular fa-calendar-days"></i><?php echo esc_html(get_the_date()); ?></a>
                  </div>
                  <h2 class="blog-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                  <p class="blog-text"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ?: get_the_content('') ), 30 ) ); ?></p>
                  <div class="blog-bottom pt-2">
                    <a href="<?php the_permalink(); ?>" class="vs-btn2"><?php echo esc_html__('Read more', 'dainguyen'); ?> <i class="far fa-long-arrow-right"></i></a>
                  </div>
                </div>
              </div>
            </div>
          <?php endwhile; else: ?>
            <div class="col-12"><p><?php esc_html_e('No results found.', 'dainguyen'); ?></p></div>
          <?php endif; ?>
        </div>

        <?php
        $big = 999999999;
        $links = paginate_links([
          'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
          'format'    => '?paged=%#%',
          'current'   => max(1, get_query_var('paged') ?: 1),
          'total'     => max(1, (int) $wp_query->max_num_pages),
          'type'      => 'array',
          'prev_text' => '<i class="fal fa-long-arrow-left"></i>',
          'next_text' => '<i class="fal fa-long-arrow-right"></i>',
        ]);
        if (!empty($links) && is_array($links)) {
          echo '<div class="vs-pagination">';
          echo '<ul>';
          foreach ($links as $l) {
            $active = strpos($l, 'current') !== false ? ' class="active"' : '';
            echo '<li' . $active . '>' . $l . '</li>';
          }
          echo '</ul>';
          echo '</div>';
        }
        ?>
      </div>
      <div class="col-lg-3">
        <aside class="sidebar-area">
          <?php if (is_active_sidebar('sidebar-blog')) { dynamic_sidebar('sidebar-blog'); } ?>
        </aside>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>

