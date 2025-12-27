<?php
/**
 * DaiNguyen theme functions
 */

if (!defined('ABSPATH')) {
    exit;
}

// dùng giao diện soạn thảo cổ điển
add_filter('use_block_editor_for_post', '__return_false');
add_filter('gutenberg_use_widgets_block_editor', '__return_false');
add_filter('use_widgets_block_editor', '__return_false');

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    // small thumbs for sidebar recent posts
    add_image_size('dainguyen_sidebar_thumb', 60, 60, true);
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-width'  => true,
        'flex-height' => true,
    ]);
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
    add_theme_support('responsive-embeds');
    register_nav_menus([
        'primary' => __('Primary Menu', 'dainguyen'),
        'footer'  => __('Footer Menu', 'dainguyen'),
    ]);
    load_theme_textdomain('dainguyen', get_template_directory() . '/languages');
});

add_action('wp_enqueue_scripts', function () {
    $ver = wp_get_theme()->get('Version');

    // Theme-local assets
    $base = get_template_directory_uri() . '/assets';
    wp_enqueue_style('dainguyen-bootstrap', $base . '/css/bootstrap.min.css', [], $ver);
    wp_enqueue_style('dainguyen-fontawesome', $base . '/css/fontawesome.min.css', [], $ver);
    wp_enqueue_style('dainguyen-magnific', $base . '/css/magnific-popup.min.css', [], $ver);
    wp_enqueue_style('dainguyen-slick', $base . '/css/slick.min.css', [], $ver);
    wp_enqueue_style('dainguyen-animate', $base . '/css/animate.min.css', [], $ver);
    wp_enqueue_style('dainguyen-theme', $base . '/css/style.css', [], $ver);
    wp_enqueue_style('dainguyen-style', get_stylesheet_uri(), [], $ver);
    // Local Roboto fonts (self-hosted)
    wp_enqueue_style('dainguyen-fonts-local', $base . '/css/fonts-local.css', [], $ver);

    // Core dependencies
    wp_enqueue_script('jquery');

    // Theme JS
    wp_enqueue_script('dainguyen-imagesloaded', $base . '/js/imagesloaded.pkgd.min.js', ['jquery'], $ver, true);
    wp_enqueue_script('dainguyen-magnific', $base . '/js/jquery.magnific-popup.min.js', ['jquery'], $ver, true);
    wp_enqueue_script('dainguyen-slick', $base . '/js/slick.min.js', ['jquery'], $ver, true);
    wp_enqueue_script('dainguyen-bootstrap', $base . '/js/bootstrap.min.js', ['jquery'], $ver, true);
    wp_enqueue_script('dainguyen-wow', $base . '/js/wow.min.js', [], $ver, true);
    wp_enqueue_script('dainguyen-gsap', $base . '/js/gsap.min.js', [], $ver, true);
    wp_enqueue_script('dainguyen-gsap-scroll', $base . '/js/ScrollTrigger.min.js', ['dainguyen-gsap'], $ver, true);
    wp_enqueue_script('dainguyen-gsap-scrollto', $base . '/js/gsap-scroll-to-plugin.js', ['dainguyen-gsap'], $ver, true);
    wp_enqueue_script('dainguyen-splittext', $base . '/js/SplitText.js', ['dainguyen-gsap'], $ver, true);
    wp_enqueue_script('dainguyen-lenis', $base . '/js/lenis.min.js', [], $ver, true);
    wp_enqueue_script('dainguyen-main', $base . '/js/main.js', ['jquery', 'dainguyen-bootstrap', 'dainguyen-gsap', 'dainguyen-gsap-scroll', 'dainguyen-gsap-scrollto', 'dainguyen-lenis'], $ver, true);

    // Override font variables to Roboto stack (local)
    $font_stack = '"Roboto","Segoe UI",-apple-system,BlinkMacSystemFont,Roboto,"Helvetica Neue",Arial,"Noto Sans","Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol",sans-serif';
    $inline_css = ":root{--title-font:$font_stack;--title-font2:$font_stack;--body-font:$font_stack;}";
    wp_add_inline_style('dainguyen-theme', $inline_css);

    // Elementor compatibility to re-init sliders/effects inside editor preview
    wp_enqueue_script('dainguyen-elementor-compat', get_template_directory_uri() . '/assets/js/elementor-compat.js', ['jquery', 'dainguyen-main'], $ver, true);

    // Ensure blog share icons visible on light backgrounds
    $inline_fix_css = '
      .post-admin__social a{color:var(--title-color); margin-right:10px; display:inline-block;}
      .post-admin__social a:hover{color:var(--theme-color);} 
      .blog-links .link-btn{color:var(--title-color);} 
      .blog-links .link-btn:hover{color:var(--theme-color);} 
    ';
    wp_add_inline_style('dainguyen-theme', $inline_fix_css);
});

