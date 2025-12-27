<?php
if (!defined('ABSPATH')) { exit; }

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class Elementor_Dainguyen_Contact_Layout1 extends Widget_Base {
    public function get_name() { return 'dainguyen_contact_layout1'; }
    public function get_title() { return __('DaiNguyen Contact Layout 1', 'elementor-dainguyen'); }
    public function get_icon() { return 'eicon-form-horizontal'; }
    public function get_categories() { return ['dainguyen']; }

    protected function register_controls() {
        // Left content
        $this->start_controls_section('section_left', [ 'label' => __('Left Content', 'elementor-dainguyen') ]);
        $this->add_control('subtitle', [ 'label' => __('Subtitle', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'CONTACT US' ]);
        $this->add_control('title', [ 'label' => __('Title', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Get in touch with us' ]);

        $this->add_control('address_label', [ 'label' => __('Address Label', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Address:' ]);
        $this->add_control('address_text', [ 'label' => __('Address Text', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'roda wQ 966 munich Express 70Germany, park lan, TX 7859' ]);
        $this->add_control('address_url', [ 'label' => __('Address URL', 'elementor-dainguyen'), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '#' ] ]);

        $this->add_control('phone_label', [ 'label' => __('Phone Label', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Customer Service :' ]);
        $this->add_control('phone_text', [ 'label' => __('Phone Text', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => '+9-555-888-679,  +9-666-888-679' ]);
        $this->add_control('email_label', [ 'label' => __('Email Label', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'careers  :' ]);
        $this->add_control('email_text', [ 'label' => __('Email Text', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'exemple@info.com' ]);

        $this->add_control('social_title', [ 'label' => __('Social Title', 'elementor-dainguyen'), 'type' => Controls_Manager::TEXT, 'default' => 'Follow Us :' ]);
        $this->add_control('social_x', [ 'label' => __('X (Twitter) URL', 'elementor-dainguyen'), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '#' ] ]);
        $this->add_control('social_linkedin', [ 'label' => __('LinkedIn URL', 'elementor-dainguyen'), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '#' ] ]);
        $this->add_control('social_instagram', [ 'label' => __('Instagram URL', 'elementor-dainguyen'), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '#' ] ]);
        $this->add_control('social_vimeo', [ 'label' => __('Vimeo URL', 'elementor-dainguyen'), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '#' ] ]);
        $this->end_controls_section();

        // Right form (CF7) — chọn form từ Contact Form 7
        $this->start_controls_section('section_form', [ 'label' => __('Form', 'elementor-dainguyen') ]);
        $cf7_options = [];
        if (post_type_exists('wpcf7_contact_form')) {
            $forms = get_posts([ 'post_type' => 'wpcf7_contact_form', 'numberposts' => -1 ]);
            if (!empty($forms)) {
                foreach ($forms as $f) { $cf7_options[$f->ID] = $f->post_title; }
            }
        }
        $this->add_control('cf7_form_id', [
            'label' => __('Select CF7 Form', 'elementor-dainguyen'),
            'type' => Controls_Manager::SELECT,
            'options' => $cf7_options,
            'description' => __('Chọn form từ Contact > Contact Forms. Nếu để trống sẽ dùng form đầu tiên tìm thấy.', 'elementor-dainguyen'),
        ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        echo '<section class="contact-layout1 space">';
        echo '  <div class="container">';
        echo '    <div class="row g-5 gx-60">';
        echo '      <div class="col-xl-5">';
        echo '        <div class="contact-style1">';
        echo '          <div class="title-area text-left  wow animate__fadeInUp animation-style2" data-wow-delay="0.25s">';
        if (!empty($s['subtitle'])) echo '            <span class="sec-subtitle left-shape justify-content-center title-anime__title">' . esc_html($s['subtitle']) . '</span>';
        if (!empty($s['title'])) echo '            <h2 class="sec-title title-anime__title">' . esc_html($s['title']) . '</h2>';
        echo '          </div>';

        echo '          <div class="contact-inner wow animate__fadeInUp" data-wow-delay="0.35s">';
        echo '            <div class="contact-address">';
        if (!empty($s['address_label'])) echo '              <span>' . esc_html($s['address_label']) . '</span>';
        $addr_url = !empty($s['address_url']['url']) ? $s['address_url']['url'] : '#';
        if (!empty($s['address_text'])) echo '              <a href="' . esc_url($addr_url) . '" class="address">' . esc_html($s['address_text']) . '</a>';
        echo '            </div>';

        echo '            <div class="contact-box">';
        echo '              <span class="contact-icon">';
        echo '                <i class="fa-light fa-phone-volume"></i>';
        echo '              </span>';
        echo '              <div class="contact-content">';
        if (!empty($s['phone_label'])) echo '                <h6 class="contact-title">' . esc_html($s['phone_label']) . '</h6>';
        if (!empty($s['phone_text'])) echo '                <p class="contact-text">' . esc_html($s['phone_text']) . '</p>';
        echo '              </div>';
        echo '            </div>';

        echo '            <div class="contact-box">';
        echo '              <span class="contact-icon">';
        echo '                <i class="fa-regular fa-envelope"></i>';
        echo '              </span>';
        echo '              <div class="contact-content">';
        if (!empty($s['email_label'])) echo '                <h6 class="contact-title">' . esc_html($s['email_label']) . '</h6>';
        if (!empty($s['email_text'])) echo '                <p class="contact-text">' . esc_html($s['email_text']) . '</p>';
        echo '              </div>';
        echo '            </div>';
        echo '          </div>';

        echo '          <div class="social-style2 wow animate__fadeInUp" data-wow-delay="0.45s">';
        if (!empty($s['social_title'])) echo '            <span class="social-title">' . esc_html($s['social_title']) . '</span>';
        echo '            <div class="social-icon">';
        if (!empty($s['social_x']['url'])) echo '              <a href="' . esc_url($s['social_x']['url']) . '"><i class="fa-brands fa-x-twitter"></i></a>';
        if (!empty($s['social_linkedin']['url'])) echo '              <a href="' . esc_url($s['social_linkedin']['url']) . '"><i class="fab fa-linkedin-in"></i></a>';
        if (!empty($s['social_instagram']['url'])) echo '              <a href="' . esc_url($s['social_instagram']['url']) . '"><i class="fab fa-instagram"></i></a>';
        if (!empty($s['social_vimeo']['url'])) echo '              <a href="' . esc_url($s['social_vimeo']['url']) . '"><i class="fa-brands fa-vimeo-v"></i></a>';
        echo '            </div>';
        echo '          </div>';
        echo '        </div>';
        echo '      </div>';

        echo '      <div class="col-xl-7">';
        echo '        <div class="form-style2 wow animate__fadeInUp" data-wow-delay="0.55s">';
        echo '          <div class="vs-comment-form">';
        echo '            <div id="respond">';
        // Render CF7 theo lựa chọn; nếu trống, tự động lấy form đầu tiên
        $form_shortcode = '';
        $chosen_id = !empty($s['cf7_form_id']) ? intval($s['cf7_form_id']) : 0;
        if ($chosen_id) {
            $form_shortcode = '[contact-form-7 id="' . $chosen_id . '"]';
        } elseif (post_type_exists('wpcf7_contact_form')) {
            $forms = get_posts([ 'post_type' => 'wpcf7_contact_form', 'numberposts' => 1 ]);
            if (!empty($forms)) { $form_shortcode = '[contact-form-7 id="' . intval($forms[0]->ID) . '"]'; }
        }
        if ($form_shortcode) {
            echo do_shortcode($form_shortcode);
        } else {
            echo '<div class="notice"><p>' . esc_html__('No Contact Form 7 form found. Please create one.', 'elementor-dainguyen') . '</p></div>';
        }
        echo '            </div>';
        echo '          </div>';
        echo '        </div>';
        echo '      </div>';

        echo '    </div>';
        echo '  </div>';
        echo '</section>';
    }
}
