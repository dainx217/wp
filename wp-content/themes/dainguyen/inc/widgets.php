<?php
if (!defined('ABSPATH')) { exit; }

// Register all custom widgets
add_action('widgets_init', function () {
    register_widget('DaiNguyen_Widget_About');
    register_widget('DaiNguyen_Widget_Contact');
    register_widget('DaiNguyen_Widget_Social');
    register_widget('DaiNguyen_Widget_Newsletter');
    register_widget('DaiNguyen_Widget_Gallery');
    register_widget('DaiNguyen_Widget_ContactBox');
    register_widget('DaiNguyen_Widget_SocialStyle1');
    register_widget('DaiNguyen_Widget_Project_Categories');
    register_widget('DaiNguyen_Widget_ContactBox2');
    register_widget('DaiNguyen_Widget_Sidebar_About');
    register_widget('DaiNguyen_Widget_Blog_Categories');
    register_widget('DaiNguyen_Widget_Recent_Posts');
});

class DaiNguyen_Widget_About extends WP_Widget {
    public function __construct() {
        parent::__construct('dainguyen_about', __('DaiNguyen: About', 'dainguyen'), [ 'description' => __('About widget with site logo and text.', 'dainguyen') ]);
    }

    public function widget($args, $instance) {
        echo $args['before_widget'];
        $title = isset($instance['title']) ? $instance['title'] : '';
        if ($title) { echo $args['before_title'] . esc_html($title) . $args['after_title']; }

        $show_logo = !empty($instance['show_logo']);
        $text = isset($instance['text']) ? $instance['text'] : '';

        if ($show_logo && function_exists('the_custom_logo') && has_custom_logo()) {
            echo '<div class="widget-logo">'; the_custom_logo(); echo '</div>';
        } else {
            echo '<div class="widget-logo"><span class="site-title">' . esc_html(get_bloginfo('name')) . '</span></div>';
        }

        if ($text) {
            echo '<div class="about-text">' . wp_kses_post(wpautop($text)) . '</div>';
        } else {
            echo '<div class="about-text"><p>' . esc_html(get_bloginfo('description')) . '</p></div>';
        }

        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = isset($instance['title']) ? $instance['title'] : '';
        $show_logo = !empty($instance['show_logo']);
        $text = isset($instance['text']) ? $instance['text'] : '';
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'dainguyen'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
        </p>
        <p>
            <input id="<?php echo esc_attr($this->get_field_id('show_logo')); ?>" name="<?php echo esc_attr($this->get_field_name('show_logo')); ?>" type="checkbox" <?php checked($show_logo); ?> />
            <label for="<?php echo esc_attr($this->get_field_id('show_logo')); ?>"><?php esc_html_e('Show site logo', 'dainguyen'); ?></label>
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('text')); ?>"><?php esc_html_e('Text:', 'dainguyen'); ?></label>
            <textarea class="widefat" rows="5" id="<?php echo esc_attr($this->get_field_id('text')); ?>" name="<?php echo esc_attr($this->get_field_name('text')); ?>"><?php echo esc_textarea($text); ?></textarea>
        </p>
        <?php
    }

    public function update($new, $old) {
        $inst = [];
        $inst['title'] = sanitize_text_field($new['title'] ?? '');
        $inst['show_logo'] = !empty($new['show_logo']) ? 1 : 0;
        $inst['text'] = wp_kses_post($new['text'] ?? '');
        return $inst;
    }
}

