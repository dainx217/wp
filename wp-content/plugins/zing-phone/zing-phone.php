<?php
/*
Plugin Name: Zing Phone
Description: Nút gọi điện nổi có thể tùy chỉnh màu sắc, số điện thoại, vị trí trái/phải. Trên desktop hiển thị số, mobile ẩn số.
Version: 1.0.0
Author: Codex CLI
Text Domain: zing-phone
*/

if (!defined('ABSPATH')) {
    exit;
}

class Zing_Phone_Plugin {
    const OPTION_KEY = 'zing_phone_options';

    public function __construct() {
        add_action('admin_init', [$this, 'register_settings']);
        add_action('admin_menu', [$this, 'add_settings_page']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('wp_footer', [$this, 'render_widget']);

        register_activation_hook(__FILE__, [__CLASS__, 'activate']);
    }

    public static function activate() {
        $defaults = [
            'phone_number' => '',
            'bg_color' => '#12b886',
            'text_color' => '#ffffff',
            'position' => 'right', // left|right
        ];
        $current = get_option(self::OPTION_KEY);
        if (!is_array($current)) {
            update_option(self::OPTION_KEY, $defaults);
        } else {
            update_option(self::OPTION_KEY, wp_parse_args($current, $defaults));
        }
    }

    public function register_settings() {
        register_setting(self::OPTION_KEY, self::OPTION_KEY, [
            'type' => 'array',
            'sanitize_callback' => [$this, 'sanitize_options'],
            'default' => [
                'phone_number' => '',
                'bg_color' => '#12b886',
                'text_color' => '#ffffff',
                'position' => 'right',
            ],
        ]);

        add_settings_section(
            'zing_phone_main',
            esc_html__('Cài đặt Zing Phone', 'zing-phone'),
            function () {
                echo '<p>' . esc_html__('Tùy chỉnh nút gọi nổi: màu sắc, số điện thoại, vị trí.', 'zing-phone') . '</p>';
            },
            self::OPTION_KEY
        );

        add_settings_field(
            'phone_number',
            esc_html__('Số điện thoại', 'zing-phone'),
            [$this, 'field_phone_number'],
            self::OPTION_KEY,
            'zing_phone_main'
        );

        add_settings_field(
            'bg_color',
            esc_html__('Màu nền nút', 'zing-phone'),
            [$this, 'field_bg_color'],
            self::OPTION_KEY,
            'zing_phone_main'
        );

        add_settings_field(
            'text_color',
            esc_html__('Màu chữ số', 'zing-phone'),
            [$this, 'field_text_color'],
            self::OPTION_KEY,
            'zing_phone_main'
        );

        add_settings_field(
            'position',
            esc_html__('Vị trí', 'zing-phone'),
            [$this, 'field_position'],
            self::OPTION_KEY,
            'zing_phone_main'
        );
    }

    public function add_settings_page() {
        add_options_page(
            esc_html__('Zing Phone', 'zing-phone'),
            esc_html__('Zing Phone', 'zing-phone'),
            'manage_options',
            self::OPTION_KEY,
            [$this, 'render_settings_page']
        );
    }

    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        echo '<div class="wrap">';
        echo '<h1>' . esc_html__('Zing Phone', 'zing-phone') . '</h1>';
        echo '<form method="post" action="options.php">';
        settings_fields(self::OPTION_KEY);
        do_settings_sections(self::OPTION_KEY);
        submit_button();
        echo '</form>';
        echo '</div>';
    }

    public function field_phone_number() {
        $options = $this->get_options();
        printf(
            '<input type="text" name="%1$s[phone_number]" value="%2$s" class="regular-text" placeholder="0123456789" />',
            esc_attr(self::OPTION_KEY),
            esc_attr($options['phone_number'])
        );
        echo '<p class="description">' . esc_html__('Nhập số điện thoại để gọi. Ví dụ: 0901234567 hoặc +84901234567', 'zing-phone') . '</p>';
    }

    public function field_bg_color() {
        $options = $this->get_options();
        printf(
            '<input type="text" class="zing-color-picker" data-default-color="#12b886" name="%1$s[bg_color]" value="%2$s" />',
            esc_attr(self::OPTION_KEY),
            esc_attr($options['bg_color'])
        );
    }

