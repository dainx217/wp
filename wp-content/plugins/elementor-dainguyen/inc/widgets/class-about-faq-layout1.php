<?php
if (!defined('ABSPATH')) { exit; }

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Elementor_Dainguyen_About_Faq_Layout1 extends Widget_Base {
    public function get_name() { return 'dainguyen_about_faq_layout1'; }
    public function get_title() { return __('DaiNguyen About FAQ Layout 1', 'elementor-dainguyen'); }
    public function get_icon() { return 'eicon-accordion'; }
    public function get_categories() { return ['dainguyen']; }

    protected function register_controls() {
        // Left images
        $this->start_controls_section('section_left', [ 'label' => __('Left Images', 'elementor-dainguyen') ]);
        $this->add_control('icon_top', [ 'label' => __('Top Icon', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/icon/about-icon1.svg' ] ]);
        $this->add_control('icon_spin_shape', [ 'label' => __('Spinning Shape', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/about-icon-shape1.png' ] ]);
        $this->add_control('image1', [ 'label' => __('Image 1', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/about/about-img-3-1.jpg' ] ]);
        $this->add_control('image2', [ 'label' => __('Image 2', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/about/about-img-1-2.jpg' ] ]);
        $this->end_controls_section();

        // Right content & FAQ
        $this->start_controls_section('section_right', [ 'label' => __('Right Content', 'elementor-dainguyen') ]);
        $this->add_control('subtitle', [ 'label' => __('Subtitle', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'ASKED QUESTIONS' ]);
        $this->add_control('title_before', [ 'label' => __('Title Before', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'General Frequently' ]);
        $this->add_control('title_highlight', [ 'label' => __('Title Highlight', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Asked' ]);
        $this->add_control('title_after', [ 'label' => __('Title After', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Questions' ]);

        $rep = new Repeater();
        $rep->add_control('q_title', [ 'label' => __('Question', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Deep House Bds Service' ]);
        $rep->add_control('q_content', [ 'label' => __('Answer', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Give your home a fresh new look and feel...' ]);
        $this->add_control('faqs', [ 'label' => __('FAQ Items', 'elementor-dainguyen'), 'type' => Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => [
            [ 'q_title' => '1. Deep House Bds Service', 'q_content' => 'Give your home a fresh new look and feel...' ],
            [ 'q_title' => '2. NYC home bds company', 'q_content' => 'Give your home a fresh new look and feel...' ],
            [ 'q_title' => '3. 100% secure online payments', 'q_content' => 'Give your home a fresh new look and feel...' ],
            [ 'q_title' => '4. Fast, same day booking confirmation', 'q_content' => 'Installs have been forecast to continue at current rate.' ],
        ]]);
        $this->end_controls_section();

        // Shapes
        $this->start_controls_section('section_shapes', [ 'label' => __('Shapes', 'elementor-dainguyen') ]);
        $this->add_control('shape_left_top', [ 'label' => __('Left Top', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/map-shape-3.png' ] ]);
        $this->add_control('shape_right_top', [ 'label' => __('Right Top', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/about-shape-1-2.png' ] ]);
        $this->add_control('shape_right_bottom', [ 'label' => __('Right Bottom', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/map-shape-1.png' ] ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        echo '<section class="about-layout1 bg-linear space">';
        echo '  <div class="container">';
        echo '    <div class="row gx-60 g-5 justify-content-center">';
        echo '      <div class="col-xl-6">';
        echo '        <div class="img-box1 style2 wow animate__fadeInUp" data-wow-delay="0.55s">';
        echo '          <div class="img-icon">';
        if (!empty($s['icon_top']['url'])) echo '            <img src="' . esc_url($s['icon_top']['url']) . '" alt="icon">';
        echo '            <span class="icon-shep">';
        if (!empty($s['icon_spin_shape']['url'])) echo '              <img src="' . esc_url($s['icon_spin_shape']['url']) . '" alt="shape" class="spin">';
        echo '            </span>';
        echo '          </div>';
        echo '          <div class="img1">';
        if (!empty($s['image1']['url'])) echo '            <a href="#"><img src="' . esc_url($s['image1']['url']) . '" alt="About Image"></a>';
        echo '          </div>';
        echo '          <div class="img2">';
        if (!empty($s['image2']['url'])) echo '            <a href="#"><img src="' . esc_url($s['image2']['url']) . '" alt="About Image"></a>';
        echo '          </div>';
        echo '        </div>';
        echo '      </div>';
        echo '      <div class="col-xl-6">';
        echo '        <div class="title-area pe-0 title-anime animation-style2">';
        if (!empty($s['subtitle'])) echo '          <span class="sec-subtitle left-shape justify-content-center title-anime__title">' . esc_html($s['subtitle']) . '</span>';
        echo '          <h2 class="sec-title title-anime__title">' . esc_html($s['title_before']) . ' <span class="title-highlight">' . esc_html($s['title_highlight']) . '</span> ' . esc_html($s['title_after']) . '</h2>';
        echo '        </div>';

        $acc_id = 'faqVersion1-' . $this->get_id();
        echo '        <div class="accordion accordion-style1" id="' . esc_attr($acc_id) . '">';
        if (!empty($s['faqs']) && is_array($s['faqs'])) {
            $i = 1;
            foreach ($s['faqs'] as $row) {
                $item_id = $acc_id . '-' . $i;
                $expanded = ($i === 1) ? 'true' : 'false';
                $show = ($i === 1) ? ' show' : '';
                echo '          <div class="accordion-item">';
                echo '            <div class="accordion-header" id="heading' . esc_attr($item_id) . '">';
                echo '              <button class="accordion-button' . ($i === 1 ? '' : ' collapsed') . '" type="button" data-bs-toggle="collapse" data-bs-target="#collapse' . esc_attr($item_id) . '" aria-expanded="' . esc_attr($expanded) . '" aria-controls="collapse' . esc_attr($item_id) . '">';
                echo                    esc_html($row['q_title'] ?? '');
                echo '              </button>';
                echo '            </div>';
                echo '            <div id="collapse' . esc_attr($item_id) . '" class="accordion-collapse collapse' . esc_attr($show) . '" aria-labelledby="heading' . esc_attr($item_id) . '" data-bs-parent="#' . esc_attr($acc_id) . '">';
                echo '              <div class="accordion-body">';
                if (!empty($row['q_content'])) echo '                <p>' . esc_html($row['q_content']) . '</p>';
                echo '              </div>';
                echo '            </div>';
                echo '          </div>';
                $i++;
            }
        }
        echo '        </div>';
        echo '      </div>';
        echo '    </div>';
        echo '  </div>';

        if (!empty($s['shape_left_top']['url'])) echo '  <span class="shape-mockup z-index-n1 d-lg-block d-none" style="left: 0px; top: 0px;"><img src="' . esc_url($s['shape_left_top']['url']) . '" alt="counter element"></span>';
        if (!empty($s['shape_right_top']['url'])) echo '  <span class="shape-mockup z-index-n1" style="right: 0; top: 0px;"><img src="' . esc_url($s['shape_right_top']['url']) . '" alt="counter element"></span>';
        if (!empty($s['shape_right_bottom']['url'])) echo '  <span class="shape-mockup" style="right: 0; bottom: 0px;"><img src="' . esc_url($s['shape_right_bottom']['url']) . '" alt="counter element"></span>';
        echo '</section>';
    }
}