class DaiNguyen_Widget_Contact extends WP_Widget {
    public function __construct() {
        parent::__construct('dainguyen_contact', __('DaiNguyen: Contact Info', 'dainguyen'), [ 'description' => __('Contact details with icons.', 'dainguyen') ]);
    }
    public function widget($args, $instance) {
        echo $args['before_widget'];
        $title = $instance['title'] ?? '';
        if ($title) { echo $args['before_title'] . esc_html($title) . $args['after_title']; }
        $address = $instance['address'] ?? '';
        $email = $instance['email'] ?? '';
        $phone = $instance['phone'] ?? '';
        echo '<ul class="contact-list">';
        if ($address) echo '<li><i class="fa-solid fa-location-dot"></i> ' . esc_html($address) . '</li>';
        if ($email) echo '<li><i class="fa-regular fa-envelope"></i> <a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a></li>';
        if ($phone) echo '<li><i class="fa-solid fa-phone"></i> <a href="tel:' . esc_attr(preg_replace('/\D+/', '', $phone)) . '">' . esc_html($phone) . '</a></li>';
        echo '</ul>';
        echo $args['after_widget'];
    }
    public function form($instance) {
        $fields = [ 'title' => '', 'address' => '', 'email' => '', 'phone' => '' ];
        $instance = wp_parse_args($instance, $fields);
        foreach ($fields as $key => $default) {
            $val = $instance[$key];
            echo '<p>'; 
            echo '<label for="' . esc_attr($this->get_field_id($key)) . '">' . esc_html(ucfirst($key)) . ':</label>';
            echo '<input class="widefat" id="' . esc_attr($this->get_field_id($key)) . '" name="' . esc_attr($this->get_field_name($key)) . '" type="text" value="' . esc_attr($val) . '" />';
            echo '</p>';
        }
    }
    public function update($new, $old) {
        return [
            'title' => sanitize_text_field($new['title'] ?? ''),
            'address' => sanitize_text_field($new['address'] ?? ''),
            'email' => sanitize_email($new['email'] ?? ''),
            'phone' => sanitize_text_field($new['phone'] ?? ''),
        ];
    }
}

class DaiNguyen_Widget_Social extends WP_Widget {
    public function __construct() {
        parent::__construct('dainguyen_social', __('DaiNguyen: Social Icons', 'dainguyen'), [ 'description' => __('Social links with icons.', 'dainguyen') ]);
    }
    public function widget($args, $instance) {
        echo $args['before_widget'];
        $title = $instance['title'] ?? '';
        if ($title) { echo $args['before_title'] . esc_html($title) . $args['after_title']; }
        $links = [
            'facebook' => 'fab fa-facebook-f',
            'instagram' => 'fab fa-instagram',
            'linkedin' => 'fab fa-linkedin-in',
            'youtube' => 'fab fa-youtube',
            'tiktok' => 'fab fa-tiktok',
        ];
        echo '<div class="social-icon">';
        foreach ($links as $k => $icon) {
            if (!empty($instance[$k])) {
                echo '<a href="' . esc_url($instance[$k]) . '" target="_blank" rel="noopener"><i class="' . esc_attr($icon) . '"></i></a>';
            }
        }
        echo '</div>';
        echo $args['after_widget'];
    }
    public function form($instance) {
        $title = $instance['title'] ?? '';
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'dainguyen'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
        </p>
        <?php
        $fields = [ 'facebook','instagram','linkedin','youtube','tiktok' ];
        foreach ($fields as $f) {
            $val = $instance[$f] ?? '';
            echo '<p>'; 
            echo '<label for="' . esc_attr($this->get_field_id($f)) . '">' . esc_html(ucfirst($f)) . ' URL:</label>';
            echo '<input class="widefat" id="' . esc_attr($this->get_field_id($f)) . '" name="' . esc_attr($this->get_field_name($f)) . '" type="url" value="' . esc_attr($val) . '" placeholder="https://..." />';
            echo '</p>';
        }
    }
    public function update($new, $old) {
        $inst = [ 'title' => sanitize_text_field($new['title'] ?? '') ];
        foreach (['facebook','instagram','linkedin','youtube','tiktok'] as $f) {
            $inst[$f] = esc_url_raw($new[$f] ?? '');
        }
        return $inst;
    }
}

