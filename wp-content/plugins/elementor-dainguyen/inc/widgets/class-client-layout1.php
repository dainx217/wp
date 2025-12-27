<?php
if (!defined('ABSPATH')) { exit; }

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Elementor_Dainguyen_Client_Layout1 extends Widget_Base {
    public function get_name() { return 'dainguyen_client_layout1'; }
    public function get_title() { return __('DaiNguyen Client Layout 1', 'elementor-dainguyen'); }
    public function get_icon() { return 'eicon-play'; }
    public function get_categories() { return ['dainguyen']; }

    protected function register_controls() {
        $this->start_controls_section('section_top', [ 'label' => __('Top Area', 'elementor-dainguyen') ]);
        $this->add_control('bg_image', [ 'label' => __('Background Image', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/bg/client-bg1.jpg' ] ]);
        $this->add_control('video_bg', [ 'label' => __('Video BG Image', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/bg/video-bg1.png' ] ]);
        $this->add_control('video_url', [ 'label' => __('Video URL', 'elementor-dainguyen'), 'type' => Controls_Manager::URL, 'default' => [ 'url' => 'https://www.youtube.com/watch?v=moYayPRgaY0' ] ]);
        $this->add_control('top_title', [ 'label' => __('Top Title', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Most Trusted service' ]);
        $this->add_control('top_button_text', [ 'label' => __('Button Text', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'discover more' ]);
        $this->add_control('top_button_url', [ 'label' => __('Button URL', 'elementor-dainguyen'), 'type' => Controls_Manager::URL, 'default' => [ 'url' => home_url('/about') ] ]);
        $this->end_controls_section();

        $this->start_controls_section('section_left', [ 'label' => __('Left Column', 'elementor-dainguyen') ]);
        $this->add_control('left_subtitle', [ 'label' => __('Subtitle', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'ABOUT CLEANING' ]);
        $this->add_control('left_title_before', [ 'label' => __('Title Before', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Excellent' ]);
        $this->add_control('left_title_highlight', [ 'label' => __('Title Highlight', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Service' ]);
        $this->add_control('left_title_after', [ 'label' => __('Title After', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'cleaning' ]);
        $this->add_control('left_author_img', [ 'label' => __('Author Image', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/cleaning/cleaning-tumb-1.png' ] ]);
        $this->add_control('left_metric_number', [ 'label' => __('Metric Number', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => '57+' ]);
        $this->add_control('left_metric_label', [ 'label' => __('Metric Label', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Members' ]);
        $this->add_control('left_shape', [ 'label' => __('Left Shape', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/cleaning-shapes-1.png' ] ]);
        $this->end_controls_section();

        $this->start_controls_section('section_brands', [ 'label' => __('Brands', 'elementor-dainguyen') ]);
        $rep = new Repeater();
        $rep->add_control('brand_img', [ 'label' => __('Brand Image', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/brand/brand-1.png' ] ]);
        $rep->add_control('delay', [ 'label' => __('WOW Delay', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => '0.25s' ]);
        $this->add_control('brands', [ 'label' => __('Brand Items', 'elementor-dainguyen'), 'type' => Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => [
            [ 'brand_img' => [ 'url' => get_template_directory_uri() . '/assets/img/brand/brand-1.png' ], 'delay' => '0.25s' ],
            [ 'brand_img' => [ 'url' => get_template_directory_uri() . '/assets/img/brand/brand-2.png' ], 'delay' => '0.35s' ],
            [ 'brand_img' => [ 'url' => get_template_directory_uri() . '/assets/img/brand/brand-3.png' ], 'delay' => '0.45s' ],
            [ 'brand_img' => [ 'url' => get_template_directory_uri() . '/assets/img/brand/brand-4.png' ], 'delay' => '0.65s' ],
            [ 'brand_img' => [ 'url' => get_template_directory_uri() . '/assets/img/brand/brand-5.png' ], 'delay' => '0.75s' ],
            [ 'brand_img' => [ 'url' => get_template_directory_uri() . '/assets/img/brand/brand-1.png' ], 'delay' => '0.85s' ],
        ]]);
        $this->add_control('line_shape', [ 'label' => __('Bottom Line Shape', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/line-shep.png' ] ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        echo '<section class="vs-client__layout1 space-bottom" data-bg-src="' . esc_url($s['bg_image']['url'] ?? '') . '">';
        echo '  <div class="container">';
        echo '    <div class="video-style1 background-image" data-bg-src="' . esc_url($s['video_bg']['url'] ?? '') . '">';
        echo '      <div class="row justify-content-center">';
        echo '        <div class="video-area text-center">';
        if (!empty($s['video_url']['url'])) echo '          <a href="' . esc_url($s['video_url']['url']) . '" class="play-btn popup-video"><i class="fas fa-play"></i></a>';
        echo '        </div>';
        echo '        <div class="col-xl-6">';
        echo '          <div class="title-area text-center wow animate__fadeInUp title-anime animation-style2" data-wow-delay="0.3s">';
        if (!empty($s['top_title'])) echo '            <h2 class="sec-title title-anime__title">' . esc_html($s['top_title']) . '</h2>';
        if (!empty($s['top_button_text']) && !empty($s['top_button_url']['url'])) echo '            <a class="vs-btn2" href="' . esc_url($s['top_button_url']['url']) . '">' . esc_html($s['top_button_text']) . ' <i class="far fa-long-arrow-right"></i></a>';
        echo '          </div>';
        echo '        </div>';
        echo '      </div>';
        echo '    </div>';
        echo '  </div>';

        echo '  <div class="container">';
        echo '    <div class="row g-5">';
        echo '      <div class="col-xl-5 position-relative wow animate__fadeInUp">';
        echo '        <div class="title-area title-anime animation-style5">';
        if (!empty($s['left_subtitle'])) echo '          <span class="sec-subtitle left-shape justify-content-center title-anime__title">' . esc_html($s['left_subtitle']) . '</span>';
        echo '          <h2 class="sec-title text-white title-anime__title">' . esc_html($s['left_title_before']) . ' <span class="title-highlight">' . esc_html($s['left_title_highlight']) . '</span> ' . esc_html($s['left_title_after']) . '</h2>';
        echo '        </div>';
        echo '        <div class="vs-client__inner">';
        echo '          <div class="author-img">';
        if (!empty($s['left_author_img']['url'])) echo '            <img src="' . esc_url($s['left_author_img']['url']) . '" alt="cleaning tumb">';
        echo '          </div>';
        echo '          <div class="vs-client__content">';
        if (!empty($s['left_metric_number'])) echo '            <span class="vs-client__subtitle">' . esc_html($s['left_metric_number']) . '</span>';
        if (!empty($s['left_metric_label'])) echo '            <p class="vs-client__text">' . esc_html($s['left_metric_label']) . '</p>';
        echo '          </div>';
        echo '        </div>';
        if (!empty($s['left_shape']['url'])) echo '        <span class="shape-mockup vs-slider-shape-1  d-xl-block d-none" style="right: 35px; top: -35px;" ><img src="' . esc_url($s['left_shape']['url']) . '" alt="counter element"></span>';
        echo '      </div>';

        echo '      <div class="col-xl-7">';
        echo '        <div class="row gx-3 gy-3">';
        if (!empty($s['brands']) && is_array($s['brands'])) {
            foreach ($s['brands'] as $b) {
                $delay = $b['delay'] ?? '0.25s';
                $img = !empty($b['brand_img']['url']) ? $b['brand_img']['url'] : '';
                echo '          <div class="col-xl-4 col-6 col-md-4 wow animate__fadeInUp" data-wow-delay="' . esc_attr($delay) . '">';
                echo '            <div class="vs-client__brand">';
                if ($img) echo '              <img src="' . esc_url($img) . '" alt="Brand Images">';
                echo '            </div>';
                echo '          </div>';
            }
        }
        echo '        </div>';
        echo '      </div>';
        echo '    </div>';
        echo '  </div>';
        if (!empty($s['line_shape']['url'])) echo '  <div class="common-line shape-mockup d-none d-xxl-block" style="top: -7px;"><img src="' . esc_url($s['line_shape']['url']) . '" alt="shapes"></div>';
        echo '</section>';
    }
}

