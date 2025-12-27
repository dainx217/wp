<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<section class="vs-blog-wrapper space">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-9 pe-4">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
          <article id="post-<?php the_ID(); ?>" <?php post_class('vs-blog blog-single wow animate__fadeInUp wow-animated'); ?>>
            <div class="blog-img">
              <?php if (has_post_thumbnail()) : ?>
                <a href="<?php the_permalink(); ?>"><?php echo get_the_post_thumbnail(get_the_ID(), 'large'); ?></a>
              <?php endif; ?>
            </div>
            <div class="blog-content">
              <div class="blog-inner-author">
                <span><?php echo esc_html__('Written by:', 'dainguyen'); ?> <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"><?php the_author(); ?></a></span>
                <a href="<?php the_permalink(); ?>" class="blog-date"><i class="fa-regular fa-calendar-days"></i><?php echo esc_html(get_the_date()); ?></a>
              </div>
              <!-- <h1 class="blog-title"><?php the_title(); ?></h1> -->
              <div class="blog-text">
                <?php the_content(); ?>
              </div>
              <div class="blog-links d-flex justify-content-between align-items-center flex-wrap">
                <div class="tagcloud2 mb-2 mb-md-0">
                  <span><?php echo esc_html__('Tags:', 'dainguyen'); ?></span>
                  <?php
                    $tags = get_the_tags();
                    if ($tags) {
                      foreach ($tags as $t) {
                        echo '<a class="tag-cloud-link" href="' . esc_url(get_tag_link($t)) . '">' . esc_html($t->name) . '</a>';
                      }
                    }
                  ?>
                </div>
                <?php
                  $share_url   = rawurlencode(get_permalink());
                  $share_title = rawurlencode(get_the_title());
                  $fb_share = 'https://www.facebook.com/sharer/sharer.php?u=' . $share_url;
                  $tw_share = 'https://twitter.com/intent/tweet?url=' . $share_url . '&text=' . $share_title;
                  $li_share = 'https://www.linkedin.com/sharing/share-offsite/?url=' . $share_url;
                ?>
                <div class="d-inline-flex align-items-center">
                  <p href="#" class="link-btn mt-4 me-3"><?php echo esc_html__('share', 'dainguyen'); ?><i class="fas fa-share-alt"></i></p>
                  <div class="post-admin__social d-inline-flex align-items-center">
                    <a href="<?php echo esc_url($fb_share); ?>" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo esc_url($tw_share); ?>" target="_blank" rel="noopener" aria-label="Share on Twitter" class="ms-1"><i class="fab fa-twitter"></i></a>
                    <a href="<?php echo esc_url($li_share); ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn" class="ms-1"><i class="fab fa-linkedin-in"></i></a>
                  </div>
                </div>
              </div>
            </div>
          </article>

          <!-- Post Admin -->
          <div class="post-admin wow animate__fadeInUp" data-wow-delay="0.25s">
            <div class="post-img">
              <?php echo get_avatar(get_the_author_meta('ID'), 96, '', get_the_author(), [ 'class' => 'author-thumb' ]); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </div>
            <div class="post-content">
              <div class="post-header">
                <h4 class="post-header__heading">
                  <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>" class="text-inherit"><?php the_author(); ?></a>
                  <?php
                    $user = get_userdata(get_the_author_meta('ID'));
                    $roles = is_object($user) ? (array) ($user->roles ?? []) : [];
                    $role_label = !empty($roles) ? ucfirst(esc_html($roles[0])) : '';
                  ?>
                  <?php if ($role_label) : ?><span><?php echo esc_html($role_label); ?></span><?php endif; ?>
                </h4>
              </div>
              <p class="post-text"><?php echo esc_html(get_the_author_meta('description') ?: ''); ?></p>
              <div class="post-admin__social">
                <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="https://twitter.com" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                <a href="https://youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
              </div>
            </div>
          </div>

          <!-- Post Pagination -->
          <div class="post-pagination mb-30 wow animate__fadeInUp" data-wow-delay="0.25s">
            <div class="row justify-content-between align-items-center gy-4">
              <div class="col-6">
                <div class="post-pagi-box prev">
                  <?php
                  $prev_link = get_previous_post_link('%link', '<i class="far fa-arrow-left"></i> ' . esc_html__('Bài trước', 'dainguyen'));
                  if ($prev_link) {
                    echo str_replace('<a ', '<a class="post-pagi-control" ', $prev_link); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                  }
                  ?>
                </div>
              </div>
              <div class="col-6">
                <div class="post-pagi-box next text-end">
                  <?php
                  $next_link = get_next_post_link('%link', esc_html__('Bài sau', 'dainguyen') . ' <i class="far fa-arrow-right"></i>');
                  if ($next_link) {
                    echo str_replace('<a ', '<a class="post-pagi-control" ', $next_link); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                  }
                  ?>
                </div>
              </div>
            </div>
          </div>
          <!-- Post Pagination End -->

        <?php endwhile; endif; ?>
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