class DaiNguyen_Widget_Newsletter extends WP_Widget {
    public function __construct() {
        parent::__construct('dainguyen_newsletter', __('DaiNguyen: Newsletter', 'dainguyen'), [ 'description' => __('Simple newsletter form (external post).', 'dainguyen') ]);
    }
    public function widget($args, $instance) {
        echo $args['before_widget'];
        $title = $instance['title'] ?? '';
        if ($title) { echo $args['before_title'] . esc_html($title) . $args['after_title']; }
        $desc = $instance['desc'] ?? '';
        $action = $instance['action'] ?? '';
        if ($desc) echo '<p>' . esc_html($desc) . '</p>';
        ?>
        <form class="newsletter-form" action="<?php echo esc_url($action ?: '#'); ?>" method="post" target="_blank" rel="noopener">
            <div class="form-group">
                <input type="email" name="EMAIL" class="form-control" placeholder="<?php echo esc_attr__('Your email address', 'dainguyen'); ?>" required>
            </div>
            <button type="submit" class="vs-btn"><?php echo esc_html__('Subscribe', 'dainguyen'); ?></button>
        </form>
        <?php
        echo $args['after_widget'];
    }
    public function form($instance) {
        $fields = [ 'title' => '', 'desc' => '', 'action' => '' ];
        $instance = wp_parse_args($instance, $fields);
        foreach ($fields as $key => $default) {
            $val = $instance[$key];
            echo '<p>'; 
            echo '<label for="' . esc_attr($this->get_field_id($key)) . '">' . esc_html(ucfirst($key)) . ':</label>';
            $type = $key === 'desc' ? 'textarea' : 'input';
            if ($type === 'textarea') {
                echo '<textarea class="widefat" rows="3" id="' . esc_attr($this->get_field_id($key)) . '" name="' . esc_attr($this->get_field_name($key)) . '">' . esc_textarea($val) . '</textarea>';
            } else {
                echo '<input class="widefat" id="' . esc_attr($this->get_field_id($key)) . '" name="' . esc_attr($this->get_field_name($key)) . '" type="text" value="' . esc_attr($val) . '" />';
            }
            echo '</p>';
        }
    }
    public function update($new, $old) {
        return [
            'title' => sanitize_text_field($new['title'] ?? ''),
            'desc' => sanitize_text_field($new['desc'] ?? ''),
            'action' => esc_url_raw($new['action'] ?? ''),
        ];
    }
}

class DaiNguyen_Widget_Gallery extends WP_Widget {
    public function __construct() {
        parent::__construct('dainguyen_gallery', __('DaiNguyen: Gallery', 'dainguyen'), [ 'description' => __('Show images by IDs (comma separated).', 'dainguyen') ]);
    }
    public function widget($args, $instance) {
        echo $args['before_widget'];
        $title = $instance['title'] ?? '';
        if ($title) { echo $args['before_title'] . esc_html($title) . $args['after_title']; }
        $ids = $instance['ids'] ?? '';
        $ids = array_filter(array_map('absint', explode(',', (string)$ids)));
        if ($ids) {
            echo '<div class="dg-gallery">';
            foreach ($ids as $id) {
                $thumb = wp_get_attachment_image($id, 'thumbnail', false, [ 'class' => 'dg-gallery__item' ]);
                if ($thumb) {
                    $url = wp_get_attachment_url($id);
                    echo '<a href="' . esc_url($url) . '" class="dg-gallery__link">' . $thumb . '</a>';
                }
            }
            echo '</div>';
        } else {
            echo '<p>' . esc_html__('Select images by IDs (comma separated).', 'dainguyen') . '</p>';
        }
        echo $args['after_widget'];
    }
    public function form($instance) {
        $title = $instance['title'] ?? '';
        $ids = $instance['ids'] ?? '';
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'dainguyen'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('ids')); ?>"><?php esc_html_e('Image IDs (comma separated):', 'dainguyen'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('ids')); ?>" name="<?php echo esc_attr($this->get_field_name('ids')); ?>" type="text" value="<?php echo esc_attr($ids); ?>" />
        </p>
        <p><?php esc_html_e('Tip: Upload images to Media Library, then copy IDs.', 'dainguyen'); ?></p>
        <?php
    }
    public function update($new, $old) {
        return [
            'title' => sanitize_text_field($new['title'] ?? ''),
            'ids' => implode(',', array_filter(array_map('absint', explode(',', (string)($new['ids'] ?? ''))))),
        ];
    }
}