    public function field_text_color() {
        $options = $this->get_options();
        printf(
            '<input type="text" class="zing-color-picker" data-default-color="#ffffff" name="%1$s[text_color]" value="%2$s" />',
            esc_attr(self::OPTION_KEY),
            esc_attr($options['text_color'])
        );
    }

    public function field_position() {
        $options = $this->get_options();
        $value = isset($options['position']) ? $options['position'] : 'right';
        echo '<label><input type="radio" name="' . esc_attr(self::OPTION_KEY) . '[position]" value="left" ' . checked($value, 'left', false) . '> ' . esc_html__('Trái', 'zing-phone') . '</label> ';
        echo '<label style="margin-left:16px"><input type="radio" name="' . esc_attr(self::OPTION_KEY) . '[position]" value="right" ' . checked($value, 'right', false) . '> ' . esc_html__('Phải', 'zing-phone') . '</label>';
    }

    public function sanitize_options($input) {
        $out = [];
        $out['phone_number'] = isset($input['phone_number']) ? sanitize_text_field($input['phone_number']) : '';
        $out['bg_color'] = isset($input['bg_color']) ? $this->sanitize_color($input['bg_color']) : '#12b886';
        $out['text_color'] = isset($input['text_color']) ? $this->sanitize_color($input['text_color']) : '#ffffff';
        $out['position'] = (isset($input['position']) && in_array($input['position'], ['left','right'], true)) ? $input['position'] : 'right';
        return $out;
    }

    private function sanitize_color($color) {
        $color = trim($color);
        if (preg_match('/^#([A-Fa-f0-9]{3}){1,2}$/', $color)) {
            return $color;
        }
        return '#000000';
    }

    private function get_options() {
        $defaults = [
            'phone_number' => '',
            'bg_color' => '#12b886',
            'text_color' => '#ffffff',
            'position' => 'right',
        ];
        $opts = get_option(self::OPTION_KEY, []);
        if (!is_array($opts)) {
            $opts = [];
        }
        return wp_parse_args($opts, $defaults);
    }

    public function enqueue_assets() {
        if (is_admin()) {
            wp_enqueue_style('wp-color-picker');
            wp_enqueue_script('wp-color-picker');
            add_action('admin_print_footer_scripts', function () {
                echo '<script>jQuery(function($){ $(".zing-color-picker").wpColorPicker(); });</script>';
            });
            return;
        }
        $ver = '1.0.0';
        wp_enqueue_style('zing-phone', plugin_dir_url(__FILE__) . 'assets/zing-phone.css', [], $ver);
    }

    public function render_widget() {
        if (is_admin()) {
            return;
        }
        $opts = $this->get_options();
        $number_display = trim($opts['phone_number']);
        if ($number_display === '') {
            return; // Không hiển thị nếu chưa cấu hình số
        }

        $tel_number = preg_replace('/[^0-9+]/', '', $number_display);
        $pos_class = ($opts['position'] === 'left') ? 'zp-pos-left' : 'zp-pos-right';
        $bg = esc_attr($opts['bg_color']);
        $text = esc_attr($opts['text_color']);

        echo '<div class="zp-floating ' . esc_attr($pos_class) . '" style="--zp-bg:' . $bg . ';--zp-text:' . $text . ';">';
        echo '<a class="zp-link" href="tel:' . esc_attr($tel_number) . '" aria-label="' . esc_attr__('Gọi điện', 'zing-phone') . '">';
        echo '<span class="zp-icon" aria-hidden="true">' . $this->get_phone_svg() . '</span>';
        echo '<span class="zp-number">' . esc_html($number_display) . '</span>';
        echo '</a>';
        echo '</div>';
    }

    private function get_phone_svg() {
        // Simple phone SVG icon (no external dependency)
        return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'
            . '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.08 4.18 2 2 0 0 1 4.06 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.77.62 2.6a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.47-1.47a2 2 0 0 1 2.11-.45c.83.29 1.7.5 2.6.62A2 2 0 0 1 22 16.92z" fill="currentColor"/></svg>';
    }
}

new Zing_Phone_Plugin();

