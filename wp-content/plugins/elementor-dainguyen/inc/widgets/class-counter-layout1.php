<?php
if (!defined('ABSPATH')) { exit; }

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Elementor_Dainguyen_Counter_Layout1 extends Widget_Base {
    public function get_name() { return 'dainguyen_counter_layout1'; }
    public function get_title() { return __('DaiNguyen Counter Layout 1', 'elementor-dainguyen'); }
    public function get_icon() { return 'eicon-counter'; }
    public function get_categories() { return ['dainguyen']; }

    protected function register_controls() {
        $this->start_controls_section('section_content', [ 'label' => __('Content', 'elementor-dainguyen') ]);

        $this->add_control('video_url', [
            'label' => __('Video URL', 'elementor-dainguyen'),
            'type' => Controls_Manager::URL,
            'default' => [ 'url' => 'https://www.youtube.com/watch?v=moYayPRgaY0' ],
        ]);
        $this->add_control('subtitle', [
            'label' => __('Subtitle', 'elementor-dainguyen'),
            'type' => Controls_Manager::TEXT,
            'default' => 'ABOUT CLEANING',
        ]);
        $this->add_control('title', [
            'label' => __('Title', 'elementor-dainguyen'),
            'type' => Controls_Manager::TEXT,
            'default' => 'DEEP CLEANING IN YOUR CITY',
        ]);
        $this->add_control('shape_custom', [
            'label' => __('Inner Shape', 'elementor-dainguyen'),
            'type' => Controls_Manager::MEDIA,
            'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/counter-shep2.png' ],
        ]);
        $this->add_control('shape_bg', [
            'label' => __('Background Shape', 'elementor-dainguyen'),
            'type' => Controls_Manager::MEDIA,
            'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/counter-bg-shep1.png' ],
        ]);

        $rep = new Repeater();
        $rep->add_control('icon', [ 'label' => __('Icon', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/icon/counter-icon-1-1.svg' ] ]);
        $rep->add_control('count', [ 'label' => __('Count', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 950 ]);
        $rep->add_control('suffix', [ 'label' => __('Suffix', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => '+' ]);
        $rep->add_control('label', [ 'label' => __('Label', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Happy client' ]);
        $this->add_control('items', [
            'label' => __('Counters', 'elementor-dainguyen'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $rep->get_controls(),
            'default' => [
                [ 'count' => 950, 'suffix' => '+', 'label' => 'Happy client', 'icon' => [ 'url' => get_template_directory_uri() . '/assets/img/icon/counter-icon-1-1.svg' ]],
                [ 'count' => 45, 'suffix' => '+', 'label' => 'Award Winner', 'icon' => [ 'url' => get_template_directory_uri() . '/assets/img/icon/counter-icon-1-2.svg' ]],
                [ 'count' => 400, 'suffix' => '+', 'label' => 'Completed Project', 'icon' => [ 'url' => get_template_directory_uri() . '/assets/img/icon/counter-icon-1-3.svg' ]],
                [ 'count' => 100, 'suffix' => '+', 'label' => 'Team Member', 'icon' => [ 'url' => get_template_directory_uri() . '/assets/img/icon/counter-icon-1-4.svg' ]],
            ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $video = isset($s['video_url']['url']) ? $s['video_url']['url'] : '';
        $subtitle = $s['subtitle'] ?? '';
        $title = $s['title'] ?? '';
        $shape_custom = !empty($s['shape_custom']['url']) ? $s['shape_custom']['url'] : '';
        $shape_bg = !empty($s['shape_bg']['url']) ? $s['shape_bg']['url'] : '';

        echo '<div class="vs-counter__layout1 position-relative">';
        echo '  <div class="main-container4">';
        echo '    <div class="row align-items-center justify-content-sm-center">';
        echo '      <div class="col-md-auto">';
        echo '        <div class="vs-counter__inner">';
        if ($video) {
            echo '          <div class="play-video">';
            echo '            <a href="' . esc_url($video) . '" class="play-btn2 popup-video"><i class="fas fa-play"></i></a>';
            echo '          </div>';
        }
        echo '          <div class="vs-counter__content">';
        echo '            <div class="wow animate__fadeInUp" data-wow-delay="0.25s">';
        echo '              <div class="title-area title-anime animation-style1">';
        if ($subtitle) echo '                <span class="sec-subtitle justify-content-center title-anime__title">' . esc_html($subtitle) . '</span>';
        if ($title) echo '                <h2 class="sec-title title-anime__title">' . esc_html($title) . '</h2>';
        echo '              </div>';
        echo '            </div>';
        echo '          </div>';
        if ($shape_custom) echo '          <span class="shape-mockup  custom-sheap" style="left: -35%; top: 0px;"><img src="' . esc_url($shape_custom) . '" alt="counter element"></span>';
        echo '        </div>';
        echo '      </div>';
        echo '      <div class="col">';
        echo '        <div class="counter-style1">';
        echo '          <div class="row g-5 z-index-common justify-content-lg-between justify-content-center align-items-center ">';
        if (!empty($s['items']) && is_array($s['items'])) {
            foreach ($s['items'] as $it) {
                $icon = !empty($it['icon']['url']) ? $it['icon']['url'] : '';
                $count = isset($it['count']) ? (int)$it['count'] : 0;
                $suffix = $it['suffix'] ?? '';
                $label = $it['label'] ?? '';
                echo '            <div class="col-xl-auto col-lg-6 col-6">';
                echo '              <div class="media-style">';
                echo '                <div class="media-inner">';
                if ($icon) echo '                  <span class="counter-icon"><img src="' . esc_url($icon) . '" alt="icon"></span>';
                echo '                  <div class="media-counter">';
                echo '                    <div class="media-count">';
                echo '                      <h2 class="media-title h3 counter-number" data-count="' . esc_attr($count) . '">00</h2>';
                if ($suffix) echo '                      <span class="count-icon">' . esc_html($suffix) . '</span>';
                echo '                    </div>';
                if ($label) echo '                    <p class="media-text">' . esc_html($label) . '</p>';
                echo '                  </div>';
                echo '                </div>';
                echo '              </div>';
                echo '            </div>';
            }
        }
        echo '          </div>';
        echo '        </div>';
        echo '      </div>';
        echo '    </div>';
        echo '  </div>';
        if ($shape_bg) echo '  <span class="shape-mockup" style="left: 0; top: 0px;"><img src="' . esc_url($shape_bg) . '" alt="counter element"></span>';
        echo '</div>';
    }
}

