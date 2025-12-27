<?php
if (!defined('ABSPATH')) { exit; }

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Elementor_Dainguyen_Service_Layout1 extends Widget_Base {
    public function get_name() { return 'dainguyen_service_layout1'; }
    public function get_title() { return __('DaiNguyen Service Layout 1', 'elementor-dainguyen'); }
    public function get_icon() { return 'eicon-post-list'; }
    public function get_categories() { return ['dainguyen']; }

    protected function register_controls() {
        $this->start_controls_section('section_heading', [ 'label' => __('Heading', 'elementor-dainguyen') ]);
        $this->add_control('subtitle', [ 'label' => __('Subtitle', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'BDS SERVICE' ]);
        $this->add_control('title', [ 'label' => __('Title', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Our Excellent Service' ]);
        $this->end_controls_section();

        $this->start_controls_section('section_carousel', [ 'label' => __('Carousel', 'elementor-dainguyen') ]);
        $this->add_control('slides_show', [ 'label' => __('Slides (xl)', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 4 ]);
        $this->add_control('ml_slides', [ 'label' => __('Slides (ml)', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 3 ]);
        $this->add_control('lg_slides', [ 'label' => __('Slides (lg)', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 3 ]);
        $this->add_control('md_slides', [ 'label' => __('Slides (md)', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 2 ]);
        $this->add_control('autoplay', [ 'label' => __('Autoplay', 'elementor-dainguyen'), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ]);
        $this->add_control('arrows', [ 'label' => __('Arrows', 'elementor-dainguyen'), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ]);
        $this->end_controls_section();

        // Data source: manual or CPT
        $this->start_controls_section('section_source', [ 'label' => __('Source', 'elementor-dainguyen') ]);
        $this->add_control('source', [
            'label' => __('Source', 'elementor-dainguyen'),
            'type' => Controls_Manager::SELECT,
            'default' => 'cpt',
            'options' => [ 'cpt' => __('CPT: service', 'elementor-dainguyen'), 'manual' => __('Manual', 'elementor-dainguyen') ],
        ]);

        // CPT query controls
        // Build term options
        $term_options = [];
        $terms = function_exists('get_terms') ? get_terms([ 'taxonomy' => 'service_category', 'hide_empty' => false ]) : [];
        if (!is_wp_error($terms) && !empty($terms)) {
            foreach ($terms as $t) { $term_options[$t->term_id] = $t->name; }
        }
        $this->add_control('cpt_categories', [
            'label' => __('Service Categories', 'elementor-dainguyen'),
            'type' => Controls_Manager::SELECT2,
            'multiple' => true,
            'options' => $term_options,
            'condition' => [ 'source' => 'cpt' ],
        ]);
        $this->add_control('cpt_per_page', [ 'label' => __('Posts Per Page', 'elementor-dainguyen'), 'type' => Controls_Manager::NUMBER, 'default' => 8, 'condition' => [ 'source' => 'cpt' ] ]);
        $this->add_control('cpt_orderby', [ 'label' => __('Order By', 'elementor-dainguyen'), 'type' => Controls_Manager::SELECT, 'default' => 'date', 'options' => [ 'date' => 'date', 'title' => 'title', 'menu_order' => 'menu_order', 'rand' => 'rand' ], 'condition' => [ 'source' => 'cpt' ] ]);
        $this->add_control('cpt_order', [ 'label' => __('Order', 'elementor-dainguyen'), 'type' => Controls_Manager::SELECT, 'default' => 'DESC', 'options' => [ 'DESC' => 'DESC', 'ASC' => 'ASC' ], 'condition' => [ 'source' => 'cpt' ] ]);
        $this->add_control('default_icon', [ 'label' => __('Default Icon', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/icon/service-icon-1-1.svg' ], 'condition' => [ 'source' => 'cpt' ] ]);
        $this->end_controls_section();

        // Manual items
        $this->start_controls_section('section_items', [ 'label' => __('Items', 'elementor-dainguyen'), 'condition' => [ 'source' => 'manual' ] ]);
        $rep = new Repeater();
        $rep->add_control('image', [ 'label' => __('Image', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/service/service-img-1-1.jpg' ] ]);
        $rep->add_control('subtitle', [ 'label' => __('Subtitle', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'bds 01' ]);
        $rep->add_control('title', [ 'label' => __('Title', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'home service' ]);
        $rep->add_control('link', [ 'label' => __('Link', 'elementor-dainguyen'), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '#' ] ]);
        $rep->add_control('icon', [ 'label' => __('Icon', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/icon/service-icon-1-1.svg' ] ]);
        $rep->add_control('text', [ 'label' => __('Text', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'aweep & mopsd vacuum floor House Cleaners.' ]);
        $this->add_control('items', [ 'label' => __('Services', 'elementor-dainguyen'), 'type' => Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => [
            [ 'title' => 'home service' ], [ 'title' => 'Kitchen Clean' ], [ 'title' => 'Purification' ], [ 'title' => 'Bed & Mattres' ]
        ]]);
        $this->end_controls_section();

        $this->start_controls_section('section_shapes', [ 'label' => __('Shapes', 'elementor-dainguyen') ]);
        $this->add_control('shape_right_top', [ 'label' => __('Right Top', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/service-shape-1.png' ] ]);
        $this->add_control('shape_right_bottom', [ 'label' => __('Right Bottom', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/service-shape-2.png' ] ]);
        $this->add_control('shape_left_bottom', [ 'label' => __('Left Bottom', 'elementor-dainguyen'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => get_template_directory_uri() . '/assets/img/shapes/service-shape-3.png' ] ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $subtitle = $s['subtitle'] ?? '';
        $title = $s['title'] ?? '';
        $ds = [
            'slide' => (int)($s['slides_show'] ?? 4),
            'ml'    => (int)($s['ml_slides'] ?? 3),
            'lg'    => (int)($s['lg_slides'] ?? 3),
            'md'    => (int)($s['md_slides'] ?? 2),
            'auto'  => (!empty($s['autoplay']) && $s['autoplay']==='yes') ? 'true' : 'false',
            'arrows'=> (!empty($s['arrows']) && $s['arrows']==='yes') ? 'true' : 'false',
        ];

        echo '<section class="vs-service__layout1 space position-relative">';
        echo '  <div class="container custome-space-bottom">';
        echo '    <div class="row justify-content-center">';
        echo '      <div class="col-lg-6">';
        echo '        <div class="title-area text-center wow animate__fadeInUp title-anime animation-style5" data-wow-delay="0.25s">';
        if ($subtitle) echo '          <span class="sec-subtitle justify-content-center title-anime__title"> ' . esc_html($subtitle) . '</span>';
        if ($title) echo '          <h2 class="sec-title title-anime__title">' . esc_html($title) . '</h2>';
        echo '        </div>';
        echo '      </div>';
        echo '    </div>';

        echo '    <div class="row vs-carousel" data-slide-show="' . esc_attr($ds['slide']) . '" data-ml-slide-show="' . esc_attr($ds['ml']) . '" data-lg-slide-show="' . esc_attr($ds['lg']) . '" data-md-slide-show="' . esc_attr($ds['md']) . '" data-autoplay="' . esc_attr($ds['auto']) . '" data-arrows="' . esc_attr($ds['arrows']) . '">';

        $delays = [ '0.25s','0.45s','0.65s','0.85s','0.95s' ];
        $i=0;
        if (($s['source'] ?? 'cpt') === 'cpt') {
            $args = [
                'post_type' => 'service',
                'posts_per_page' => (int)($s['cpt_per_page'] ?? 8),
                'orderby' => $s['cpt_orderby'] ?? 'date',
                'order' => $s['cpt_order'] ?? 'DESC',
            ];
            if (!empty($s['cpt_categories'])) {
                $args['tax_query'] = [[
                    'taxonomy' => 'service_category',
                    'field' => 'term_id',
                    'terms' => array_map('intval', (array)$s['cpt_categories']),
                ]];
            }
            $q = new \WP_Query($args);
            if ($q->have_posts()) {
                while ($q->have_posts()) { $q->the_post();
                    $img = get_the_post_thumbnail_url(get_the_ID(), 'large');
                    $ttl = get_the_title();
                    $url = get_permalink();
                    $text = has_excerpt() ? get_the_excerpt() : wp_trim_words(wp_strip_all_tags(get_the_content('')), 18);
                    $terms = get_the_terms(get_the_ID(), 'service_category');
                    $sub = (!is_wp_error($terms) && !empty($terms)) ? $terms[0]->name : '';
                    $icon_meta_id = (int) get_post_meta(get_the_ID(), 'service_icon_id', true);
                    $icon = $icon_meta_id ? wp_get_attachment_url($icon_meta_id) : '';
                    if (!$icon) { $icon = !empty($s['default_icon']['url']) ? $s['default_icon']['url'] : ''; }
                    $delay = $delays[$i % count($delays)]; $i++;

                    echo '      <div class="col-lg-3 wow animate__fadeInUp" data-wow-delay="' . esc_attr($delay) . '">';
                    echo '        <div class="vs-service__style1">';
                    echo '          <div class="vs-service__img">';
                    if ($img) echo '            <a href="' . esc_url($url) . '"><img src="' . esc_url($img) . '" alt="Serevice Image"></a>';
                    echo '          </div>';
                    echo '          <div class="vs-service__body">';
                    echo '            <div class="vs-service__header">';
                    echo '              <div class="vs-service__content">';
                    if ($sub) echo '                <p class="vs-service__subtitle">' . esc_html($sub) . '</p>';
                    if ($ttl) echo '                <h2 class="vs-service__title h6"><a href="' . esc_url($url) . '">' . esc_html($ttl) . '</a></h2>';
                    echo '              </div>';
                    if ($icon) echo '              <div class="vs-service__icon"><img src="' . esc_url($icon) . '" alt="Service Icon"></div>';
                    echo '            </div>';
                    if ($text) echo '            <p class="vs-service__text">' . esc_html($text) . '</p>';
                    echo '          </div>';
                    echo '        </div>';
                    echo '      </div>';
                }
                wp_reset_postdata();
            }
        } elseif (!empty($s['items']) && is_array($s['items'])) {
            foreach ($s['items'] as $it) {
                $img = !empty($it['image']['url']) ? $it['image']['url'] : '';
                $sub = $it['subtitle'] ?? '';
                $ttl = $it['title'] ?? '';
                $url = isset($it['link']['url']) ? $it['link']['url'] : '#';
                $icon = !empty($it['icon']['url']) ? $it['icon']['url'] : '';
                $text = $it['text'] ?? '';
                $delay = $delays[$i % count($delays)]; $i++;

                echo '      <div class="col-lg-3 wow animate__fadeInUp" data-wow-delay="' . esc_attr($delay) . '">';
                echo '        <div class="vs-service__style1">';
                echo '          <div class="vs-service__img">';
                if ($img) echo '            <a href="' . esc_url($url) . '"><img src="' . esc_url($img) . '" alt="Serevice Image"></a>';
                echo '          </div>';
                echo '          <div class="vs-service__body">';
                echo '            <div class="vs-service__header">';
                echo '              <div class="vs-service__content">';
                if ($sub) echo '                <p class="vs-service__subtitle">' . esc_html($sub) . '</p>';
                if ($ttl) echo '                <h2 class="vs-service__title h6"><a href="' . esc_url($url) . '">' . esc_html($ttl) . '</a></h2>';
                echo '              </div>';
                if ($icon) echo '              <div class="vs-service__icon"><img src="' . esc_url($icon) . '" alt="Service Icon"></div>';
                echo '            </div>';
                if ($text) echo '            <p class="vs-service__text">' . esc_html($text) . '</p>';
                echo '          </div>';
                echo '        </div>';
                echo '      </div>';
            }
        }
        echo '    </div>';
        echo '  </div>';

        if (!empty($s['shape_right_top']['url'])) echo '  <span class="shape-mockup z-index-n1 d-xl-block d-none" style="right: 0; top: 0px;"><img src="' . esc_url($s['shape_right_top']['url']) . '" alt="counter element"></span>';
        if (!empty($s['shape_right_bottom']['url'])) echo '  <span class="shape-mockup z-index-n1 custom-sheap" style="right: 0; bottom: 0px;"><img src="' . esc_url($s['shape_right_bottom']['url']) . '" alt="counter element"></span>';
        if (!empty($s['shape_left_bottom']['url'])) echo '  <span class="shape-mockup z-index-n1 d-xl-block d-none" style="left: 0; bottom: 0px;" ><img src="' . esc_url($s['shape_left_bottom']['url']) . '" alt="counter element"></span>';
        echo '</section>';
    }
}