// Contact Box widget with theme classes (contact-box/contact-content)
class DaiNguyen_Widget_ContactBox extends WP_Widget {
    public function __construct() {
        parent::__construct('dainguyen_contact_box', __('DaiNguyen: Contact Box', 'dainguyen'), [ 'description' => __('Contact box with icon, phone and subtitle.', 'dainguyen') ]);
    }
    public function widget($args, $instance) {
        echo $args['before_widget'];
        $icon  = !empty($instance['icon']) ? $instance['icon'] : (get_template_directory_uri() . '/assets/img/icon/call-icon.svg');
        $phone = !empty($instance['phone']) ? $instance['phone'] : get_theme_mod('helpline_phone', '+88(0) 1237 6421');
        $sub   = isset($instance['subtitle']) ? $instance['subtitle'] : __('call 24/7', 'dainguyen');
        $tel   = preg_replace('/\D+/', '', $phone);
        $href  = $tel ? '+' . $tel : '';
        ?>
        <div class="contact-box">
            <span class="icon"><img src="<?php echo esc_url($icon); ?>" alt="icon"></span>
            <div class="contact-content">
                <h6 class="contact-title"><a href="<?php echo esc_url('tel:' . $href); ?>"><?php echo esc_html($phone); ?></a></h6>
                <p class="contact-text"><?php echo esc_html($sub); ?></p>
            </div>
        </div>
        <?php
        echo $args['after_widget'];
    }
    public function form($instance) {
        $icon = $instance['icon'] ?? '';
        $phone = $instance['phone'] ?? '';
        $subtitle = $instance['subtitle'] ?? '';
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('icon')); ?>"><?php esc_html_e('Icon URL:', 'dainguyen'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('icon')); ?>" name="<?php echo esc_attr($this->get_field_name('icon')); ?>" type="url" value="<?php echo esc_attr($icon); ?>" placeholder="<?php echo esc_attr(get_template_directory_uri() . '/assets/img/icon/call-icon.svg'); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('phone')); ?>"><?php esc_html_e('Phone:', 'dainguyen'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('phone')); ?>" name="<?php echo esc_attr($this->get_field_name('phone')); ?>" type="text" value="<?php echo esc_attr($phone); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('subtitle')); ?>"><?php esc_html_e('Subtitle:', 'dainguyen'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('subtitle')); ?>" name="<?php echo esc_attr($this->get_field_name('subtitle')); ?>" type="text" value="<?php echo esc_attr($subtitle); ?>" placeholder="<?php esc_attr_e('call 24/7', 'dainguyen'); ?>" />
        </p>
        <?php
    }
    public function update($new, $old) {
        return [
            'icon' => esc_url_raw($new['icon'] ?? ''),
            'phone' => sanitize_text_field($new['phone'] ?? ''),
            'subtitle' => sanitize_text_field($new['subtitle'] ?? ''),
        ];
    }
}

// Social Style 1 widget with theme classes (social-style1)
class DaiNguyen_Widget_SocialStyle1 extends WP_Widget {
    public function __construct() {
        parent::__construct('daingyen_social_style1', __('DaiNguyen: Social (Style 1)', 'dainguyen'), [ 'description' => __('Social icons with label using theme style.', 'dainguyen') ]);
    }
    public function widget($args, $instance) {
        echo $args['before_widget'];
        $label = $instance['label'] ?? __('Follow On :', 'dainguyen');
        $links = [
            'facebook' => $instance['facebook'] ?? '',
            'linkedin' => $instance['linkedin'] ?? '',
            'instagram' => $instance['instagram'] ?? '',
        ];
        ?>
        <div class="social-style1">
            <span class="social-title"><?php echo esc_html($label); ?></span>
            <div class="social-icon">
                <?php foreach ($links as $k => $url) { if ($url) {
                    $icon = $k === 'linkedin' ? 'fab fa-linkedin-in' : 'fab fa-' . $k;
                    echo '<a href="' . esc_url($url) . '" target="_blank" rel="noopener"><i class="' . esc_attr($icon) . '"></i></a>';
                }} ?>
            </div>
        </div>
        <?php
        echo $args['after_widget'];
    }
    public function form($instance) {
        $label = $instance['label'] ?? '';
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('label')); ?>"><?php esc_html_e('Label:', 'dainguyen'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('label')); ?>" name="<?php echo esc_attr($this->get_field_name('label')); ?>" type="text" value="<?php echo esc_attr($label); ?>" placeholder="<?php esc_attr_e('Follow On :', 'dainguyen'); ?>" />
        </p>
        <?php
        foreach (['facebook','linkedin','instagram'] as $f) {
            $val = $instance[$f] ?? '';
            echo '<p>';
            echo '<label for="' . esc_attr($this->get_field_id($f)) . '">' . esc_html(ucfirst($f)) . ' URL:</label>';
            echo '<input class="widefat" id="' . esc_attr($this->get_field_id($f)) . '" name="' . esc_attr($this->get_field_name($f)) . '" type="url" value="' . esc_attr($val) . '" placeholder="https://..." />';
            echo '</p>';
        }
    }
    public function update($new, $old) {
        return [
            'label' => sanitize_text_field($new['label'] ?? ''),
            'facebook' => esc_url_raw($new['facebook'] ?? ''),
            'linkedin' => esc_url_raw($new['linkedin'] ?? ''),
            'instagram' => esc_url_raw($new['instagram'] ?? ''),
        ];
    }
}

