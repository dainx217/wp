<?php
if (!defined('ABSPATH')) { exit; }

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Elementor_Dainguyen_Team_Layout1 extends Widget_Base {
    public function get_name() { return 'dainguyen_team_layout1'; }
    public function get_title() { return __('DaiNguyen Team Layout 1', 'elementor-dainguyen'); }
    public function get_icon() { return 'eicon-person'; }
    public function get_categories() { return ['dainguyen']; }

    protected function register_controls() {
        $this->start_controls_section('section_heading', [ 'label' => __('Heading', 'elementor-dainguyen') ]);
        $this->add_control('subtitle', [ 'label' => __('Subtitle', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'MEET OUR TEAM' ]);
        $this->add_control('title', [ 'label' => __('Title', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'We have a expert team' ]);
        $this->end_controls_section();

        $this->start_controls_section('section_carousel', [ 'label' => __('Carousel', 'elementor-dainguyen') ]);
        $this->add_control('slides_show', [ 'label' => __('Slides (xl)', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 4 ]);
        $this->add_control('ml_slides', [ 'label' => __('Slides (ml)', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 3 ]);
        $this->add_control('lg_slides', [ 'label' => __('Slides (lg)', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 3 ]);
        $this->add_control('md_slides', [ 'label' => __('Slides (md)', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 2 ]);
        $this->add_control('sm_slides', [ 'label' => __('Slides (sm)', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 2 ]);
        $this->add_control('autoplay', [ 'label' => __('Autoplay', 'elementor-dainguyen'), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ]);
        $this->add_control('arrows', [ 'label' => __('Arrows', 'elementor-dainguyen'), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ]);
        $this->end_controls_section();

        $this->start_controls_section('section_items', [ 'label' => __('Team Members', 'elementor-dainguyen') ]);
        $rep = new Repeater();
        $rep->add_control('image', [ 'label' => __('Image', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/team/team-img-1-1.png' ] ]);
        $rep->add_control('name', [ 'label' => __('Name', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'erica hanson' ]);
        $rep->add_control('role', [ 'label' => __('Role', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Supervisor' ]);
        $rep->add_control('link', [ 'label' => __('Link', 'elementor-dainguyen'), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '#' ] ]);
        $rep->add_control('facebook', [ 'label' => __('Facebook URL', 'elementor-dainguyen'), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '#' ] ]);
        $rep->add_control('twitter', [ 'label' => __('Twitter/X URL', 'elementor-dainguyen'), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '#' ] ]);
        $rep->add_control('instagram', [ 'label' => __('Instagram URL', 'elementor-dainguyen'), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '#' ] ]);
        $rep->add_control('delay', [ 'label' => __('WOW Delay', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => '0.25s' ]);
        $this->add_control('items', [ 'label' => __('Team Items', 'elementor-dainguyen'), 'type' => Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => [
            [ 'name' => 'erica hanson', 'role' => 'Supervisor' ],
            [ 'name' => 'Alexandra Dario', 'role' => 'founder, CEO', 'image' => [ 'url' => get_template_directory_uri() . '/assets/img/team/team-img-1-2.png' ], 'delay' => '0.35s' ],
            [ 'name' => 'emely jonson', 'role' => 'office cleaner', 'image' => [ 'url' => get_template_directory_uri() . '/assets/img/team/team-img-1-3.png' ], 'delay' => '0.45s' ],
            [ 'name' => 'Tonoy Rahomon', 'role' => 'Supervisor', 'image' => [ 'url' => get_template_directory_uri() . '/assets/img/team/team-img-1-4.png' ], 'delay' => '0.55s' ],
        ]]);
        $this->add_control('shape_right_top', [ 'label' => __('Right Top Shape', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/service-shape-1.png' ] ]);
        $this->add_control('shape_left_bottom', [ 'label' => __('Left Bottom Shape', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/team-shep1.png' ] ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $ds = [
            'slide' => (int)($s['slides_show'] ?? 4),
            'ml'    => (int)($s['ml_slides'] ?? 3),
            'lg'    => (int)($s['lg_slides'] ?? 3),
            'md'    => (int)($s['md_slides'] ?? 2),
            'sm'    => (int)($s['sm_slides'] ?? 2),
            'auto'  => (!empty($s['autoplay']) && $s['autoplay']==='yes') ? 'true' : 'false',
            'arrows'=> (!empty($s['arrows']) && $s['arrows']==='yes') ? 'true' : 'false',
        ];

        echo '<section class="vs-team__layout1 bg-linear space">';
        echo '  <div class="container">';
        echo '    <div class="row justify-content-center">';
        echo '      <div class="col-lg-6">';
        echo '        <div class="title-area text-center wow animate__fadeInUp title-anime animation-style5" data-wow-delay="0.25s">';
        if (!empty($s['subtitle'])) echo '          <span class="sec-subtitle justify-content-center title-anime__title">' . esc_html($s['subtitle']) . '</span>';
        if (!empty($s['title'])) echo '          <h2 class="sec-title title-anime__title">' . esc_html($s['title']) . '</h2>';
        echo '        </div>';
        echo '      </div>';
        echo '    </div>'; 

        echo '    <div class="row vs-carousel" data-slide-show="' . esc_attr($ds['slide']) . '" data-ml-slide-show="' . esc_attr($ds['ml']) . '" data-lg-slide-show="' . esc_attr($ds['lg']) . '" data-md-slide-show="' . esc_attr($ds['md']) . '" data-sm-slide-show="' . esc_attr($ds['sm']) . '" data-autoplay="' . esc_attr($ds['auto']) . '" data-arrows="' . esc_attr($ds['arrows']) . '">';
        if (!empty($s['items']) && is_array($s['items'])) {
            foreach ($s['items'] as $it) {
                $img = !empty($it['image']['url']) ? $it['image']['url'] : '';
                $name = $it['name'] ?? '';
                $role = $it['role'] ?? '';
                $link = isset($it['link']['url']) ? $it['link']['url'] : '#';
                $fb = $it['facebook']['url'] ?? '';
                $tw = $it['twitter']['url'] ?? '';
                $ig = $it['instagram']['url'] ?? '';
                $delay = $it['delay'] ?? '0.25s';
                echo '      <div class="col-xl-3 wow animate__fadeInUp" data-wow-delay="' . esc_attr($delay) . '">';
                echo '        <div class="vs-team__style1">';
                echo '          <div class="vs-team__img">';
                if ($img) echo '            <a href="' . esc_url($link) . '"><img src="' . esc_url($img) . '" alt="Team Image"></a>';
                echo '            <div class="vs-team__social--media">';
                if ($fb) echo '              <a href="' . esc_url($fb) . '" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>';
                if ($tw) echo '              <a href="' . esc_url($tw) . '" target="_blank" rel="noopener"><i class="fa-brands fa-x-twitter"></i></a>';
                if ($ig) echo '              <a href="' . esc_url($ig) . '" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a>';
                echo '            </div>';
                echo '          </div>';
                echo '          <div class="vs-team__content">';
                if ($name) echo '            <h2 class="vs-team__title"><a href="' . esc_url($link) . '">' . esc_html($name) . '</a></h2>';
                if ($role) echo '            <p class="vs-team__subtitle">' . esc_html($role) . '</p>';
                echo '          </div>';
                echo '        </div>';
                echo '      </div>';
            }
        }
        echo '    </div>';
        echo '  </div>';

        if (!empty($s['shape_right_top']['url'])) echo '  <span class="shape-mockup d-xl-block d-none" style="right: 0; top: 0px;"><img src="' . esc_url($s['shape_right_top']['url']) . '" alt="team element"></span>';
        if (!empty($s['shape_left_bottom']['url'])) echo '  <span class="shape-mockup d-xl-block d-none z-index-n1" style="left: 0; bottom: 0px;"><img src="' . esc_url($s['shape_left_bottom']['url']) . '" alt="team element"></span>';
        echo '</section>';
    }
}

