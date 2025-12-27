<?php
/*
Plugin Name: DaiNguyen Custom Post Types
Description: Registers custom post types: Services and Projects for DaiNguyen site.
Version: 0.1.0
Requires at least: 6.0
Requires PHP: 7.4
Author: MBS
Text Domain: dainguyen-cpt
*/

if (!defined('ABSPATH')) { exit; }

define('DNCPT_FILE', __FILE__);

function dncpt_register_types() {
    // Services CPT
    $service_labels = [
        'name' => __('Services', 'dainguyen-cpt'),
        'singular_name' => __('Service', 'dainguyen-cpt'),
        'menu_name' => __('Services', 'dainguyen-cpt'),
        'name_admin_bar' => __('Service', 'dainguyen-cpt'),
        'add_new' => __('Add New', 'dainguyen-cpt'),
        'add_new_item' => __('Add New Service', 'dainguyen-cpt'),
        'edit_item' => __('Edit Service', 'dainguyen-cpt'),
        'new_item' => __('New Service', 'dainguyen-cpt'),
        'view_item' => __('View Service', 'dainguyen-cpt'),
        'search_items' => __('Search Services', 'dainguyen-cpt'),
        'not_found' => __('No services found', 'dainguyen-cpt'),
        'not_found_in_trash' => __('No services found in Trash', 'dainguyen-cpt'),
    ];
    register_post_type('service', [
        'labels' => $service_labels,
        'public' => true,
        'has_archive' => true,
        'rewrite' => [ 'slug' => 'services', 'with_front' => false ],
        'supports' => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions' ],
        'menu_icon' => 'dashicons-broom',
        'show_in_rest' => true,
    ]);

    // Service Category taxonomy
    $svc_tax_labels = [
        'name' => __('Service Categories', 'dainguyen-cpt'),
        'singular_name' => __('Service Category', 'dainguyen-cpt'),
        'search_items' => __('Search Categories', 'dainguyen-cpt'),
        'all_items' => __('All Categories', 'dainguyen-cpt'),
        'edit_item' => __('Edit Category', 'dainguyen-cpt'),
        'update_item' => __('Update Category', 'dainguyen-cpt'),
        'add_new_item' => __('Add New Category', 'dainguyen-cpt'),
        'new_item_name' => __('New Category Name', 'dainguyen-cpt'),
        'menu_name' => __('Service Categories', 'dainguyen-cpt'),
    ];
    register_taxonomy('service_category', ['service'], [
        'labels' => $svc_tax_labels,
        'public' => true,
        'hierarchical' => true,
        'rewrite' => [ 'slug' => 'service-category', 'with_front' => false ],
        'show_in_rest' => true,
    ]);

    // Projects CPT
    $project_labels = [
        'name' => __('Projects', 'dainguyen-cpt'),
        'singular_name' => __('Project', 'dainguyen-cpt'),
        'menu_name' => __('Projects', 'dainguyen-cpt'),
        'name_admin_bar' => __('Project', 'dainguyen-cpt'),
        'add_new' => __('Add New', 'dainguyen-cpt'),
        'add_new_item' => __('Add New Project', 'dainguyen-cpt'),
        'edit_item' => __('Edit Project', 'dainguyen-cpt'),
        'new_item' => __('New Project', 'dainguyen-cpt'),
        'view_item' => __('View Project', 'dainguyen-cpt'),
        'search_items' => __('Search Projects', 'dainguyen-cpt'),
        'not_found' => __('No projects found', 'dainguyen-cpt'),
        'not_found_in_trash' => __('No projects found in Trash', 'dainguyen-cpt'),
    ];
    register_post_type('project', [
        'labels' => $project_labels,
        'public' => true,
        'has_archive' => true,
        'rewrite' => [ 'slug' => 'projects', 'with_front' => false ],
        'supports' => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions' ],
        'menu_icon' => 'dashicons-portfolio',
        'show_in_rest' => true,
    ]);

    // Project Category taxonomy
    $prj_tax_labels = [
        'name' => __('Project Categories', 'dainguyen-cpt'),
        'singular_name' => __('Project Category', 'dainguyen-cpt'),
        'search_items' => __('Search Categories', 'dainguyen-cpt'),
        'all_items' => __('All Categories', 'dainguyen-cpt'),
        'edit_item' => __('Edit Category', 'dainguyen-cpt'),
        'update_item' => __('Update Category', 'dainguyen-cpt'),
        'add_new_item' => __('Add New Category', 'dainguyen-cpt'),
        'new_item_name' => __('New Category Name', 'dainguyen-cpt'),
        'menu_name' => __('Project Categories', 'dainguyen-cpt'),
    ];
    register_taxonomy('project_category', ['project'], [
        'labels' => $prj_tax_labels,
        'public' => true,
        'hierarchical' => true,
        'rewrite' => [ 'slug' => 'project-category', 'with_front' => false ],
        'show_in_rest' => true,
    ]);
    // Mau CPT
    $mau_labels = [
        'name' => __('Mau', 'dainguyen-cpt'),
        'singular_name' => __('Mau', 'dainguyen-cpt'),
        'menu_name' => __('Mau', 'dainguyen-cpt'),
        'name_admin_bar' => __('Mau', 'dainguyen-cpt'),
        'add_new' => __('Add New', 'dainguyen-cpt'),
        'add_new_item' => __('Add New Mau', 'dainguyen-cpt'),
        'edit_item' => __('Edit Mau', 'dainguyen-cpt'),
        'new_item' => __('New Mau', 'dainguyen-cpt'),
        'view_item' => __('View Mau', 'dainguyen-cpt'),
        'search_items' => __('Search Mau', 'dainguyen-cpt'),
        'not_found' => __('No mau found', 'dainguyen-cpt'),
        'not_found_in_trash' => __('No mau found in Trash', 'dainguyen-cpt'),
    ];
    register_post_type('mau', [
        'labels' => $mau_labels,
        'public' => true,
        'has_archive' => false,
        'rewrite' => [ 'slug' => 'mau', 'with_front' => false ],
        'supports' => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
        'menu_icon' => 'dashicons-format-quote',
        'show_in_rest' => true,
    ]);

    // Mau Category taxonomy
    $mau_tax_labels = [
        'name' => __('Mau Categories', 'dainguyen-cpt'),
        'singular_name' => __('Mau Category', 'dainguyen-cpt'),
        'search_items' => __('Search Categories', 'dainguyen-cpt'),
        'all_items' => __('All Categories', 'dainguyen-cpt'),
        'edit_item' => __('Edit Category', 'dainguyen-cpt'),
        'update_item' => __('Update Category', 'dainguyen-cpt'),
        'add_new_item' => __('Add New Category', 'dainguyen-cpt'),
        'new_item_name' => __('New Category Name', 'dainguyen-cpt'),
        'menu_name' => __('Mau Categories', 'dainguyen-cpt'),
    ];
    register_taxonomy('mau_category', ['mau'], [
        'labels' => $mau_tax_labels,
        'public' => true,
        'hierarchical' => true,
        'rewrite' => [ 'slug' => 'mau-category', 'with_front' => false ],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'dncpt_register_types');

// Flush permalinks on activation/deactivation
function dncpt_activate() {
    dncpt_register_types();
    flush_rewrite_rules();
}
register_activation_hook(DNCPT_FILE, 'dncpt_activate');

function dncpt_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook(DNCPT_FILE, 'dncpt_deactivate');

// Service Icon meta box (icon per service)
function dncpt_add_service_meta_box() {
    add_meta_box(
        'dncpt_service_icon',
        __('Service Icon', 'dainguyen-cpt'),
        'dncpt_render_service_icon_meta_box',
        'service',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'dncpt_add_service_meta_box');

function dncpt_render_service_icon_meta_box($post) {
    wp_nonce_field('dncpt_service_icon_nonce', 'dncpt_service_icon_nonce_field');
    $icon_id = (int) get_post_meta($post->ID, 'service_icon_id', true);
    $img_url = $icon_id ? wp_get_attachment_image_url($icon_id, 'thumbnail') : '';
    echo '<div id="dncpt-service-icon-wrap">';
    echo $img_url ? '<img id="dncpt-service-icon-preview" src="' . esc_url($img_url) . '" style="max-width:100%;height:auto;display:block;margin-bottom:8px;" />' : '<img id="dncpt-service-icon-preview" src="" style="display:none;max-width:100%;height:auto;margin-bottom:8px;" />';
    echo '<input type="hidden" id="dncpt-service-icon-id" name="dncpt_service_icon_id" value="' . esc_attr($icon_id) . '" />';
    echo '<button type="button" class="button" id="dncpt-service-icon-choose">' . esc_html__('Choose Icon', 'dainguyen-cpt') . '</button> ';
    echo '<button type="button" class="button" id="dncpt-service-icon-remove" ' . ($icon_id ? '' : 'style="display:none;"') . '>' . esc_html__('Remove', 'dainguyen-cpt') . '</button>';
    echo '</div>';
    ?>
    <script type="text/javascript">
    (function($){
        $(function(){
            var frame;
            $('#dncpt-service-icon-choose').on('click', function(e){
                e.preventDefault();
                if (frame) { frame.open(); return; }
                frame = wp.media({ title: '<?php echo esc_js(__('Select Icon', 'dainguyen-cpt')); ?>', button: { text: '<?php echo esc_js(__('Use this icon', 'dainguyen-cpt')); ?>' }, multiple: false });
                frame.on('select', function(){
                    var attachment = frame.state().get('selection').first().toJSON();
                    $('#dncpt-service-icon-id').val(attachment.id);
                    $('#dncpt-service-icon-preview').attr('src', attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url).show();
                    $('#dncpt-service-icon-remove').show();
                });
                frame.open();
            });
            $('#dncpt-service-icon-remove').on('click', function(e){
                e.preventDefault();
                $('#dncpt-service-icon-id').val('');
                $('#dncpt-service-icon-preview').hide();
                $(this).hide();
            });
        });
    })(jQuery);
    </script>
    <?php
}

function dncpt_save_service_meta($post_id) {
    if (!isset($_POST['dncpt_service_icon_nonce_field']) || !wp_verify_nonce($_POST['dncpt_service_icon_nonce_field'], 'dncpt_service_icon_nonce')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) { return; }
    if (!current_user_can('edit_post', $post_id)) { return; }
    $icon_id = isset($_POST['dncpt_service_icon_id']) ? absint($_POST['dncpt_service_icon_id']) : 0;
    if ($icon_id) {
        update_post_meta($post_id, 'service_icon_id', $icon_id);
    } else {
        delete_post_meta($post_id, 'service_icon_id');
    }
}
add_action('save_post_service', 'dncpt_save_service_meta');

function dncpt_admin_enqueue_media($hook){
    // Ensure media uploader scripts available on service edit screen
    if (in_array($hook, ['post-new.php','post.php'], true)) {
        $screen = get_current_screen();
        if ($screen && $screen->post_type === 'service') {
            wp_enqueue_media();
        }
    }
}
add_action('admin_enqueue_scripts', 'dncpt_admin_enqueue_media');

// Allow SVG upload (admin only) so you can pick SVG icons
function dncpt_allow_svg_upload($mimes) {
    if (current_user_can('manage_options')) {
        $mimes['svg'] = 'image/svg+xml';
        $mimes['svgz'] = 'image/svg+xml';
    }
    return $mimes;
}
add_filter('upload_mimes', 'dncpt_allow_svg_upload');

// Ensure WP recognizes SVG mime/extension
function dncpt_fix_svg_filetype($data, $file, $filename, $mimes) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    if (in_array($ext, ['svg','svgz'], true)) {
        $data['ext'] = 'svg';
        $data['type'] = 'image/svg+xml';
    }
    return $data;
}
add_filter('wp_check_filetype_and_ext', 'dncpt_fix_svg_filetype', 10, 4);