// Sidebar About widget (image + title + text)
class DaiNguyen_Widget_Sidebar_About extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'dainguyen_sidebar_about',
            __('DaiNguyen: Sidebar About', 'dainguyen'),
            [ 'classname' => 'widget_about wow animate__fadeInUp wow-animated', 'description' => __('Sidebar about box with image, title and text.', 'dainguyen') ]
        );
    }
    public function widget($args, $instance) {
        echo $args['before_widget'];
        $img =  get_template_directory_uri() . '/assets/img/blog/widget-profile-img-1-1.jpg';
        $title = $instance['title'] ?? '';
        $text = $instance['text'] ?? '';
        echo '<img src="' . esc_url($img) . '" alt="about">';
        if ($title) echo '<h3 class="title">' . esc_html($title) . '</h3>';
        if ($text) echo '<p class="text">' . esc_html($text) . '</p>';
        echo $args['after_widget'];
    }
    public function form($instance) {
        $image = $instance['image'] ?? '';
        $title = $instance['title'] ?? '';
        $text  = $instance['text'] ?? '';
        ?>
      
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'dainguyen'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
        </p>
       <p>
            <label for="<?php echo esc_attr($this->get_field_id('text')); ?>"><?php esc_html_e('Text:', 'dainguyen'); ?></label>
            <textarea a class="widefat" rows="4" id="<?php echo esc_attr($this->get_field_id('text')); ?>" name="<?php echo esc_attr($this->get_field_name('text')); ?>"><?php echo esc_textarea($text); ?></textarea>
        </p>
        <?php
    }
    public function update($new, $old) {
        return [
            'image' => esc_url_raw($new['image'] ?? ''),
            'title' => sanitize_text_field($new['title'] ?? ''),
            'text'  => sanitize_text_field($new['text'] ?? ''),
        ];
    }
}

// Blog Categories widget (with count and dot-shape)
class DaiNguyen_Widget_Blog_Categories extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'dainguyen_blog_categories',
            __('DaiNguyen: Blog Categories', 'dainguyen'),
            [ 'classname' => 'widget_categories wow animate__fadeInUp wow-animated', 'description' => __('List blog categories with counts.', 'dainguyen') ]
        );
    }
    public function widget($args, $instance) {
        echo $args['before_widget'];
        $title = $instance['title'] ?? __('category', 'dainguyen');
        $dot   = (get_template_directory_uri() . '/assets/img/shapes/dot-shape-3.svg');
        if ($title) echo '<h3 class="widget_title">' . esc_html($title) . '</h3>';
        $terms = get_terms([ 'taxonomy' => 'category', 'hide_empty' => false ]);
        echo '<ul>';
        if (!is_wp_error($terms)) {
            foreach ($terms as $t) {
                $link = get_term_link($t);
                if (is_wp_error($link)) { continue; }
                echo '<li>';
                echo '  <a href="' . esc_url($link) . '"><i class="fa-solid fa-angles-right"></i>' . esc_html($t->name) . '</a>';
                echo '  <span>' . intval($t->count) . '</span>';
                if ($dot) echo '  <img class="dot-shape" src="' . esc_url($dot) . '" alt="dot-shape">';
                echo '</li>';
            }
        }
        echo '</ul>';
        echo $args['after_widget'];
    }
    public function form($instance) {
        $title = $instance['title'] ?? __('category', 'dainguyen');
        $dot   = $instance['dot'] ?? '';
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'dainguyen'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
        </p>
       
        <?php
    }
    public function update($new, $old) {
        return [
            'title' => sanitize_text_field($new['title'] ?? ''),
            'dot'   => esc_url_raw($new['dot'] ?? ''),
        ];
    }
}

