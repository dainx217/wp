<?php
if (!defined('ABSPATH')) { exit; }

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class Elementor_Dainguyen_Blog_Layout1 extends Widget_Base {
    public function get_name() { return 'dainguyen_blog_layout1'; }
    public function get_title() { return __('DaiNguyen Blog Layout 1', 'elementor-dainguyen'); }
    public function get_icon() { return 'eicon-posts-ticker'; }
    public function get_categories() { return ['dainguyen']; }

    protected function register_controls() {
        $this->start_controls_section('section_heading', [ 'label' => __('Heading', 'elementor-dainguyen') ]);
        $this->add_control('bg_image', [ 'label' => __('Section BG Image', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/bg/blog-bg1.png' ] ]);
        $this->add_control('subtitle', [ 'label' => __('Subtitle', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'OUR UPDATE BLOG' ]);
        $this->add_control('title', [ 'label' => __('Title', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Updated Natest News' ]);
        $this->end_controls_section();

        $this->start_controls_section('section_query', [ 'label' => __('Query', 'elementor-dainguyen') ]);
        // Categories filter
        $cats = get_categories([ 'hide_empty' => false ]);
        $options = [];
        foreach ($cats as $c) { $options[$c->term_id] = $c->name; }
        $this->add_control('categories', [ 'label' => __('Categories', 'elementor-dainguyen'), 'type' => Controls_Manager::SELECT2, 'multiple' => true, 'options' => $options ]);
        $this->add_control('orderby', [ 'label' => __('Order By', 'elementor-dainguyen'), 'type' => Controls_Manager::SELECT, 'default' => 'date', 'options' => [ 'date'=>'date','title'=>'title','comment_count'=>'comment_count','rand'=>'rand' ] ]);
        $this->add_control('order', [ 'label' => __('Order', 'elementor-dainguyen'), 'type' => Controls_Manager::SELECT, 'default' => 'DESC', 'options' => [ 'DESC'=>'DESC','ASC'=>'ASC' ] ]);
        $this->add_control('date_format', [ 'label' => __('Date Format', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => get_option('date_format') ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $args = [ 'post_type' => 'post', 'posts_per_page' => 3, 'orderby' => $s['orderby'] ?? 'date', 'order' => $s['order'] ?? 'DESC' ];
        if (!empty($s['categories'])) {
            $args['category__in'] = array_map('intval', (array)$s['categories']);
        }
        $q = new \WP_Query($args);
        $posts = [];
        if ($q->have_posts()) { while ($q->have_posts()) { $q->the_post(); $posts[] = get_post(); } wp_reset_postdata(); }

        $date_format = !empty($s['date_format']) ? $s['date_format'] : get_option('date_format');
        echo '<section class="vs-blog__layout1 space" data-bg-src="' . esc_url($s['bg_image']['url'] ?? '') . '">';
        echo '  <div class="container">';
        echo '    <div class="row justify-content-center">';
        echo '      <div class="col-lg-6">';
        echo '        <div class="title-area text-center wow animate__fadeInUp title-anime animation-style5" data-wow-delay="0.25s">';
        if (!empty($s['subtitle'])) echo '          <span class="sec-subtitle justify-content-center title-anime__title">' . esc_html($s['subtitle']) . '</span>';
        if (!empty($s['title'])) echo '          <h2 class="sec-title title-anime__title">' . esc_html($s['title']) . '</h2>';
        echo '        </div>';
        echo '      </div>';
        echo '    </div>';

        echo '    <div class="row align-items-center">';

        // Left big post
        if (!empty($posts)) {
            $p = $posts[0];
            $img = get_the_post_thumbnail_url($p->ID, 'large');
            $perma = get_permalink($p->ID);
            $cats = get_the_category($p->ID);
            $cat = !empty($cats) ? $cats[0] : null;
            $cat_link = $cat ? get_category_link($cat) : '#';
            $cat_name = $cat ? $cat->name : '';
            $date = get_the_date($date_format, $p->ID);
            $comments = get_comments_number($p->ID);
            echo '      <div class="col-xl-6 wow animate__fadeInUp" data-wow-delay="0.35s">';
            echo '        <div class="vs-blog__style1  mb-0">';
            echo '          <div class="blog-img">';
            if ($img) echo '            <a href="' . esc_url($perma) . '"><img src="' . esc_url($img) . '" alt="Blog Image"></a>';
            if ($cat_name) echo '            <a href="' . esc_url($cat_link) . '" class="blog-cate">' . esc_html($cat_name) . '</a>';
            echo '          </div>';
            echo '          <div class="blog-content">';
            echo '            <div class="blog-inner-author">';
            echo '              <a href="' . esc_url($perma) . '" class="blog-date"><i class="fa-regular fa-calendar-days"></i>' . esc_html($date) . '</a>';
            echo '              <a href="' . esc_url($perma) . '#comments" class="blog-date"><i class="far fa-comments"></i>' . esc_html($comments) . ' ' . esc_html__('Comments', 'elementor-dainguyen') . '</a>';
            echo '            </div>';
            echo '            <h2 class="blog-title"><a href="' . esc_url($perma) . '">' . esc_html(get_the_title($p)) . '</a></h2>';
            echo '            <div class="blog-btn">';
            echo '              <a class="link-btn" href="' . esc_url($perma) . '"><span class="icon"><i class="fa-solid fa-arrow-right"></i></span>' . esc_html__('Read More', 'elementor-dainguyen') . '</a>';
            echo '            </div>';
            echo '          </div>';
            echo '        </div>';
            echo '      </div>';
        }

        // Right two smaller posts
        echo '      <div class="col-xl-6 wow animate__fadeInUp" data-wow-delay="0.65s">';
        echo '        <div class="blog-box2">';
        for ($i=1; $i<=2; $i++) {
            if (!isset($posts[$i])) break;
            $p = $posts[$i];
            $img = get_the_post_thumbnail_url($p->ID, 'medium');
            $perma = get_permalink($p->ID);
            $cats = get_the_category($p->ID);
            $cat = !empty($cats) ? $cats[0] : null;
            $cat_link = $cat ? get_category_link($cat) : '#';
            $cat_name = $cat ? $cat->name : '';
            $date = get_the_date($date_format, $p->ID);
            $comments = get_comments_number($p->ID);
            $last = $i === 2 ? ' mb-0' : ' mb-25';
            echo '          <div class="vs-blog__style1 style2' . $last . '">';
            echo '            <div class="row gx-4 align-items-center">';
            echo '              <div class="col-xl-auto">';
            echo '                <div class="blog-img">';
            if ($img) echo '                  <a href="' . esc_url($perma) . '"><img src="' . esc_url($img) . '" alt="Blog Image"></a>';
            if ($cat_name) echo '                  <a href="' . esc_url($cat_link) . '" class="blog-cate">' . esc_html($cat_name) . '</a>';
            echo '                </div>';
            echo '              </div>';
            echo '              <div class="col">';
            echo '                <div class="blog-content">';
            echo '                  <div class="blog-inner-author">';
            echo '                    <a href="' . esc_url($perma) . '" class="blog-date"><i class="fa-regular fa-calendar-days"></i>' . esc_html($date) . '</a>';
            echo '                    <a href="' . esc_url($perma) . '#comments" class="blog-date"><i class="far fa-comments"></i>' . esc_html($comments) . ' ' . esc_html__('Comments', 'elementor-dainguyen') . '</a>';
            echo '                  </div>';
            echo '                  <h2 class="blog-title"><a href="' . esc_url($perma) . '">' . esc_html(get_the_title($p)) . '</a></h2>';
            echo '                  <div class="blog-btn">';
            echo '                    <a class="link-btn" href="' . esc_url($perma) . '"><span class="icon"><i class="fa-solid fa-arrow-right"></i></span>' . esc_html__('Read More', 'elementor-dainguyen') . '</a>';
            echo '                  </div>';
            echo '                </div>';
            echo '              </div>';
            echo '            </div>';
            echo '          </div>';
        }
        echo '        </div>';
        echo '      </div>';

        echo '    </div>';
        echo '  </div>';
        echo '</section>';
    }
}

