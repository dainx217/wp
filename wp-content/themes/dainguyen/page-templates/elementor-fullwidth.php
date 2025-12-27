<?php
/*
Template Name: Elementor Full Width
Description: Minimal template for Elementor pages using theme header/footer and global assets.
*/
if (!defined('ABSPATH')) { exit; }

get_header();
?>

<div id="primary" class="elementor-page">
  <?php
    while (have_posts()) : the_post();
      the_content();
    endwhile;
  ?>
</div>

<?php get_footer();