// Recent Posts widget (blog sidebar)
class DaiNguyen_Widget_Recent_Posts extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'dainguyen_recent_posts',
            __('DaiNguyen: Recent Posts (Sidebar)', 'dainguyen'),
            [ 'classname' => 'widget wow animate__fadeInUp wow-animated', 'description' => __('Recent posts list with thumbnails.', 'dainguyen') ]
        );
    }
    public function widget($args, $instance) {
        echo $args['before_widget'];
        $title = $instance['title'] ?? __('Recent Posts', 'dainguyen');
        $count = max(1, (int)($instance['count'] ?? 3));
        echo '<h3 class="widget_title title-shep">' . esc_html($title) . '</h3>';
        $q = new WP_Query([
            'post_type' => 'post',
            'post_status' => 'publish',
            'posts_per_page' => $count,
            'ignore_sticky_posts' => true,
        ]);
        echo '<div class="recent-post-wrap">';
        if ($q->have_posts()) {
            while ($q->have_posts()) { $q->the_post();
                echo '<div class="recent-post">';
                echo '  <div class="media-img">';
                echo '    <a href="' . esc_url(get_permalink()) . '">';
                if (has_post_thumbnail()) {
                    $size = image_get_intermediate_size(get_post_thumbnail_id(), 'dainguyen_sidebar_thumb');
                    echo get_the_post_thumbnail(
                        get_the_ID(),
                        $size ? 'dainguyen_sidebar_thumb' : 'thumbnail',
                        [
                            'class'   => 'sidebar-recent-thumb',
                            'loading' => 'lazy',
                            'width'   => 80,
                            'height'  => 80,
                            'style'   => 'width:80px;height:80px;object-fit:cover;'
                        ]
                    );
                }
                echo '    </a>';
                echo '  </div>';
                echo '  <div class="media-body">';
                echo '    <div class="recent-post-meta">';
                echo '      <a href="' . esc_url(get_permalink()) . '"><i class="fa-regular fa-calendar-days"></i>' . esc_html(get_the_date()) . '</a>';
                echo '    </div>';
                echo '    <h4 class="post-title"><a class="text-inherit" href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a></h4>';
                echo '  </div>';
                echo '</div>';
            }
            wp_reset_postdata();
        }
        echo '</div>';
        echo $args['after_widget'];
    }
    public function form($instance) {
        $title = $instance['title'] ?? __('Recent Posts', 'dainguyen');
        $count = isset($instance['count']) ? (int)$instance['count'] : 3;
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'dainguyen'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('count')); ?>"><?php esc_html_e('Number of posts:', 'dainguyen'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('count')); ?>" name="<?php echo esc_attr($this->get_field_name('count')); ?>" type="number" min="1" max="10" value="<?php echo esc_attr($count); ?>" />
        </p>
        <?php
    }
    public function update($new, $old) {
        return [
            'title' => sanitize_text_field($new['title'] ?? ''),
            'count' => max(1, (int)($new['count'] ?? 3)),
        ];
    }
}

// Project Categories widget (taxonomy list)
class DaiNguyen_Widget_Project_Categories extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'dainguyen_project_categories',
            __('DaiNguyen: Project Categories', 'dainguyen'),
            [
                'classname'   => 'widget_categories style2 wow animate__fadeInUp wow-animated',
                'description' => __('List terms for a taxonomy (e.g., service_category).', 'dainguyen'),
            ]
        );
    }
    public function widget($args, $instance) {
        echo $args['before_widget'];
        $title = $instance['title'] ?? __('all project', 'dainguyen');
        $tax   = $instance['taxonomy'] ?? (taxonomy_exists('service_category') ? 'service_category' : 'category');
        if ($title) echo '<h3 class="widget_title">' . esc_html($title) . '</h3>';
        $terms = get_terms([ 'taxonomy' => $tax, 'hide_empty' => false ]);
        echo '<div class="widget_content">';
        echo '<ul>';
        if (!is_wp_error($terms)) {
            foreach ($terms as $t) {
                $link = get_term_link($t);
                if (is_wp_error($link)) { continue; }
                echo '<li><a href="' . esc_url($link) . '"><i class="fa-solid fa-angles-right"></i>' . esc_html($t->name) . '</a></li>';
            }
        }
        echo '</ul>';
        echo '</div>';
        echo $args['after_widget'];
    }
    public function form($instance) {
        $title = $instance['title'] ?? __('all project', 'dainguyen');
        $taxonomy = $instance['taxonomy'] ?? (taxonomy_exists('service_category') ? 'service_category' : 'category');
        $taxes = get_taxonomies([ 'public' => true ], 'objects');
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'dainguyen'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('taxonomy')); ?>"><?php esc_html_e('Taxonomy:', 'dainguyen'); ?></label>
            <select class="widefat" id="<?php echo esc_attr($this->get_field_id('taxonomy')); ?>" name="<?php echo esc_attr($this->get_field_name('taxonomy')); ?>">
                <?php foreach ($taxes as $slug => $obj): ?>
                    <option value="<?php echo esc_attr($slug); ?>" <?php selected($taxonomy, $slug); ?>><?php echo esc_html($obj->labels->name . ' (' . $slug . ')'); ?></option>
                <?php endforeach; ?>
            </select>
        </p>
        <?php
    }
    public function update($new, $old) {
        return [
            'title' => sanitize_text_field($new['title'] ?? ''),
            'taxonomy' => sanitize_key($new['taxonomy'] ?? ''),
        ];
    }
}

