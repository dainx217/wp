<?php
if (!defined('ABSPATH')) { exit; }

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class Elementor_Dainguyen_Mau_Layout1 extends Widget_Base {
    public function get_name() { return 'dainguyen_mau_layout1'; }
    public function get_title() { return __('DaiNguyen Mau Layout 1', 'elementor-dainguyen'); }
    public function get_icon() { return 'eicon-gallery-grid'; }
    public function get_categories() { return ['dainguyen']; }

    protected function register_controls() {
        $this->start_controls_section('section_query', [ 'label' => __('Query', 'elementor-dainguyen') ]);

        $this->add_control('total', [
            'label' => __('Total Posts', 'elementor-dainguyen'),
            'type' => Controls_Manager::NUMBER,
            'default' => 6,
        ]);

        $term_options = [];
        $terms = function_exists('get_terms') ? get_terms([ 'taxonomy' => 'mau_category', 'hide_empty' => false ]) : [];
        if (!is_wp_error($terms) && !empty($terms)) {
            foreach ($terms as $t) { $term_options[$t->term_id] = $t->name; }
        }

        $this->add_control('category', [
            'label' => __('Category', 'elementor-dainguyen'),
            'type' => Controls_Manager::SELECT2,
            'multiple' => true,
            'options' => $term_options,
        ]);

        $this->add_control('orderby', [
            'label' => __('Order By', 'elementor-dainguyen'),
            'type' => Controls_Manager::SELECT,
            'default' => 'date',
            'options' => [
                'date' => __('Date', 'elementor-dainguyen'),
                'title' => __('Title', 'elementor-dainguyen'),
                'rand' => __('Random', 'elementor-dainguyen'),
                'menu_order' => __('Menu Order', 'elementor-dainguyen'),
            ],
        ]);

        $this->add_control('order', [
            'label' => __('Order', 'elementor-dainguyen'),
            'type' => Controls_Manager::SELECT,
            'default' => 'DESC',
            'options' => [
                'ASC' => __('ASC', 'elementor-dainguyen'),
                'DESC' => __('DESC', 'elementor-dainguyen'),
            ],
        ]);

        $this->add_control('load_more', [
            'label' => __('Load More Button', 'elementor-dainguyen'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->add_control('columns', [
            'label' => __('Columns', 'elementor-dainguyen'),
            'type' => Controls_Manager::SELECT,
            'default' => '2',
            'options' => [
                '2' => __('2 Columns', 'elementor-dainguyen'),
                '3' => __('3 Columns', 'elementor-dainguyen'),
                '4' => __('4 Columns', 'elementor-dainguyen'),
            ],
        ]);

        $this->add_control('image_size', [
            'label' => __('Image Size', 'elementor-dainguyen'),
            'type' => Controls_Manager::SELECT,
            'default' => 'full',
            'options' => [
                'thumbnail' => __('Thumbnail', 'elementor-dainguyen'),
                'medium' => __('Medium', 'elementor-dainguyen'),
                'large' => __('Large', 'elementor-dainguyen'),
                'full' => __('Full', 'elementor-dainguyen'),
            ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

		//query settings
        $total_posts = $settings['total'];
        $category = $settings['category'];
        $order = $settings['order'];
        $orderby = $settings['orderby'];
        $load_more = $settings['load_more'];
        $columns = isset($settings['columns']) ? $settings['columns'] : '2';
        $image_size = isset($settings['image_size']) ? $settings['image_size'] : 'full';

        $col_class = 'col-lg-6 col-md-6';
        if ($columns === '3') {
            $col_class = 'col-lg-4 col-md-6';
        } elseif ($columns === '4') {
            $col_class = 'col-lg-3 col-md-6';
        }

        //setup query
        $args = array(
            'post_type' => 'mau',
            'posts_per_page' => $total_posts,
            'order' => $order,
            'orderby' => $orderby,
            'post_status' => 'publish',
            'ignore_sticky_posts' => 1,
        );

        if (!empty($category)) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'mau_category',
                    'field' => 'term_id',
                    'terms' => $category
                )
            );
        }
        $post_data = new \WP_Query($args);
        ?>

        <div class="iteck-gallery style-1" style="position: relative;">
            <div class="row view-tem">
			<?php if ($post_data->have_posts()): ?>
				<?php while ($post_data->have_posts()): $post_data->the_post(); 

				//image condition here
				$img_id = get_post_thumbnail_id(get_the_ID()) ? get_post_thumbnail_id(get_the_ID()) : false;
				$img_url_val = $img_id ? wp_get_attachment_image_src($img_id, $image_size, false) : '';
				$img_url = is_array($img_url_val) && !empty($img_url_val) ? $img_url_val[0] : '';
				$img_alt = get_post_meta($img_id, '_wp_attachment_image_alt', true);

				$comments_count = get_comments_number(get_the_ID());
				$comment_text = ($comments_count > 1) ? 'Comments (' . $comments_count . ')' : 'Comment (' . $comments_count . ')';

				$project_single_meta_data = get_post_meta(get_the_ID(), 'dainguyen_mau_options', true);
				$project_subtitle = isset($project_single_meta_data['mau_subtitle']) && !empty($project_single_meta_data['mau_subtitle']) ? $project_single_meta_data['mau_subtitle'] : '';

				// icon
				$project_icon = isset($project_single_meta_data['mau_icon']) && !empty($project_single_meta_data['mau_icon']) ? $project_single_meta_data['mau_icon'] : '';
				?>
					<div class="<?php echo esc_attr($col_class); ?>">
                    <div class="item dainguyen-repeater-item img-scroll <?php echo !empty($custom_meta_value2) ? 'item_ribbon' : ''; ?>">
                            <div class="img mau">
                                <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($img_alt); ?>">
                            </div>
                            <div class="portfolio-card-details">
                                <div class="media-left">
                                    <span class="portfolio-card-details_subtitle"><?php echo esc_html($project_subtitle); ?></span>
                                    <h4 class="portfolio-card-details_title mt-4">
                                        <a href="<?php the_permalink(); ?>"><?php echo get_the_title(); ?></a>
                                    </h4>
                                </div>
                            </div>
                           
                        </div>
                    </div>
			<?php
				endwhile;
				wp_reset_postdata();
            endif;
			?>
           
		    </div>
		</div>
        <div class="text-center">
        <?php if (!empty($load_more) && $load_more === 'yes' && $post_data->max_num_pages > 1): ?>
        <button id="load-more" class="btn-load-more global-btn global-btn-one mt-5" data-page="1" data-max-page="<?php echo $post_data->max_num_pages; ?>" data-total-posts="<?php echo $total_posts; ?>" data-post-type="mau" data-category='<?php echo json_encode($category); ?>' data-order="<?php echo $order; ?>">
            <?php esc_html_e('Xem thêm', 'elementor-dainguyen'); ?>
        </button>
        <?php endif; ?>
        </div>
        <style>
            /*----------Gallery Style 1----------*/
.iteck-gallery.style-1 {
    height: initial !important;
  }
  .iteck-gallery.style-1 .item {
    padding: 10px;
    border-radius: 10px;
    background: #f7f7f7;
    margin-bottom: 30px;
    /* box-shadow: 0 10px 50px rgba(50, 50, 50, 0.1); */
    transform: translateY(0);
    /* transition: transform 0.3s, box-shadow 0.3s; */

    transition: all .3s ease 0s;
    box-shadow: 0 8px 15px rgba(0, 0, 0, .25);
  }
  .iteck-gallery.style-1 .item:hover {
    box-shadow: 0 20px 75px rgba(50, 50, 50, 0.1);
    transform: translateY(-3px);
  }
  .iteck-gallery.style-1 .item:before {
    content: "";
    display: inline-block;
    width: 6px;
    height: 6px;
    border-radius: 5px;
    position: absolute;
    top: 0.55rem;
    left: 1rem;
    z-index: 2;
    color: rgba(200, 200, 200, 0.1);
    background-color: currentColor;
    box-shadow: 10px 0 0 currentColor, 20px 0 0 currentColor;
  }
  .iteck-gallery.style-1 .item .img {
    overflow: hidden;
    border-radius: 10px;
    text-align: center;
  }
  .iteck-gallery.style-1 .item .img img {
    border-radius: 10px;
    transition: all 0.4s;
  }
  .iteck-gallery.style-1 .item .cont {
    margin-top: 20px;
    text-align: center;
    position: relative;
  }
  .iteck-gallery.style-1 .item .cont .title {
    font-size: 16px;
    color: #000;
    font-weight: 600;
  }
  .iteck-gallery.style-1 .item .cont .subtitle {
    font-size: 12px;
    color: #161616;
    font-weight: 300;
  }
  .iteck-gallery.style-1 .item .link {
    display: flex;
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
  }
  .iteck-gallery.style-1 .item.img-scroll .img {
    border-radius: 5px;
    overflow: hidden;
    height: 430px;
  }
  .iteck-gallery.style-1 .item.img-scroll .img.mau {
    border-radius: 5px;
    overflow: hidden;
    height: 615px;
  }
  .iteck-gallery.style-1 .item.img-scroll .img img {
    width: 100%;
    height: 100%;
    -o-object-fit: cover;
    object-fit: cover;
    -o-object-position: top;
    object-position: top;
    -webkit-transition: all 7s linear;
    -o-transition: all 7s linear;
    transition: all 7s linear;
  }
  .iteck-gallery.style-1 .item.img-scroll:hover .img img {
    -o-object-position: bottom;
    object-position: bottom;
  }
  .iteck-gallery.style-1 .item.item_ribbon {
    overflow: hidden;
  }
  .iteck-gallery.style-1 .item.item_ribbon .img {
    position: relative;
    z-index: 2;
    background: #fff;
  }
  .iteck-gallery.style-1 .item.item_ribbon::before {
    position: absolute;
    content: "";
    right: 0;
    left: unset;
    top: 58px;
    width: 50px;
    height: 15px;
    background: #000;
  }
  .iteck-gallery.style-1 .item.item_ribbon::after {
    position: absolute;
    content: "";
    right: 43px;
    top: 0;
    width: 30px;
    height: 15px;
    background: #000;
  }
  .iteck-gallery.style-1 .item.item_ribbon .new_demo_label {
    display: inline-block;
    color: #fff;
    font-size: 10px;
    font-weight: bold;
    text-transform: uppercase;
    width: 200px;
    height: 30px;
    line-height: 30px;
    position: absolute;
    top: 10px;
    right: -73px;
    z-index: 20;
    overflow: hidden;
    -webkit-transform: rotate(45deg);
    -ms-transform: rotate(45deg);
    transform: rotate(45deg);
    outline: 1px dashed #fff;
    outline-offset: -5px;
    background: #333;
    -webkit-box-shadow: 0px 21px 5px -18px rgba(0, 0, 0, 0.6);
    box-shadow: 0px 21px 5px -18px rgba(0, 0, 0, 0.6);
    text-align: center;
    letter-spacing: 1px;
  }
  .iteck-gallery.style-1 .item.item_ribbon .new_demo_label.new{
    background-color: #59b259;
  }
  .iteck-gallery.style-1 .item.item_ribbon .new_demo_label.free{
    background-color: #A72828;
  }
  
  body.iteck-dark-mode .iteck-gallery.style-1 .item {
    background: #18191d;
  }
  body.iteck-dark-mode .iteck-gallery.style-1 .item .cont .title {
    color: #fff;
  }
  body.iteck-dark-mode .iteck-gallery.style-1 .item .cont .subtitle {
    color: #bdb9b9;
  }
  
  @media (prefers-color-scheme: dark) {
    body.iteck-auto-mode .iteck-gallery.style-1 .item {
      background: #18191d;
    }
    body.iteck-auto-mode .iteck-gallery.style-1 .item .cont .title {
      color: #fff;
    }
    body.iteck-auto-mode .iteck-gallery.style-1 .item .cont .subtitle {
      color: #bdb9b9;
    }
  }
  /* //--------------------------------------------------------- */
        </style>
		<?php
    }
    
}
