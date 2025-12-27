<?php
/*
Plugin Name: Demo Import
Description: Registers the bundled demo for One Click Demo Import and runs post-import setup (menus, homepage, media).
Version: 1.1.0
Author: Codex CLI
Text Domain: demo-import
*/

if (!defined('ABSPATH')) {
    exit;
}

class Demo_Import_Plugin {
    public function __construct() {
        add_action('admin_notices', [$this, 'maybe_notice_missing_ocdi']);
        add_action('plugins_loaded', [$this, 'init_ocdi_hooks']);
    }

    public function init_ocdi_hooks() {
        if (!$this->is_ocdi_active()) {
            return;
        }

        add_filter('ocdi/import_files', [$this, 'ocdi_import_files']);
        add_action('ocdi/after_import', [$this, 'ocdi_after_import']);
        add_filter('ocdi/confirmation_message', [$this, 'custom_confirmation_message']);
    }

    private function is_ocdi_active() {
        return class_exists('OCDI\OneClickDemoImport') || defined('OCDI_VERSION');
    }

    public function maybe_notice_missing_ocdi() {
        if (!current_user_can('install_plugins')) {
            return;
        }
        if ($this->is_ocdi_active()) {
            return;
        }

        $url = esc_url(admin_url('plugin-install.php?s=One%20Click%20Demo%20Import&tab=search&type=term'));
        echo '<div class="notice notice-info is-dismissible"><p>'
            . esc_html__('Demo Import: please install the "One Click Demo Import" plugin to use the one-click demo.', 'demo-import')
            . ' <a href="' . $url . '" target="_blank">' . esc_html__('Install now', 'demo-import') . '</a>'
            . '</p></div>';
    }

    public function ocdi_import_files() {
        $theme_dir = trailingslashit(get_stylesheet_directory());
        $content   = $theme_dir . 'demo/content.xml';
        $widgets   = $theme_dir . 'demo/widgets.wie';
        $customizer = $theme_dir . 'demo/customizer.dat';

        $missing = [];
        foreach ([
            'content.xml'     => $content,
            'widgets.wie'     => $widgets,
            'customizer.dat'  => $customizer,
        ] as $label => $path) {
            if (!file_exists($path)) {
                $missing[] = $label;
            }
        }

        $notice = $missing
            ? sprintf(esc_html__('Missing files: %s. Place them inside /demo/.', 'demo-import'), esc_html(implode(', ', $missing)))
            : esc_html__('Ready to import. Click Import and wait for completion.', 'demo-import');

        return [[
            'import_file_name'            => 'Dainguyen Demo',
            'categories'                  => ['dainguyen'],
            'local_import_file'           => $content,
            'local_import_widget_file'    => $widgets,
            'local_import_customizer_file'=> $customizer,
            'import_preview_image_url'    => '',
            'import_notice'               => $notice,
        ]];
    }

    public function ocdi_after_import() {
        $this->assign_menus();
        $this->assign_pages();
        $this->maybe_copy_demo_media();
        flush_rewrite_rules();
    }

    public function custom_confirmation_message($default) {
        $extra = '<p><strong>' . esc_html__('Next steps:', 'demo-import') . '</strong></p>';
        $extra .= '<ol>';
        $extra .= '<li>' . esc_html__('Review the homepage, blog, service, project, and contact pages.', 'demo-import') . '</li>';
        $extra .= '<li>' . esc_html__('Adjust theme options or Elementor content as needed.', 'demo-import') . '</li>';
        $extra .= '<li>' . esc_html__('If any image is missing, rerun the import or copy it from demo/media/.', 'demo-import') . '</li>';
        $extra .= '</ol>';
        return $default . $extra;
    }

    private function assign_menus() {
        $locations = get_theme_mod('nav_menu_locations');
        if (!is_array($locations)) {
            $locations = [];
        }

        $menus = wp_get_nav_menus();
        $find_menu_id = function (array $names) use ($menus) {
            foreach ($names as $name) {
                foreach ($menus as $menu) {
                    if (strcasecmp($menu->name, $name) === 0) {
                        return (int) $menu->term_id;
                    }
                }
            }
            return 0;
        };

        $primary = $find_menu_id(['Primary Menu', 'Primary', 'Main Menu', 'Menu Chinh']);
        $footer  = $find_menu_id(['Footer Menu', 'Footer', 'Menu Footer']);

        if ($primary) {
            $locations['primary'] = $primary;
        }
        if ($footer) {
            $locations['footer'] = $footer;
        }

        set_theme_mod('nav_menu_locations', $locations);
    }

    private function assign_pages() {
        $home = $this->locate_page(['Home', 'Trang chủ'], ['home', 'trang-chu']);
        $blog = $this->locate_page(['Blog', 'Tin tức'], ['blog', 'tin-tuc']);

        if ($home || $blog) {
            update_option('show_on_front', 'page');
            if ($home) {
                update_option('page_on_front', $home->ID);
            }
            if ($blog) {
                update_option('page_for_posts', $blog->ID);
            }
        }
    }

    private function locate_page(array $titles, array $slugs) {
        foreach ($titles as $title) {
            $page = get_page_by_title($title);
            if ($page instanceof WP_Post) {
                return $page;
            }
        }
        foreach ($slugs as $slug) {
            $page = get_page_by_path($slug);
            if ($page instanceof WP_Post) {
                return $page;
            }
        }
        return null;
    }

    private function maybe_copy_demo_media() {
        $demo_media_dir = trailingslashit(get_stylesheet_directory()) . 'demo/media';
        if (!is_dir($demo_media_dir)) {
            return;
        }

        $upload_dir = wp_upload_dir();
        if (!empty($upload_dir['error'])) {
            return;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($demo_media_dir, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $fileinfo) {
            if (!$fileinfo->isFile()) {
                continue;
            }

            $relative = str_replace($demo_media_dir, '', $fileinfo->getPathname());
            $relative = ltrim(str_replace('\\', '/', $relative), '/');

            $destination = trailingslashit($upload_dir['basedir']) . $relative;
            $destination_dir = dirname($destination);

            if (!file_exists($destination)) {
                wp_mkdir_p($destination_dir);
                copy($fileinfo->getPathname(), $destination);
            }
        }
    }
}

new Demo_Import_Plugin();