// Add data-wow-delay to the outer wrapper of Project Categories widget
add_filter('dynamic_sidebar_params', function ($params) {
    if (!isset($params[0]['widget_id']) || !isset($params[0]['before_widget'])) return $params;
    global $wp_registered_widgets;
    $wid = $params[0]['widget_id'];
    if (!isset($wp_registered_widgets[$wid])) return $params;
    $cb = $wp_registered_widgets[$wid]['callback'] ?? null;
    if (is_array($cb) && isset($cb[0]) && $cb[0] instanceof DaiNguyen_Widget_Project_Categories) {
        // inject data-wow-delay="0.75s" if not present
        if (strpos($params[0]['before_widget'], 'data-wow-delay') === false) {
            $params[0]['before_widget'] = preg_replace('/>$/', ' data-wow-delay="0.75s">', $params[0]['before_widget']);
        }
    }
    return $params;
});

// Contact Box 2 widget (styled box with icon and phone + shape)
class DaiNguyen_Widget_ContactBox2 extends WP_Widget {
    public function __construct() {
        parent::__construct('dainguyen_contact_box2', __('DaiNguyen: Contact Box 2', 'dainguyen'), [ 'description' => __('Contact box (style 2) with icon and phone.', 'dainguyen') ]);
    }
    public function widget($args, $instance) {
        echo $args['before_widget'];
        $title = $instance['title'] ?? __('Let’s Contact with us', 'dainguyen');
        $subtitle = $instance['subtitle'] ?? __('Need help? Talk to expert', 'dainguyen');
        $phone = $instance['phone'] ?? get_theme_mod('helpline_phone', '0979467612');
        $icon =  (get_template_directory_uri() . '/assets/img/icon/call-icon2.svg');
        $shape = (get_template_directory_uri() . '/assets/img/shapes/contact-sheap1.png');
        $tel = preg_replace('/\D+/', '', $phone);
        $href = $tel ? '+' . $tel : '';
        ?>
        <div class="contact-box2">
            <?php if ($title) echo '<h2 class="portfolio-title">' . esc_html($title) . '</h2>'; ?>
            <span class="icon-btn"><img src="<?php echo esc_url($icon); ?>" alt="call icon"></span>
            <div class="contact-content">
                <?php if ($subtitle) echo '<h6 class="contact-title">' . esc_html($subtitle) . '</h6>'; ?>
                <p class="contact-text"><a href="<?php echo esc_url('tel:' . $href); ?>"><?php echo esc_html($phone); ?></a></p>
            </div>
            <?php if ($shape) echo '<span class="shape-mockup" style="left: 0; bottom: 0px;"><img src="' . esc_url($shape) . '" alt="shape"></span>'; ?>
        </div>
        <?php
        echo $args['after_widget'];
    }
    public function form($instance) {
        $title = $instance['title'] ?? '';
        $subtitle = $instance['subtitle'] ?? '';
        $phone = $instance['phone'] ?? '';
        $icon = $instance['icon'] ?? '';
        $shape = $instance['shape'] ?? '';
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'dainguyen'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('subtitle')); ?>"><?php esc_html_e('Subtitle:', 'dainguyen'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('subtitle')); ?>" name="<?php echo esc_attr($this->get_field_name('subtitle')); ?>" type="text" value="<?php echo esc_attr($subtitle); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('phone')); ?>"><?php esc_html_e('Phone:', 'dainguyen'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('phone')); ?>" name="<?php echo esc_attr($this->get_field_name('phone')); ?>" type="text" value="<?php echo esc_attr($phone); ?>" />
        </p>
       
        <?php
    }
    public function update($new, $old) {
        return [
            'title' => sanitize_text_field($new['title'] ?? ''),
            'subtitle' => sanitize_text_field($new['subtitle'] ?? ''),
            'phone' => sanitize_text_field($new['phone'] ?? ''),
            'icon' => esc_url_raw($new['icon'] ?? ''),
            'shape' => esc_url_raw($new['shape'] ?? ''),
        ];
    }
}
