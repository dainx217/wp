<?php
/**
 * Theme plugin manager: hướng dẫn cài plugin kèm theo khi kích hoạt theme.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('Dainguyen_Plugin_Manager')) {
    class Dainguyen_Plugin_Manager {
        /** @var array<string, array<string, mixed>> */
        private $plugins = [];

        public function __construct() {
            $this->plugins = $this->get_plugins();

            add_action('after_switch_theme', [$this, 'set_redirect_flag']);
            add_action('admin_init', [$this, 'maybe_redirect']);
            add_action('admin_menu', [$this, 'register_setup_page']);
            add_action('admin_init', [$this, 'handle_actions']);
            add_action('admin_notices', [$this, 'maybe_show_notice']);
        }

        /**
         * Danh sách plugin bắt buộc/khuyến nghị.
         *
         * @return array<string, array<string, mixed>>
         */
        private function get_plugins() {
            $bundled_dir = trailingslashit(get_theme_file_path('bundled'));

            $plugins = [
                'zing-phone' => [
                    'name'     => 'Zing Phone',
                    'file'     => 'zing-phone/zing-phone.php',
                    'source'   => $bundled_dir . 'zing-phone.zip',
                    'required' => true,
                    'type'     => 'bundled',
                ],
                'demo-import' => [
                    'name'     => 'Demo Import',
                    'file'     => 'demo-import/demo-import.php',
                    'source'   => $bundled_dir . 'demo-import.zip',
                    'required' => true,
                    'type'     => 'bundled',
                ],
                'elementor-dainguyen' => [
                    'name'     => 'Elementor Dainguyen Addon',
                    'file'     => 'elementor-dainguyen/elementor-dainguyen.php',
                    'source'   => $bundled_dir . 'elementor-dainguyen.zip',
                    'required' => true,
                    'type'     => 'bundled',
                ],
                'dainguyen-custom-post-type' => [
                    'name'     => 'Dainguyen Custom Post Types',
                    'file'     => 'dainguyen-custom-post-type/dainguyen-custom-post-type.php',
                    'source'   => $bundled_dir . 'dainguyen-custom-post-type.zip',
                    'required' => true,
                    'type'     => 'bundled',
                ],
                'contact-form-7' => [
                    'name'     => 'Contact Form 7',
                    'file'     => 'contact-form-7/wp-contact-form-7.php',
                    'source'   => 'repo',
                    'required' => true,
                    'type'     => 'repo',
                ],
                'elementor' => [
                    'name'     => 'Elementor',
                    'file'     => 'elementor/elementor.php',
                    'source'   => 'repo',
                    'required' => true,
                    'type'     => 'repo',
                ],
                'one-click-demo-import' => [
                    'name'     => 'One Click Demo Import',
                    'file'     => 'one-click-demo-import/one-click-demo-import.php',
                    'source'   => 'repo',
                    'required' => true,
                    'type'     => 'repo',
                ],
            ];

            /**
             * Cho phép filter danh sách plugin.
             */
            return apply_filters('dainguyen_required_plugins', $plugins);
        }

        public function set_redirect_flag() {
            if (!is_admin()) {
                return;
            }
            set_transient('dainguyen_theme_setup_redirect', 1, MINUTE_IN_SECONDS * 5);
        }

        public function maybe_redirect() {
            if (!is_admin()) {
                return;
            }
            if (!get_transient('dainguyen_theme_setup_redirect')) {
                return;
            }
            if (isset($_GET['activate-multi'])) { // phpcs:ignore WordPress.Security.NonceVerification
                return;
            }
            delete_transient('dainguyen_theme_setup_redirect');
            wp_safe_redirect(admin_url('themes.php?page=dainguyen-theme-setup'));
            exit;
        }

        public function register_setup_page() {
            add_theme_page(
                __('Cài đặt Theme Dainguyen', 'dainguyen'),
                __('Cài đặt Theme', 'dainguyen'),
                'manage_options',
                'dainguyen-theme-setup',
                [$this, 'render_setup_page']
            );
        }

        public function render_setup_page() {
            if (!current_user_can('install_plugins')) {
                wp_die(__('Bạn không có quyền truy cập trang này.', 'dainguyen'));
            }

            $plugins = $this->plugins;
            $statuses = $this->get_statuses();

            settings_errors('dainguyen_theme_setup');
            ?>
            <div class="wrap">
                <h1><?php esc_html_e('Thiết lập Theme Dainguyen', 'dainguyen'); ?></h1>
                <p><?php esc_html_e('Cài và kích hoạt các plugin bắt buộc sau đó import demo để có giao diện đầy đủ.', 'dainguyen'); ?></p>

                <table class="widefat fixed striped">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('Plugin', 'dainguyen'); ?></th>
                            <th><?php esc_html_e('Trạng thái', 'dainguyen'); ?></th>
                            <th><?php esc_html_e('Loại', 'dainguyen'); ?></th>
                            <th><?php esc_html_e('Bắt buộc', 'dainguyen'); ?></th>
                            <th><?php esc_html_e('Hành động', 'dainguyen'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($plugins as $slug => $plugin) :
                            $status = $statuses[$slug];
                            ?>
                            <tr>
                                <td><strong><?php echo esc_html($plugin['name']); ?></strong></td>
                                <td><?php echo esc_html($this->human_readable_status($status)); ?></td>
                                <td><?php echo esc_html($plugin['type'] === 'repo' ? __('WP.org', 'dainguyen') : __('Bundled', 'dainguyen')); ?></td>
                                <td><?php echo $plugin['required'] ? '<span class="dashicons dashicons-yes"></span>' : '<span class="dashicons dashicons-minus"></span>'; ?></td>
                                <td>
                                    <?php echo $this->render_actions($slug, $status); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <h2><?php esc_html_e('Bước tiếp theo: Import Demo', 'dainguyen'); ?></h2>
                <ol>
                    <li><?php esc_html_e('Sau khi các plugin bắt buộc đã kích hoạt, vào Appearance → Import Demo Data.', 'dainguyen'); ?></li>
                    <li><?php esc_html_e('Chọn “Dainguyen Demo” để import nội dung, widgets và customizer.', 'dainguyen'); ?></li>
                    <li><?php esc_html_e('Đợi hoàn tất (có thể mất vài phút).', 'dainguyen'); ?></li>
                </ol>
            </div>
            <?php
        }

        /**
         * @return array<string, string>
         */
        private function get_statuses() {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';

            $statuses = [];
            foreach ($this->plugins as $slug => $plugin) {
                if (is_plugin_active($plugin['file'])) {
                    $statuses[$slug] = 'active';
                } elseif ($this->is_plugin_installed($plugin['file'])) {
                    $statuses[$slug] = 'inactive';
                } else {
                    $statuses[$slug] = 'not-installed';
                }
            }
            return $statuses;
        }

        private function is_plugin_installed($plugin_file) {
            $plugin_dir = dirname($plugin_file);
            return file_exists(WP_PLUGIN_DIR . '/' . $plugin_dir);
        }

        private function human_readable_status($status) {
            switch ($status) {
                case 'active':
                    return __('Đã kích hoạt', 'dainguyen');
                case 'inactive':
                    return __('Đã cài, chưa kích hoạt', 'dainguyen');
                default:
                    return __('Chưa cài đặt', 'dainguyen');
            }
        }

        private function render_actions($slug, $status) {
            $base_url = admin_url('themes.php?page=dainguyen-theme-setup');
            $plugin = $this->plugins[$slug];

            if ('bundled' === $plugin['type'] && !file_exists($plugin['source'])) {
                return '<span class="button button-disabled">' . esc_html__('Thiếu file .zip', 'dainguyen') . '</span>';
            }

            if ($status === 'active') {
                return '<span class="button button-disabled">' . esc_html__('Hoàn tất', 'dainguyen') . '</span>';
            }

            $action = ($status === 'inactive') ? 'activate' : 'install';
            $url = wp_nonce_url(add_query_arg([
                'dainguyen-action' => $action,
                'plugin'          => $slug,
            ], $base_url), 'dainguyen_plugin_action_' . $action . '_' . $slug);

            $label = ($action === 'install') ? __('Cài và kích hoạt', 'dainguyen') : __('Kích hoạt', 'dainguyen');

            return '<a class="button button-primary" href="' . esc_url($url) . '">' . esc_html($label) . '</a>';
        }

        public function handle_actions() {
            if (!is_admin()) {
                return;
            }
            if (!isset($_GET['page']) || $_GET['page'] !== 'dainguyen-theme-setup') { // phpcs:ignore WordPress.Security.NonceVerification
                return;
            }
            if (empty($_GET['dainguyen-action']) || empty($_GET['plugin'])) { // phpcs:ignore WordPress.Security.NonceVerification
                return;
            }

            if (!current_user_can('install_plugins')) {
                return;
            }

            $action = sanitize_key(wp_unslash($_GET['dainguyen-action'])); // phpcs:ignore WordPress.Security.NonceVerification
            $slug   = sanitize_key(wp_unslash($_GET['plugin'])); // phpcs:ignore WordPress.Security.NonceVerification

            if (!isset($this->plugins[$slug])) {
                return;
            }

            if (!check_admin_referer('dainguyen_plugin_action_' . $action . '_' . $slug)) {
                wp_die(__('Nonce không hợp lệ. Vui lòng thử lại.', 'dainguyen'));
            }

            switch ($action) {
                case 'install':
                    $this->install_and_activate($slug);
                    break;
                case 'activate':
                    $this->activate($slug);
                    break;
                default:
                    break;
            }

            wp_safe_redirect(remove_query_arg(['dainguyen-action', 'plugin', '_wpnonce'], wp_get_referer() ?: admin_url('themes.php?page=dainguyen-theme-setup')));
            exit;
        }

        private function install_and_activate($slug) {
            $plugin = $this->plugins[$slug];

            require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
            require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
            require_once ABSPATH . 'wp-admin/includes/file.php';

            $skin = new Automatic_Upgrader_Skin([
                'skip_header_footer' => true,
            ]);
            $upgrader = new Plugin_Upgrader($skin);

            $result = null;

            if ('repo' === $plugin['source']) {
                $api = plugins_api('plugin_information', [
                    'slug'   => $slug,
                    'fields' => [
                        'sections' => false,
                    ],
                ]);
                if (is_wp_error($api)) {
                    $this->add_error($plugin['name'], $api->get_error_message());
                    return;
                }
                $result = $upgrader->install($api->download_link);
            } else {
                if (!file_exists($plugin['source'])) {
                    $this->add_error($plugin['name'], sprintf(esc_html__('Không tìm thấy file nguồn: %s', 'dainguyen'), esc_html($plugin['source'])));
                    return;
                }
                $result = $upgrader->install($plugin['source']);
            }

            if (is_wp_error($result)) {
                $this->add_error($plugin['name'], $result->get_error_message());
                return;
            }

            $this->activate($slug);
        }

        private function activate($slug) {
            $plugin = $this->plugins[$slug];

            require_once ABSPATH . 'wp-admin/includes/plugin.php';

            $result = activate_plugin($plugin['file']);
            if (is_wp_error($result)) {
                $this->add_error($plugin['name'], $result->get_error_message());
            } else {
                add_settings_error('dainguyen_theme_setup', 'dainguyen-' . $slug, sprintf(esc_html__('%s đã được kích hoạt.', 'dainguyen'), esc_html($plugin['name'])), 'updated');
            }
        }

        private function add_error($plugin_name, $message) {
            add_settings_error('dainguyen_theme_setup', 'dainguyen-error', sprintf(
                '%1$s: %2$s',
                esc_html($plugin_name),
                esc_html($message)
            ), 'error');
        }

        public function maybe_show_notice() {
            if (!current_user_can('install_plugins')) {
                return;
            }

            $statuses = $this->get_statuses();
            $missing = array_filter($statuses, function ($status) {
                return 'active' !== $status;
            });

            if (empty($missing)) {
                return;
            }

            $url = admin_url('themes.php?page=dainguyen-theme-setup');
            echo '<div class="notice notice-warning is-dismissible"><p>';
            echo esc_html__('Theme Dainguyen cần cài thêm plugin để hoạt động đầy đủ.', 'dainguyen') . ' ';
            echo '<a href="' . esc_url($url) . '">' . esc_html__('Cài ngay', 'dainguyen') . '</a>';
            echo '</p></div>';
        }
    }
}

new Dainguyen_Plugin_Manager();
