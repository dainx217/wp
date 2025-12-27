<?php
if (!defined('ABSPATH')) { exit; }

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Elementor_Dainguyen_About_Layout1 extends Widget_Base {
    public function get_name() { return 'dainguyen_about_layout1'; }
    public function get_title() { return __('DaiNguyen About Layout 1', 'elementor-dainguyen'); }
    public function get_icon() { return 'eicon-person'; }
    public function get_categories() { return ['dainguyen']; }

    protected function register_controls() {
        $this->start_controls_section('section_left', [ 'label' => __('Left Images', 'elementor-dainguyen') ]);
        $this->add_control('icon_top', [ 'label' => __('Top Icon', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/icon/about-icon1.svg' ] ]);
        $this->add_control('icon_spin_shape', [ 'label' => __('Spinning Shape', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/about-icon-shape1.png' ] ]);
        $this->add_control('image1', [ 'label' => __('Image 1', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/about/about-img-1-1.jpg' ] ]);
        $this->add_control('image2', [ 'label' => __('Image 2', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/about/about-img-1-2.jpg' ] ]);
        $this->end_controls_section();

        $this->start_controls_section('section_right', [ 'label' => __('Right Content', 'elementor-dainguyen') ]);
        $this->add_control('subtitle', [ 'label' => __('Subtitle', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'ABOUT CLEANING' ]);
        $this->add_control('title_before', [ 'label' => __('Title Before', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Our Cleaning' ]);
        $this->add_control('title_highlight', [ 'label' => __('Title Highlight', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Agency' ]);
        $this->add_control('title_after', [ 'label' => __('Title After', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'For Your City' ]);
        $this->add_control('about_text', [ 'label' => __('Paragraph', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXTAREA, 'default' => 'When you work Angeles House Cleaners Referal Agency cleaning breathe easy because your home will soon' ]);

        $rep = new Repeater();
        $rep->add_control('icon', [ 'label' => __('Icon', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/icon/about-icon2.svg' ] ]);
        $rep->add_control('title', [ 'label' => __('Title', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'House Cleaning' ]);
        $rep->add_control('text', [ 'label' => __('Text', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'leaning machine your Ultrasonic parts cleaning dioxide' ]);
        $this->add_control('features', [ 'label' => __('Features', 'elementor-dainguyen'), 'type' => Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => [
            [ 'title' => 'House Cleaning', 'text' => 'leaning machine your Ultrasonic parts cleaning dioxide', 'icon' => [ 'url' => get_template_directory_uri() . '/assets/img/icon/about-icon2.svg' ]],
            [ 'title' => 'Living Room Cleaning', 'text' => 'leaning machine your Ultrasonic parts cleaning dioxide', 'icon' => [ 'url' => get_template_directory_uri() . '/assets/img/icon/about-icon3.svg' ]],
        ]]);

        $this->add_control('button_text', [ 'label' => __('Button Text', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'read more' ]);
        $this->add_control('button_url', [ 'label' => __('Button URL', 'elementor-dainguyen'), 'type' => Controls_Manager::URL, 'default' => [ 'url' => home_url('/about') ] ]);

        $this->add_control('author_image', [ 'label' => __('Author Image', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/about/author-img.jpg' ] ]);
        $this->add_control('author_name', [ 'label' => __('Author Name', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'D.markwin' ]);
        $this->add_control('author_role', [ 'label' => __('Author Role', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Co-founder' ]);

        $this->add_control('notice_icon', [ 'label' => __('Notice Icon', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/icon/about-icon4.svg' ] ]);
        $this->add_control('notice_text', [ 'label' => __('Notice Text', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Give Your Home A Deep Clean for aesthetic.' ]);

        $this->add_control('shape_left', [ 'label' => __('Left Shape', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/about-shape-1-1.png' ] ]);
        $this->add_control('shape_right', [ 'label' => __('Right Shape', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/about-shape-1-2.png' ] ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        echo '<section class="about-layout1 space-top">';
        echo '  <div class="container">';
        echo '    <div class="row gx-60 g-5 justify-content-center">';
        echo '      <div class="col-xl-6">';
        echo '        <div class="img-box1 wow animate__fadeInUp" data-wow-delay="0.55s">';
        if (!empty($s['icon_top']['url'])) {
            echo '          <div class="img-icon">';
            echo '            <img src="' . esc_url($s['icon_top']['url']) . '" alt="icon">';
            if (!empty($s['icon_spin_shape']['url'])) {
                echo '            <span class="icon-shep"><img src="' . esc_url($s['icon_spin_shape']['url']) . '" alt="shape" class="spin"></span>';
            }
            echo '          </div>';
        }
        if (!empty($s['image1']['url'])) {
            echo '          <div class="img1"><a href="#"><img src="' . esc_url($s['image1']['url']) . '" alt="About Image"></a></div>';
        }
        if (!empty($s['image2']['url'])) {
            echo '          <div class="img2"><a href="#"><img src="' . esc_url($s['image2']['url']) . '" alt="About Image"></a></div>';
        }
        echo '        </div>';
        echo '      </div>';

        echo '      <div class="col-xl-6">';
        echo '        <div class="about-content">';
        echo '          <div class="wow animate__fadeInUp" data-wow-delay="0.25s">';
        echo '            <div class="title-area title-anime animation-style2">';
        if (!empty($s['subtitle'])) echo '              <span class="sec-subtitle left-shape justify-content-center title-anime__title">' . esc_html($s['subtitle']) . '</span>';
        echo '              <h2 class="sec-title title-anime__title">' . esc_html($s['title_before']) . ' <span class="title-highlight">' . esc_html($s['title_highlight']) . '</span> ' . esc_html($s['title_after']) . '</h2>';
        echo '            </div>';
        if (!empty($s['about_text'])) echo '            <p class="about-text">' . esc_html($s['about_text']) . '</p>';
        echo '          </div>';

        echo '          <div class="about-box1 wow animate__fadeInUp" data-wow-delay="0.25s">';
        if (!empty($s['features']) && is_array($s['features'])) {
            foreach ($s['features'] as $f) {
                echo '            <div class="about-item">';
                if (!empty($f['icon']['url'])) echo '              <span class="item-icon"><img src="' . esc_url($f['icon']['url']) . '" alt="icon"></span>';
                if (!empty($f['title'])) echo '              <h2 class="item-title h6">' . esc_html($f['title']) . '</h2>';
                if (!empty($f['text'])) echo '              <p class="item-text">' . esc_html($f['text']) . '</p>';
                echo '            </div>';
            }
        }
        echo '          </div>';

        echo '          <div class="about-inner wow animate__fadeInUp" data-wow-delay="0.25s">';
        if (!empty($s['button_text']) && !empty($s['button_url']['url'])) {
            echo '            <a class="vs-btn2" href="' . esc_url($s['button_url']['url']) . '">' . esc_html($s['button_text']) . ' <i class="far fa-long-arrow-right"></i></a>';
        }
        echo '            <div class="author-box">';
        if (!empty($s['author_image']['url'])) echo '              <img src="' . esc_url($s['author_image']['url']) . '" alt="author image">';
        echo '              <div class="author-content">';
        if (!empty($s['author_name'])) echo '                <h2 class="title h5">' . esc_html($s['author_name']) . '</h2>';
        if (!empty($s['author_role'])) echo '                <p class="desi">' . esc_html($s['author_role']) . '</p>';
        echo '              </div>';
        echo '            </div>';
        echo '          </div>';

        echo '          <div class="about-notice wow animate__fadeInUp" data-wow-delay="0.30s">';
        if (!empty($s['notice_icon']['url'])) echo '            <span class="notice-icon"><img src="' . esc_url($s['notice_icon']['url']) . '" alt="icon"></span>';
        if (!empty($s['notice_text'])) echo '            <p class="notice-text">' . esc_html($s['notice_text']) . '</p>';
        echo '          </div>';
        echo '        </div>';
        echo '      </div>';
        echo '    </div>';
        echo '  </div>';
        if (!empty($s['shape_left']['url'])) echo '  <span class="shape-mockup z-index-n1 d-lg-block d-none" style="left: 52px; top: 0px;"><img src="' . esc_url($s['shape_left']['url']) . '" alt="counter element"></span>';
        if (!empty($s['shape_right']['url'])) echo '  <span class="shape-mockup z-index-n1 d-xl-block d-none" style="right: 0; top: 0px;"><img src="' . esc_url($s['shape_right']['url']) . '" alt="counter element"></span>';
        echo '</section>';
    }
}

