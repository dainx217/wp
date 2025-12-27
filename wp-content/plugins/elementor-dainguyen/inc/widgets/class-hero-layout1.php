<?php
if (!defined('ABSPATH')) { exit; }

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Elementor_Dainguyen_Hero_Layout1 extends Widget_Base {
    public function get_name() { return 'dainguyen_hero_layout1'; }
    public function get_title() { return __('DaiNguyen Hero Layout 1', 'elementor-dainguyen'); }
    public function get_icon() { return 'eicon-slider-push'; }
    public function get_categories() { return ['dainguyen']; }

    protected function register_controls() {
        $this->start_controls_section('section_content', [
            'label' => __('Content', 'elementor-dainguyen'),
        ]);

        $this->add_control('bg_image', [
            'label' => __('Background Image', 'elementor-dainguyen'),
            'type' => Controls_Manager::MEDIA,
            'default' => [ 'url' => get_template_directory_uri() . '/assets/img/bg/hero-bg-1.jpg' ],
        ]);

        $this->add_control('subtitle_icon', [
            'label' => __('Subtitle Icon', 'elementor-dainguyen'),
            'type' => Controls_Manager::MEDIA,
            'default' => [ 'url' => get_template_directory_uri() . '/assets/img/icon/satisfaction-icon.svg' ],
        ]);

        $this->add_control('subtitle_text', [
            'label' => __('Subtitle', 'elementor-dainguyen'),
            'type' => Controls_Manager::TEXT,
            'default' => '100% Satisfaction',
        ]);

        $this->add_control('title_text', [
            'label' => __('Title', 'elementor-dainguyen'),
            'type' => Controls_Manager::TEXT,
            'default' => 'cleaning Services',
        ]);

        $this->add_control('title_highlight', [
            'label' => __('Title Highlight', 'elementor-dainguyen'),
            'type' => Controls_Manager::TEXT,
            'default' => 'For',
        ]);

        $this->add_control('title_suffix', [
            'label' => __('Title Suffix', 'elementor-dainguyen'),
            'type' => Controls_Manager::TEXT,
            'default' => 'your city',
        ]);

        $this->add_control('button_text', [
            'label' => __('Button Text', 'elementor-dainguyen'),
            'type' => Controls_Manager::TEXT,
            'default' => 'Get Pricing',
        ]);

        $this->add_control('button_url', [
            'label' => __('Button URL', 'elementor-dainguyen'),
            'type' => Controls_Manager::URL,
            'default' => [ 'url' => home_url('/') ],
        ]);

        $rep = new Repeater();
        $rep->add_control('image', [
            'label' => __('Image', 'elementor-dainguyen'),
            'type' => Controls_Manager::MEDIA,
            'default' => [ 'url' => get_template_directory_uri() . '/assets/img/hero/hero-img-1-1.png' ],
        ]);
        $this->add_control('slides', [
            'label' => __('Hero Images', 'elementor-dainguyen'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $rep->get_controls(),
            'default' => [
                [ 'image' => [ 'url' => get_template_directory_uri() . '/assets/img/hero/hero-img-1-1.png' ]],
                [ 'image' => [ 'url' => get_template_directory_uri() . '/assets/img/hero/hero-img-1-2.png' ]],
            ],
        ]);

        $this->add_control('shape_left_svg', [
            'label' => __('Left Shape (svg)', 'elementor-dainguyen'),
            'type' => Controls_Manager::MEDIA,
            'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/hero-shep-1-1.svg' ],
        ]);
        $this->add_control('shape_left2_svg', [
            'label' => __('Left Shape 2 (svg)', 'elementor-dainguyen'),
            'type' => Controls_Manager::MEDIA,
            'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/hero-shep-1-2.svg' ],
        ]);
        $this->add_control('shape_circle_png', [
            'label' => __('Circle Shape (png)', 'elementor-dainguyen'),
            'type' => Controls_Manager::MEDIA,
            'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/circle-1.png' ],
        ]);

        $this->add_control('bubbles', [
            'label' => __('Show Bubbles', 'elementor-dainguyen'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->add_control('section_delay', [
            'label' => __('WOW Delay (s)', 'elementor-dainguyen'),
            'type' => Controls_Manager::TEXT,
            'default' => '0.25s',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();

        $bg = !empty($s['bg_image']['url']) ? $s['bg_image']['url'] : '';
        $sub_icon = !empty($s['subtitle_icon']['url']) ? $s['subtitle_icon']['url'] : '';
        $sub_text = $s['subtitle_text'] ?: '';
        $title = $s['title_text'] ?: '';
        $highlight = $s['title_highlight'] ?: '';
        $suffix = $s['title_suffix'] ?: '';
        $btn_text = $s['button_text'] ?: '';
        $btn_url = isset($s['button_url']['url']) ? $s['button_url']['url'] : '';
        $shape1 = !empty($s['shape_left_svg']['url']) ? $s['shape_left_svg']['url'] : '';
        $shape2 = !empty($s['shape_left2_svg']['url']) ? $s['shape_left2_svg']['url'] : '';
        $shape3 = !empty($s['shape_circle_png']['url']) ? $s['shape_circle_png']['url'] : '';
        $delay = $s['section_delay'] ?: '0.25s';

        echo '<section class="vs-hero__layout1" data-wow-delay="' . esc_attr($delay) . '" aria-hidden="true">';
        echo '  <div class="vs-hero__item" data-bg-src="' . esc_url($bg) . '">';
        echo '    <div class="main-container3 position-relative z-index">';
        echo '      <div class="row justify-content-end align-items-center">';
        echo '        <div class="col-lg-6 position-relative">';
        echo '          <div class="vs-hero__content">';
        if ($sub_text) {
            echo '            <div class="vs-hero__subtitle wow animate__fadeInUp" data-wow-delay="0.90s">';
            if ($sub_icon) {
                echo '              <span class="icon"><img src="' . esc_url($sub_icon) . '" alt="icon"></span>';
            }
            echo esc_html($sub_text) . '</div>';
        }
        if ($title || $highlight || $suffix) {
            echo '            <h1 class="vs-hero__title wow animate__fadeInUp" data-wow-delay="0.85s">' . esc_html($title) . ' ';
            if ($highlight) echo '<span class="vs-hero__title--highlight">' . esc_html($highlight) . '</span> ';
            echo esc_html($suffix) . '</h1>';
        }
        if ($btn_text && $btn_url) {
            echo '            <a class="vs-btn2 wow animate__fadeInUp" data-wow-delay="0.95s" href="' . esc_url($btn_url) . '">' . esc_html($btn_text) . '<i class="far fa-long-arrow-right"></i></a>';
        }
        echo '            <span class="dot-shape"></span>';
        echo '          </div>';
        echo '          <span class="shape-mockup hero-shep2 moving" style="left: -110px; bottom: -30px;"><img src="' . esc_url(get_template_directory_uri() . '/assets/img/shapes/clean1.png') . '" alt="hero element"></span>';
        echo '        </div>';

        echo '        <div class="col-lg-6">';
        echo '          <div class="vs-hero__image position-relative">';
        echo '            <div class="main-img vs-carousel" data-fade="true" data-autoplay="true">';
        if (!empty($s['slides']) && is_array($s['slides'])) {
            foreach ($s['slides'] as $slide) {
                $img = !empty($slide['image']['url']) ? $slide['image']['url'] : '';
                if ($img) {
                    echo '              <div class="slide-item">';
                    echo '                <img src="' . esc_url($img) . '" alt="Hero Image">';
                    echo '              </div>';
                }
            }
        }
        echo '            </div>';
        if ($shape1) echo '            <span class="shape-mockup hero-shep3 custome-sheap1 wow animate__zoomIn" data-wow-delay="0.90s" style="left: -50px; bottom: 0;"><img src="' . esc_url($shape1) . '" alt="hero element"></span>';
        if ($shape2) echo '            <span class="shape-mockup hero-shep4 custome-sheap1 wow animate__zoomIn" data-wow-delay="0.80s" style="left: -130px; bottom: 0;"><img src="' . esc_url($shape2) . '" alt="hero element"></span>';
        if ($shape3) echo '            <span class="shape-mockup hero-shep5 spin d-lg-block d-none" style="left: 75px; top: 90px;"><img src="' . esc_url($shape3) . '" alt="hero element"></span>';
        echo '          </div>';
        echo '        </div>';
        echo '      </div>';
        echo '    </div>';
        echo '  </div>';

        if (!empty($s['bubbles']) && $s['bubbles'] === 'yes') {
            echo '  <div class="bubbles d-lg-block d-none">';
            for ($i=0; $i<7; $i++) echo '    <div class="bubble"></div>';
            echo '  </div>';
        }
        echo '  <span class="shape-mockup wow animate__fadeInLeft" data-wow-delay="0.80s" style="left: 0px; top: 60px;"><img src="' . esc_url(get_template_directory_uri() . '/assets/img/shapes/hero-sheap3.png') . '" alt="Hero element"></span>';
        echo '</section>';
    }
}