// Register footer widget areas
add_action('widgets_init', function () {
    $common = [
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h5 class="widget_title">',
        'after_title'   => '</h5>',
    ];

    register_sidebar(array_merge([
        'name'        => __('Footer Column 1', 'dainguyen'),
        'id'          => 'footer-1',
        'description' => __('First footer widget area', 'dainguyen'),
    ], $common));

    register_sidebar(array_merge([
        'name'        => __('Footer Column 2', 'dainguyen'),
        'id'          => 'footer-2',
        'description' => __('Second footer widget area', 'dainguyen'),
    ], $common));

    register_sidebar(array_merge([
        'name'        => __('Footer Column 3', 'dainguyen'),
        'id'          => 'footer-3',
        'description' => __('Third footer widget area', 'dainguyen'),
    ], $common));

    register_sidebar(array_merge([
        'name'        => __('Footer Column 4', 'dainguyen'),
        'id'          => 'footer-4',
        'description' => __('Fourth footer widget area', 'dainguyen'),
    ], $common));

    register_sidebar(array_merge([
        'name'        => __('Footer Bottom', 'dainguyen'),
        'id'          => 'footer-bottom',
        'description' => __('Footer bottom bar area', 'dainguyen'),
    ], $common));

    // Project/Service single sidebar
    register_sidebar(array_merge([
        'name'        => __('Project Sidebar', 'dainguyen'),
        'id'          => 'sidebar-project',
        'description' => __('Sidebar for project/service details pages', 'dainguyen'),
        'before_title'=> '<h3 class="widget_title">',
    ], $common));

    // Blog page sidebar
    register_sidebar(array_merge([
        'name'        => __('Blog Sidebar', 'dainguyen'),
        'id'          => 'sidebar-blog',
        'description' => __('Sidebar for the Blog page template', 'dainguyen'),
        'before_title'=> '<h3 class="widget_title">',
    ], $common));
});

// Include CPTs in site search (posts, pages, services, projects)
add_action('pre_get_posts', function ($query) {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }
    if ($query->is_search()) {
        $post_types = ['post', 'page'];
        if (post_type_exists('service')) { $post_types[] = 'service'; }
        if (post_type_exists('project')) { $post_types[] = 'project'; }
        $query->set('post_type', $post_types);
    }
});

// Block public viewing for Service/Project taxonomies and prevent indexing
add_action('template_redirect', function () {
    if (is_tax(['service_category', 'project_category'])) {
        global $wp_query;
        $wp_query->set_404();
        status_header(404);
        nocache_headers();
    }
});

