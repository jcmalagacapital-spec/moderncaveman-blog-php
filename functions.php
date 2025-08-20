<?php
/**
 * ModernCaveman Theme Functions
 * WordPress theme functions and features
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Setup
 */
function moderncaveman_setup() {
    // Add theme support for various features
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Add support for custom background
    add_theme_support('custom-background');
    
    // Add support for custom header
    add_theme_support('custom-header');
    
    // Add support for post formats
    add_theme_support('post-formats', array(
        'aside',
        'image',
        'video',
        'quote',
        'link',
        'gallery',
        'audio',
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'moderncaveman'),
        'footer' => __('Footer Menu', 'moderncaveman'),
    ));
    
    // Set content width
    if (!isset($content_width)) {
        $content_width = 860;
    }
}
add_action('after_setup_theme', 'moderncaveman_setup');

/**
 * Enqueue scripts and styles
 */
function moderncaveman_scripts() {
    // Enqueue main stylesheet
    wp_enqueue_style('moderncaveman-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Enqueue custom CSS
    wp_enqueue_style('moderncaveman-custom', get_template_directory_uri() . '/assets/css/styles.css', array(), '1.0.0');
    wp_enqueue_style('moderncaveman-pages', get_template_directory_uri() . '/assets/css/pages.css', array(), '1.0.0');
    
    // Enqueue JavaScript
    wp_enqueue_script('moderncaveman-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);
    
    // Localize script for AJAX
    wp_localize_script('moderncaveman-main', 'moderncaveman_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('moderncaveman_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'moderncaveman_scripts');

/**
 * Add custom meta boxes for posts
 */
function moderncaveman_add_meta_boxes() {
    add_meta_box(
        'moderncaveman_post_meta',
        'ModernCaveman Post Options',
        'moderncaveman_post_meta_callback',
        'post',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'moderncaveman_add_meta_boxes');

/**
 * Meta box callback function
 */
function moderncaveman_post_meta_callback($post) {
    wp_nonce_field('moderncaveman_save_post_meta', 'moderncaveman_post_meta_nonce');
    
    $read_time = get_post_meta($post->ID, 'read_time', true);
    $featured_post = get_post_meta($post->ID, 'featured_post', true);
    
    ?>
    <p>
        <label for="read_time">Tiempo de Lectura:</label>
        <input type="text" id="read_time" name="read_time" value="<?php echo esc_attr($read_time); ?>" placeholder="5 min read" />
    </p>
    <p>
        <label>
            <input type="checkbox" name="featured_post" value="1" <?php checked($featured_post, '1'); ?> />
            Artículo Destacado
        </label>
    </p>
    <?php
}

/**
 * Save post meta data
 */
function moderncaveman_save_post_meta($post_id) {
    // Check if nonce is valid
    if (!isset($_POST['moderncaveman_post_meta_nonce']) || 
        !wp_verify_nonce($_POST['moderncaveman_post_meta_nonce'], 'moderncaveman_save_post_meta')) {
        return;
    }
    
    // Check if user has permissions to save data
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // Check if not an autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // Save read time
    if (isset($_POST['read_time'])) {
        update_post_meta($post_id, 'read_time', sanitize_text_field($_POST['read_time']));
    }
    
    // Save featured post
    $featured_post = isset($_POST['featured_post']) ? '1' : '0';
    update_post_meta($post_id, 'featured_post', $featured_post);
}
add_action('save_post', 'moderncaveman_save_post_meta');

/**
 * Custom excerpt length
 */
function moderncaveman_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'moderncaveman_excerpt_length');

/**
 * Custom excerpt more
 */
function moderncaveman_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'moderncaveman_excerpt_more');

/**
 * Add custom image sizes
 */
function moderncaveman_image_sizes() {
    add_image_size('moderncaveman-hero', 1200, 630, true);
    add_image_size('moderncaveman-thumb', 400, 300, true);
    add_image_size('moderncaveman-medium', 800, 600, true);
}
add_action('after_setup_theme', 'moderncaveman_image_sizes');

/**
 * Customize WordPress admin
 */
function moderncaveman_admin_customization() {
    // Remove unnecessary admin menu items
    remove_menu_page('edit-comments.php');
    
    // Customize admin footer
    function moderncaveman_admin_footer() {
        echo 'Powered by <a href="' . home_url() . '">ModernCaveman</a>';
    }
    add_filter('admin_footer_text', 'moderncaveman_admin_footer');
}
add_action('admin_init', 'moderncaveman_admin_customization');

/**
 * Add custom post types if needed
 */
function moderncaveman_custom_post_types() {
    // Register custom post type for testimonials
    register_post_type('testimonial', array(
        'labels' => array(
            'name' => 'Testimonials',
            'singular_name' => 'Testimonial',
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-format-quote',
    ));
}
add_action('init', 'moderncaveman_custom_post_types');

/**
 * Add custom taxonomies
 */
function moderncaveman_custom_taxonomies() {
    // Register custom taxonomy for article types
    register_taxonomy('article_type', 'post', array(
        'labels' => array(
            'name' => 'Article Types',
            'singular_name' => 'Article Type',
        ),
        'hierarchical' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'article-type'),
    ));
}
add_action('init', 'moderncaveman_custom_taxonomies');

/**
 * Security enhancements
 */
function moderncaveman_security() {
    // Remove WordPress version from head
    remove_action('wp_head', 'wp_generator');
    
    // Disable XML-RPC
    add_filter('xmlrpc_enabled', '__return_false');
    
    // Hide login errors
    add_filter('login_errors', function() {
        return 'Something went wrong!';
    });
}
add_action('init', 'moderncaveman_security');

/**
 * Performance optimizations
 */
function moderncaveman_performance() {
    // Remove unnecessary WordPress features
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
    
    // Disable emojis
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('admin_print_styles', 'print_emoji_styles');
}
add_action('init', 'moderncaveman_performance');

/**
 * Custom login logo
 */
function moderncaveman_custom_login_logo() {
    ?>
    <style type="text/css">
        #login h1 a, .login h1 a {
            background-image: url(<?php echo get_template_directory_uri(); ?>/assets/images/logo.png);
            background-size: contain;
            width: 300px;
            height: 60px;
        }
    </style>
    <?php
}
add_action('login_enqueue_scripts', 'moderncaveman_custom_login_logo');

/**
 * Customize admin bar
 */
function moderncaveman_admin_bar() {
    if (is_admin_bar_showing()) {
        echo '<style>
            .site-header { top: 32px; }
            @media (max-width: 782px) {
                .site-header { top: 46px; }
            }
        </style>';
    }
}
add_action('wp_head', 'moderncaveman_admin_bar');
