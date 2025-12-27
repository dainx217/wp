<?php
if (!defined('ABSPATH')) { exit; }

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Elementor_Dainguyen_Sponsor_Layout1 extends Widget_Base {
    public function get_name() { return 'dainguyen_sponsor_layout1'; }
    public function get_title() { return __('DaiNguyen Sponsor Carousel', 'elementor-dainguyen'); }
    public function get_icon() { return 'eicon-carousel'; }
    public function get_categories() { return ['dainguyen']; }

    protected function register_controls() {
        $this->start_controls_section('section_carousel', [ 'label' => __('Carousel Settings', 'elementor-dainguyen') ]);
        $this->add_control('slides_show', [ 'label' => __('Slides (xl)', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 5 ]);
        $this->add_control('md_slides', [ 'label' => __('Slides (md)', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 3 ]);
        $this->add_control('sm_slides', [ 'label' => __('Slides (sm)', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 3 ]);
        $this->add_control('xs_slides', [ 'label' => __('Slides (xs)', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 2 ]);
        $this->add_control('autoplay', [ 'label' => __('Autoplay', 'elementor-dainguyen'), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ]);
        $this->end_controls_section();

        $this->start_controls_section('section_items', [ 'label' => __('Sponsor Items', 'elementor-dainguyen') ]);
        $rep = new Repeater();
        $rep->add_control('image', [ 'label' => __('Image', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/brand/brand-2-1.png' ] ]);
        $rep->add_control('delay', [ 'label' => __('WOW Delay', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => '0.35s' ]);
        $this->add_control('items', [ 'label' => __('Items', 'elementor-dainguyen'), 'type' => Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => [
            [ 'image' => [ 'url' => get_template_directory_uri() . '/assets/img/brand/brand-2-1.png' ], 'delay' => '0.35s' ],
            [ 'image' => [ 'url' => get_template_directory_uri() . '/assets/img/brand/brand-2-2.png' ], 'delay' => '0.45s' ],
            [ 'image' => [ 'url' => get_template_directory_uri() . '/assets/img/brand/brand-2-3.png' ], 'delay' => '0.55s' ],
            [ 'image' => [ 'url' => get_template_directory_uri() . '/assets/img/brand/brand-2-4.png' ], 'delay' => '0.65s' ],
            [ 'image' => [ 'url' => get_template_directory_uri() . '/assets/img/brand/brand-2-5.png' ], 'delay' => '0.75s' ],
        ]]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        echo '<div class="sponsor space-mobile">';
        echo '  <div class="container text-center">';
        echo '    <div class="row vs-carousel" data-slide-show="' . esc_attr($s['slides_show']) . '" data-md-slide-show="' . esc_attr($s['md_slides']) . '" data-sm-slide-show="' . esc_attr($s['sm_slides']) . '" data-xs-slide-show="' . esc_attr($s['xs_slides']) . '" data-autoplay="' . ( !empty($s['autoplay']) ? 'true' : 'false' ) . '">';
        if (!empty($s['items']) && is_array($s['items'])) {
            foreach ($s['items'] as $it) {
                $delay = $it['delay'] ?? '0.35s';
                $img = !empty($it['image']['url']) ? $it['image']['url'] : '';
                echo '      <div class="col-auto sponsor__item wow animate__fadeInUp" data-wow-delay="' . esc_attr($delay) . '">';
                if ($img) echo '        <img src="' . esc_url($img) . '" alt="Brand">';
                echo '      </div>';
            }
        }
        echo '    </div>';
        echo '  </div>';
        echo '</div>';
    }
}

