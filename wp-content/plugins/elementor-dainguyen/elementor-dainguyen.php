<?php
/*
Plugin Name: Elementor DaiNguyen
Description: Custom Elementor widgets for DaiNguyen theme (Hero, Counter, About, Service).
Version: 0.1.0
Requires at least: 6.0
Requires PHP: 7.4
Author: MBS
Text Domain: elementor-dainguyen
*/

if (!defined('ABSPATH')) { exit; }

define('EDN_PLUGIN_FILE', __FILE__);
define('EDN_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('EDN_PLUGIN_URL', plugin_dir_url(__FILE__));
// Extra registrations (separate file to keep main tidy)

add_action('plugins_loaded', function () {
    load_plugin_textdomain('elementor-dainguyen', false, dirname(plugin_basename(__FILE__)) . '/languages');
});

add_action('plugins_loaded', function () {
    if (!did_action('elementor/loaded')) {
        add_action('admin_notices', function () {
            echo '<div class="notice notice-error"><p>' . esc_html__('Elementor DaiNguyen requires Elementor to be installed and activated.', 'elementor-dainguyen') . '</p></div>';
        });
        return;
    }
});

add_action('elementor/elements/categories_registered', function ($elements_manager) {
    $elements_manager->add_category('dainguyen', [
        'title' => __('DaiNguyen', 'elementor-dainguyen'),
        'icon'  => 'fa fa-plug',
    ]);
});

add_action('elementor/widgets/register', function ($widgets_manager) {
    require_once EDN_PLUGIN_DIR . 'inc/widgets/class-hero-layout1.php';
    $widgets_manager->register(new \Elementor_Dainguyen_Hero_Layout1());

    require_once EDN_PLUGIN_DIR . 'inc/widgets/class-counter-layout1.php';
    $widgets_manager->register(new \Elementor_Dainguyen_Counter_Layout1());

    require_once EDN_PLUGIN_DIR . 'inc/widgets/class-about-layout1.php';
    $widgets_manager->register(new \Elementor_Dainguyen_About_Layout1());

    require_once EDN_PLUGIN_DIR . 'inc/widgets/class-service-layout1.php';
    $widgets_manager->register(new \Elementor_Dainguyen_Service_Layout1());

    require_once EDN_PLUGIN_DIR . 'inc/widgets/class-client-layout1.php';
    $widgets_manager->register(new \Elementor_Dainguyen_Client_Layout1());

    require_once EDN_PLUGIN_DIR . 'inc/widgets/class-team-layout1.php';
    $widgets_manager->register(new \Elementor_Dainguyen_Team_Layout1());

    require_once EDN_PLUGIN_DIR . 'inc/widgets/class-testimonial-layout1.php';
    $widgets_manager->register(new \Elementor_Dainguyen_Testimonial_Layout1());

    require_once EDN_PLUGIN_DIR . 'inc/widgets/class-blog-layout1.php';
    $widgets_manager->register(new \Elementor_Dainguyen_Blog_Layout1());

    require_once EDN_PLUGIN_DIR . 'inc/widgets/class-about-faq-layout1.php';
    $widgets_manager->register(new \Elementor_Dainguyen_About_Faq_Layout1());

    require_once EDN_PLUGIN_DIR . 'inc/widgets/class-sponsor-layout1.php';
    $widgets_manager->register(new \Elementor_Dainguyen_Sponsor_Layout1());

    require_once EDN_PLUGIN_DIR . 'inc/widgets/class-contact-layout1.php';
    $widgets_manager->register(new \Elementor_Dainguyen_Contact_Layout1());

    require_once EDN_PLUGIN_DIR . 'inc/widgets/class-mau-layout1.php';
    $widgets_manager->register(new \Elementor_Dainguyen_Mau_Layout1());
});
