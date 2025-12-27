<?php
if (!defined('ABSPATH')) { exit; }

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class Elementor_Dainguyen_Portfolio_Layout1 extends Widget_Base {
    public function get_name() { return 'dainguyen_portfolio_layout1'; }
    public function get_title() { return __('DaiNguyen Portfolio Layout 1', 'elementor-dainguyen'); }
    public function get_icon() { return 'eicon-gallery-grid'; }
    public function get_categories() { return ['dainguyen']; }

    protected function register_controls() {
        $this->start_controls_section('section_query', [ 'label' => __('Query', 'elementor-dainguyen') ]);
        $this->add_control('posts_per_page', [ 'label' => __('Posts Per Page', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 9 ]);
        $this->add_control('taxonomy', [ 'label' => __('Taxonomy', 'elementor-dainguyen'), 'type' => Controls_Manager::SELECT, 'default' => taxonomy_exists('project_category') ? 'project_category' : 'category', 'options' => [ 'project_category' => __('Project Categories', 'elementor-dainguyen'), 'category' => __('Categories', 'elementor-dainguyen') ] ]);
        $this->add_control('terms', [ 'label' => __('Include Terms (IDs, comma)', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'placeholder' => '' ]);
        $this->add_control('show_pagination', [ 'label' => __('Show Pagination', 'elementor-dainguyen'), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ]);
        $this->end_controls_section();

        $this->start_controls_section('section_shapes', [ 'label' => __('Shapes', 'elementor-dainguyen') ]);
        $this->add_control('shape_right_top', [ 'label' => __('Right Top Shape', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/service-shape-1.png' ] ]);
        $this->add_control('shape_left_bottom', [ 'label' => __('Left Bottom Shape', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/team-shep3.png' ] ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $ppp = !empty($s['posts_per_page']) ? (int) $s['posts_per_page'] : 9;
        $tax = !empty($s['taxonomy']) ? $s['taxonomy'] : (taxonomy_exists('project_category') ? 'project_category' : 'category');
        $term_ids = array_filter(array_map('absint', explode(',', (string)($s['terms'] ?? ''))));
        $paged = max(1, get_query_var('paged') ? get_query_var('paged') : get_query_var('page'));

        $args = [
            'post_type' => taxonomy_exists('project_category') ? 'project' : 'post',
            'post_status' => 'publish',
            'posts_per_page' => $ppp,
            'paged' => $paged,
        ];
        if ($term_ids) {
            $args['tax_query'] = [[
                'taxonomy' => $tax,
                'field'    => 'term_id',
                'terms'    => $term_ids,
            ]];
        }
        $q = new \WP_Query($args);

        $delays = ['0.25s','0.45s','0.75s'];
        $i = 0;

        echo '<section class="portfolio-layout1 space">';
        echo '  <div class="container">';
        echo '    <div class="row gx-20 gy-3">';

        if ($q->have_posts()) {
            while ($q->have_posts()) { $q->the_post();
                $img = get_the_post_thumbnail_url(get_the_ID(), 'large');
                $url = get_permalink();
                $title = get_the_title();
                $terms = get_the_terms(get_the_ID(), $tax);
                $subtitle = (!is_wp_error($terms) && !empty($terms)) ? $terms[0]->name : '';
                $delay = $delays[$i % count($delays)];
                $i++;

                echo '      <div class="col-lg-4 col-md-6 col-sm-6 wow animate__fadeInUp" data-wow-delay="' . esc_attr($delay) . '">';
                echo '        <div class="portfolio-style1">';
                echo '          <div class="portfolio-img">';
                if ($img) echo '            <img src="' . esc_url($img) . '" alt="' . esc_attr($title) . '">';
                echo '            <span class="icon icon-btn"><a href="' . esc_url($url) . '"><i class="fa-solid fa-arrow-up"></i></a></span>';
                echo '          </div>';
                echo '          <div class="portfolio-content">';
                if ($subtitle) echo '            <p class="portfolio-subtitle">' . esc_html($subtitle) . '</p>';
                echo '            <h2 class="portfolio-title"><a href="' . esc_url($url) . '">' . esc_html($title) . '</a></h2>';
                echo '          </div>';
                echo '        </div>';
                echo '      </div>';
            }
            wp_reset_postdata();
        }

        echo '    </div>';

        if (!empty($s['show_pagination'])) {
            $big = 999999999;
            $links = paginate_links([
                'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
                'format'    => '?paged=%#%',
                'current'   => max(1, $paged),
                'total'     => max(1, (int) $q->max_num_pages),
                'type'      => 'array',
                'prev_text' => '<i class="fas fa-chevron-double-left"></i>',
                'next_text' => '<i class="fas fa-chevron-double-right"></i>',
            ]);
            if (!empty($links) && is_array($links)) {
                echo '    <div class="vs-pagination wow animate__fadeInUp" data-wow-delay="0.65s">';
                echo '      <ul>';
                foreach ($links as $l) {
                    // Convert anchor to li structure with active class
                    $active = strpos($l, 'current') !== false ? ' class="active"' : '';
                    echo '        <li' . $active . '>' . $l . '</li>';
                }
                echo '      </ul>';
                echo '    </div>';
            }
        }

        echo '  </div>';

        if (!empty($s['shape_right_top']['url'])) echo '  <span class="shape-mockup" style="right: 0; top: 0px;"><img src="' . esc_url($s['shape_right_top']['url']) . '" alt="team element"></span>';
        if (!empty($s['shape_left_bottom']['url'])) echo '  <span class="shape-mockup z-index-n1" style="left: 0; bottom: 0px;"><img src="' . esc_url($s['shape_left_bottom']['url']) . '" alt="team element"></span>';
        echo '</section>';
    }
}