// Add noindex on those taxonomy pages (extra safety)
add_action('wp_head', function () {
    if (is_tax(['service_category', 'project_category'])) {
        echo '<meta name="robots" content="noindex,nofollow">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
}, 0);

// Send X-Robots-Tag header as well
add_action('send_headers', function () {
    if (is_tax(['service_category', 'project_category'])) {
        header('X-Robots-Tag: noindex, nofollow', true);
    }
});

// Remove service/project taxonomies from core sitemaps
add_filter('wp_sitemaps_taxonomies', function ($taxonomies) {
    unset($taxonomies['service_category'], $taxonomies['project_category']);
    return $taxonomies;
});

// Load custom widgets
require_once get_template_directory() . '/inc/widgets.php';

// Theme plugin manager (install/activate required plugins)
require_once get_template_directory() . '/inc/class-dainguyen-plugin-manager.php';

// Register extra Elementor widgets (Portfolio Grid) from the Elementor addon if available
add_action('elementor/widgets/register', function ($widgets_manager) {
    $cls = 'Elementor_Dainguyen_Portfolio_Layout1';
    $file = WP_PLUGIN_DIR . '/elementor-dainguyen/inc/widgets/class-portfolio-layout1.php';
    if (!class_exists($cls) && file_exists($file)) {
        require_once $file;
    }
    if (class_exists($cls)) {
        $widgets_manager->register(new \Elementor_Dainguyen_Portfolio_Layout1());
    }
});

// Customizer: Header contact & socials & breadcrumb bg
add_action('customize_register', function ($wp_customize) {
    $wp_customize->add_section('dainguyen_header_contact', [
        'title'    => __('Header Contact', 'dainguyen'),
        'priority' => 30,
    ]);

    $wp_customize->add_setting('helpline_label', [
        'default'           => 'Call Helpline',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('helpline_label', [
        'label'   => __('Helpline Label', 'dainguyen'),
        'section' => 'dainguyen_header_contact',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('helpline_phone', [
        'default'           => '0979467612',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('helpline_phone', [
        'label'   => __('Helpline Phone', 'dainguyen'),
        'section' => 'dainguyen_header_contact',
        'type'    => 'text',
    ]);

    // Header Top: email, hours, social links
    $wp_customize->add_section('dainguyen_header_top', [
        'title'    => __('Header Top Bar', 'dainguyen'),
        'priority' => 31,
    ]);

    $wp_customize->add_setting('header_email', [
        'default'           => 'info@example.com',
        'sanitize_callback' => 'sanitize_email',
    ]);
    $wp_customize->add_control('header_email', [
        'label'   => __('Email', 'dainguyen'),
        'section' => 'dainguyen_header_top',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('header_hours', [
        'default'           => __('Tuesday - Saturday 8:00 Am - 5:00 Pm', 'dainguyen'),
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('header_hours', [
        'label'   => __('Opening Hours', 'dainguyen'),
        'section' => 'dainguyen_header_top',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('header_social_title', [
        'default'           => __('Follow Us On :', 'dainguyen'),
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('header_social_title', [
        'label'   => __('Social Title', 'dainguyen'),
        'section' => 'dainguyen_header_top',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('social_facebook', [
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('social_facebook', [
        'label'   => __('Facebook URL', 'dainguyen'),
        'section' => 'dainguyen_header_top',
        'type'    => 'url',
    ]);

    $wp_customize->add_setting('social_linkedin', [
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('social_linkedin', [
        'label'   => __('LinkedIn URL', 'dainguyen'),
        'section' => 'dainguyen_header_top',
        'type'    => 'url',
    ]);

    $wp_customize->add_setting('social_instagram', [
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('social_instagram', [
        'label'   => __('Instagram URL', 'dainguyen'),
        'section' => 'dainguyen_header_top',
        'type'    => 'url',
    ]);

    // Extra socials: Twitter (X) & YouTube
    $wp_customize->add_setting('social_twitter', [
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('social_twitter', [
        'label'   => __('Twitter/X URL', 'dainguyen'),
        'section' => 'dainguyen_header_top',
        'type'    => 'url',
    ]);

    $wp_customize->add_setting('social_youtube', [
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('social_youtube', [
        'label'   => __('YouTube URL', 'dainguyen'),
        'section' => 'dainguyen_header_top',
        'type'    => 'url',
    ]);

    // Breadcrumb settings
    $wp_customize->add_section('dainguyen_breadcrumb', [
        'title'    => __('Breadcrumb', 'dainguyen'),
        'priority' => 40,
    ]);

    $wp_customize->add_setting('breadcrumb_bg', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'breadcrumb_bg', [
        'label'    => __('Breadcrumb Background Image', 'dainguyen'),
        'section'  => 'dainguyen_breadcrumb',
        'settings' => 'breadcrumb_bg',
    ]));
});

/**
 * Breadcrumb (breadcumb) utilities
 * - Always show on single posts
 * - Optional per page via meta checkbox
 * - Shortcode: [dainguyen_breadcrumb]
 */
if (!function_exists('dainguyen_should_show_breadcrumb')) {
    function dainguyen_should_show_breadcrumb(): bool
    {
        if (is_admin()) {
            return false;
        }

        // Luôn hiển thị với bài viết tin tức
        if (is_single() && get_post_type() === 'post') {
            return true; // luôn hiển thị với bài viết tin tức
        }

        // Hiển thị với trang chi tiết Dịch vụ (CPT: service)
        if (is_singular('service')) {
            return true;
        }

        // Hiển thị với trang chi tiết Dự án (CPT: project)
        if (is_singular('project')) {
            return true;
        }
        
        // Hiển thị với trang blog, lưu trữ, tìm kiếm, 404
        if (is_home() || is_archive() || is_search() || is_404()) {
            return true;
        }

        if (is_page()) {
            $post_id = get_queried_object_id();
            $enabled = get_post_meta($post_id, '_dainguyen_show_breadcrumb', true);
            return (bool) $enabled;
        }

        return false;
    }
}

if (!function_exists('dainguyen_wrap_last_word')) {
    function dainguyen_wrap_last_word(string $title): string
    {
        $parts = preg_split('/\s+/', trim($title));
        if (!$parts || count($parts) < 2) {
            return esc_html($title);
        }
        $last  = array_pop($parts);
        $first = implode(' ', $parts);
        return esc_html($first) . ' <span>' . esc_html($last) . '</span>';
    }
}

if (!function_exists('dainguyen_get_breadcrumb_markup')) {
    function dainguyen_get_breadcrumb_markup(?string $title = null): string
    {
        if ($title === null) {
            if (is_singular()) {
                $title = get_the_title(get_queried_object_id());
            } elseif (is_category()) {
                $title = single_cat_title('', false);
            } elseif (is_tag()) {
                $title = single_tag_title('', false);
            } elseif (is_tax()) {
                $title = single_term_title('', false);
            } elseif (is_post_type_archive()) {
                $title = post_type_archive_title('', false);
            } elseif (is_search()) {
                $title = sprintf(__('Search: %s', 'dainguyen'), get_search_query());
            } elseif (is_404()) {
                $title = __('Page Not Found', 'dainguyen');
            } elseif (is_author() || is_date() || is_archive()) {
                $title = strip_tags(get_the_archive_title());
            } elseif (is_home()) {
                $title = get_bloginfo('name');
            } else {
                $title = get_bloginfo('name');
            }
        }

        $bg = get_theme_mod('breadcrumb_bg');
        if (empty($bg)) {
            $bg = trailingslashit(get_template_directory_uri()) . 'assets/img/breadcumb/breadcumb-bg.png';
        }

        ob_start();
        ?>
        <div class="breadcumb-wrapper" data-bg-src="<?php echo esc_url($bg); ?>" style="background-image:url('<?php echo esc_url($bg); ?>')">
            <div class="container z-index-common">
                <div class="breadcumb-content">
                    <h1 class="breadcumb-title"><?php echo wp_kses_post(dainguyen_wrap_last_word($title)); ?></h1>
                </div>
                <div class="breadcumb-menu-wrap">
                    <ul class="breadcumb-menu">
                        <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html__('Home', 'dainguyen'); ?></a></li>
                        <li><?php echo esc_html($title); ?></li>
                    </ul>
                </div>
            </div>
        </div>
        <?php
        return (string) ob_get_clean();
    }
}

if (!function_exists('dainguyen_maybe_output_breadcrumb')) {
    function dainguyen_maybe_output_breadcrumb(): void
    {
        if (dainguyen_should_show_breadcrumb()) {
            echo dainguyen_get_breadcrumb_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }
    }
}

// Shortcode để chèn thủ công trong nội dung/Elementor
add_shortcode('dainguyen_breadcrumb', function ($atts = []) {
    if (!is_singular()) {
        return '';
    }
    return dainguyen_get_breadcrumb_markup();
});

// Shortcode: [dainguyen_blog_links] - hiển thị Tags + icon share (FB/X/LinkedIn)
add_shortcode('dainguyen_blog_links', function () {
    if (!is_singular('post')) { return ''; }

    $share_url   = rawurlencode(get_permalink());
    $share_title = rawurlencode(get_the_title());
    $fb_share = 'https://www.facebook.com/sharer/sharer.php?u=' . $share_url;
    $tw_share = 'https://twitter.com/intent/tweet?url=' . $share_url . '&text=' . $share_title;
    $li_share = 'https://www.linkedin.com/sharing/share-offsite/?url=' . $share_url;

    ob_start();
    ?>
    <div class="blog-links">
        <div class="tagcloud2">
            <span><?php echo esc_html__('Tags:', 'dainguyen'); ?></span>
            <?php
            $tags = get_the_tags();
            if ($tags) {
                foreach ($tags as $t) {
                    echo '<a class="tag-cloud-link" href="' . esc_url(get_tag_link($t)) . '">' . esc_html($t->name) . '</a>';
                }
            }
            ?>
        </div>
        <div class="post-admin__social ms-3 d-inline-block">
            <a href="<?php echo esc_url($fb_share); ?>" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="<?php echo esc_url($tw_share); ?>" target="_blank" rel="noopener" aria-label="Share on Twitter"><i class="fab fa-twitter"></i></a>
            <a href="<?php echo esc_url($li_share); ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="fab fa-linkedin-in"></i></a>
        </div>
    </div>
    <?php
    return (string) ob_get_clean();
});

// Meta box: Bật/tắt breadcrumb cho Page
add_action('add_meta_boxes', function () {
    add_meta_box(
        'dainguyen_breadcrumb',
        __('Breadcrumb', 'dainguyen'),
        function ($post) {
            $value = get_post_meta($post->ID, '_dainguyen_show_breadcrumb', true);
            wp_nonce_field('dainguyen_breadcrumb_meta', 'dainguyen_breadcrumb_nonce');
            echo '<p><label><input type="checkbox" name="_dainguyen_show_breadcrumb" value="1" ' . checked('1', $value, false) . ' /> ' . esc_html__('Bật breadcrumb cho trang này', 'dainguyen') . '</label></p>';
            echo '<p class="description">' . esc_html__('Bài viết (post) sẽ luôn hiển thị breadcrumb.', 'dainguyen') . '</p>';
        },
        'page',
        'side',
        'default'
    );
});

add_action('save_post_page', function ($post_id) {
    if (!isset($_POST['dainguyen_breadcrumb_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['dainguyen_breadcrumb_nonce'])), 'dainguyen_breadcrumb_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_page', $post_id)) {
        return;
    }

    $enabled = isset($_POST['_dainguyen_show_breadcrumb']) ? '1' : '';
    if ($enabled) {
        update_post_meta($post_id, '_dainguyen_show_breadcrumb', '1');
    } else {
        delete_post_meta($post_id, '_dainguyen_show_breadcrumb');
    }
});
