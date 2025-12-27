<?php
if (!defined('ABSPATH')) { exit; }

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Elementor_Dainguyen_Testimonial_Layout1 extends Widget_Base {
    public function get_name() { return 'dainguyen_testimonial_layout1'; }
    public function get_title() { return __('DaiNguyen Testimonial Layout 1', 'elementor-dainguyen'); }
    public function get_icon() { return 'eicon-testimonial-carousel'; }
    public function get_categories() { return ['dainguyen']; }

    protected function register_controls() {
        $this->start_controls_section('section_bg', [ 'label' => __('Background', 'elementor-dainguyen') ]);
        $this->add_control('bg_image', [ 'label' => __('Background Image', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/bg/testi-bg1.jpg' ] ]);
        $this->end_controls_section();

        $this->start_controls_section('section_left', [ 'label' => __('Left Form/Title', 'elementor-dainguyen') ]);
        $this->add_control('left_subtitle', [ 'label' => __('Subtitle', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'CLEANING SERVICE' ]);
        $this->add_control('left_title', [ 'label' => __('Title', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Book Your Cleaning?' ]);
        $this->add_control('form_shortcode', [ 'label' => __('Form Shortcode', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'placeholder' => '[contact-form-7 id="..." /]' ]);
        $this->end_controls_section();

        $this->start_controls_section('section_right_title', [ 'label' => __('Right Title/Text', 'elementor-dainguyen') ]);
        $this->add_control('right_subtitle', [ 'label' => __('Subtitle', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'TESTIMONIAL' ]);
        $this->add_control('right_title', [ 'label' => __('Title', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Our Client Are Saying' ]);
        $this->add_control('right_text', [ 'label' => __('Text', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXTAREA, 'default' => 'When you work with Los Angeles House Cleaners Referal Agency cleaning breathe easy because your home will soon' ]);
        $this->end_controls_section();

        $this->start_controls_section('section_items', [ 'label' => __('Testimonials', 'elementor-dainguyen') ]);
        $rep = new Repeater();
        $rep->add_control('image', [ 'label' => __('Image', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/testimonial/testi-1-1.png' ] ]);
        $rep->add_control('name', [ 'label' => __('Name', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'rodja hartmann' ]);
        $rep->add_control('rating', [ 'label' => __('Rating (0-5)', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 4, 'min' => 0, 'max' => 5 ]);
        $rep->add_control('text', [ 'label' => __('Text', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXTAREA, 'default' => 'When you work with Los Angeles House Cleaners Refal Agen cleaning room breathe easy because your home will soon...' ]);
        $this->add_control('items', [ 'label' => __('Items', 'elementor-dainguyen'), 'type' => Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => [ [], [] ] ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        echo '<section class="vs-testi__layout1 space" data-bg-src="' . esc_url($s['bg_image']['url'] ?? '') . '">';
        echo '  <div class="container">';
        echo '    <div class="row gx-60 g-5">';
        echo '      <div class="col-xl-5">';
        echo '        <div class="vs-testi__form1 wow animate__fadeInUp" data-wow-delay="0.45s">';
        echo '          <div class="title-area text-left  wow animate__fadeInUp" data-wow-delay="0.25s">';
        if (!empty($s['left_subtitle'])) echo '            <span class="sec-subtitle text-white left-shape justify-content-center">' . esc_html($s['left_subtitle']) . '</span>';
        if (!empty($s['left_title'])) echo '            <h2 class="sec-title text-white">' . esc_html($s['left_title']) . '</h2>';
        echo '          </div>';
        echo '          <div class="vs-comment-form">';
        if (!empty($s['form_shortcode'])) {
            echo do_shortcode($s['form_shortcode']);
        } else {
            echo '<p>' . esc_html__('Add a form shortcode (e.g., Contact Form 7) in widget settings to render a form here.', 'elementor-dainguyen') . '</p>';
        }
        echo '          </div>';
        echo '        </div>';
        echo '      </div>';

        echo '      <div class="col-xl-7">';
        echo '        <div class="vs-testi__inner">';
        echo '          <div class="title-area text-left wow animate__fadeInUp title-anime animation-style5" data-wow-delay="0.25s">';
        if (!empty($s['right_subtitle'])) echo '            <span class="sec-subtitle  left-shape justify-content-center title-anime__title">' . esc_html($s['right_subtitle']) . '</span>';
        if (!empty($s['right_title'])) echo '            <h2 class="sec-title text-white title-anime__title">' . esc_html($s['right_title']) . '</h2>';
        if (!empty($s['right_text'])) echo '            <p class="sec-text">' . esc_html($s['right_text']) . '</p>';
        echo '          </div>';
        echo '          <div class="vs-testi__items wow animate__fadeInUp" data-wow-delay="0.35s">';
        echo '            <div class="vs-carousel testi-slider" data-autoplay="true" data-fade="true">';
        if (!empty($s['items']) && is_array($s['items'])) {
            foreach ($s['items'] as $it) {
                $img = !empty($it['image']['url']) ? $it['image']['url'] : '';
                $name = $it['name'] ?? '';
                $rating = (int)($it['rating'] ?? 0);
                $text = $it['text'] ?? '';
                echo '              <div class="vs-testi__style1">';
                echo '                <span class="vs-testi__icon"><i class="fas fa-quote-left"></i></span>';
                echo '                <div class="vs-testi__top">';
                echo '                  <div class="vs-testi__image">';
                if ($img) echo '                    <img class="img1" src="' . esc_url($img) . '" alt="testimonials">';
                echo '                  </div>';
                echo '                  <div class="vs-testi__author">';
                echo '                    <div class="star-rating">';
                for ($i=1; $i<=5; $i++) {
                    if ($i <= $rating) echo '<i class="fa-solid fa-star"></i>'; else echo '<i class="fa-regular fa-star"></i>';
                }
                echo '                    </div>';
                if ($name) echo '                    <h3 class="vs-testi__title">' . esc_html($name) . '</h3>';
                echo '                  </div>';
                echo '                </div>';
                if ($text) echo '                <div class="vs-testi__content"><p class="vs-testi__text">' . esc_html($text) . '</p></div>';
                echo '              </div>';
            }
        }
        echo '            </div>';
        echo '          </div>';
        echo '          <div class="custom-arraw wow animate__fadeInUp" data-wow-delay="0.45s">';
        echo '            <div class="icon-arraw slick-prev" data-slick-prev=".testi-slider">';
        echo '              <button class="icon-btn2">';
        echo '                <img src="' . esc_url(get_template_directory_uri() . '/assets/img/icon/arraw-right.svg') . '" alt="icon">';
        echo '              </button>';
        echo '            </div>';
        echo '            <div class="icon-arraw slick-next" data-slick-next=".testi-slider">';
        echo '              <button class="icon-btn2">';
        echo '                <img src="' . esc_url(get_template_directory_uri() . '/assets/img/icon/arraw-left.svg') . '" alt="icon">';
        echo '              </button>';
        echo '            </div>';
        echo '          </div>';
        echo '        </div>';
        echo '      </div>';
        echo '    </div>';
        echo '  </div>';
        echo '</section>';
    }
}

