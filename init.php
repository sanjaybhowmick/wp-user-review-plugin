<?php
/*
Plugin Name: Custom Review Plugin
Description: A custom Elementor plugin for review submission and display with admin management.
Version: 1.0
Author: Sanjay Bhowmick
Author URI: https://github.com/sanjaybhowmick/wp-user-review-plugin
*/

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Create custom table on plugin activation
register_activation_hook(__FILE__, 'ctp_create_table');
function ctp_create_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'custom_reviews';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        name varchar(255) NOT NULL,
        profile_image varchar(255) NOT NULL,
        company_name varchar(255) NOT NULL,
        location varchar(255) NOT NULL,
        work_done varchar(255) NOT NULL,
        review_text text NOT NULL,
        star_rating float NOT NULL,
        is_published boolean DEFAULT 0,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);

    // Log table creation result
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        error_log('Custom Review Plugin: Failed to create table ' . $table_name);
    }
}

// Enqueue styles and scripts, including Slick Slider
add_action('wp_enqueue_scripts', 'ctp_enqueue_assets');
function ctp_enqueue_assets() {
    // Enqueue plugin styles
    wp_enqueue_style('ctp-custom-style', plugins_url('assets/css/custom-review.css', __FILE__));
    // Enqueue Slick Slider CSS
    wp_enqueue_style('slick-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css');
    // Enqueue plugin scripts
    wp_enqueue_script('ctp-custom-script', plugins_url('assets/js/custom-review.js', __FILE__), array('jquery'), '1.2', true);
    // Enqueue Slick Slider JS
    wp_enqueue_script('slick-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), '1.8.1', true);
    // Localize script for AJAX URL and nonce
    wp_localize_script('ctp-custom-script', 'ctp_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('ctp_review_nonce')
    ));
}

// Register Elementor widgets
add_action('elementor/widgets/register', 'ctp_register_elementor_widgets');
function ctp_register_elementor_widgets($widgets_manager) {
    require_once(__DIR__ . '/widgets/review-form-widget.php');
    require_once(__DIR__ . '/widgets/review-slider-widget.php');
    $widgets_manager->register(new \CTP_Review_Form_Widget());
    $widgets_manager->register(new \CTP_Review_Slider_Widget());
}

// Handle form submission
add_action('wp_ajax_ctp_submit_review', 'ctp_submit_review');
add_action('wp_ajax_nopriv_ctp_submit_review', 'ctp_submit_review');
function ctp_submit_review() {
    // Verify nonce
    if (!check_ajax_referer('ctp_review_nonce', 'nonce', false)) {
        wp_send_json_error(array('message' => 'Security check failed.'));
        return;
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'custom_reviews';

    // Validate inputs
    if (empty($_POST['name']) || empty($_POST['company_name']) || empty($_POST['location']) || 
        empty($_POST['work_done']) || empty($_POST['review_text']) || empty($_POST['star_rating'])) {
        wp_send_json_error(array('message' => 'All fields are required.'));
        return;
    }

    // Sanitize inputs
    $name = sanitize_text_field($_POST['name']);
    $company_name = sanitize_text_field($_POST['company_name']);
    $location = sanitize_text_field($_POST['location']);
    $work_done = sanitize_text_field($_POST['work_done']);
    $review_text = sanitize_textarea_field($_POST['review_text']);
    $star_rating = floatval($_POST['star_rating']);
    if ($star_rating < 1 || $star_rating > 5) {
        wp_send_json_error(array('message' => 'Invalid star rating.'));
        return;
    }

    // Handle file upload
    $profile_image = '';
    if (!empty($_FILES['profile_image']['name'])) {
        $upload = wp_upload_bits($_FILES['profile_image']['name'], null, file_get_contents($_FILES['profile_image']['tmp_name']));
        if ($upload['error']) {
            error_log('Custom review Plugin: File upload failed - ' . $upload['error']);
            wp_send_json_error(array('message' => 'File upload failed: ' . $upload['error']));
            return;
        }
        $profile_image = $upload['url'];
    } else {
        wp_send_json_error(array('message' => 'Profile image is required.'));
        return;
    }

    // Insert into database
    $result = $wpdb->insert($table_name, array(
        'name' => $name,
        'profile_image' => $profile_image,
        'company_name' => $company_name,
        'location' => $location,
        'work_done' => $work_done,
        'review_text' => $review_text,
        'star_rating' => $star_rating,
        'is_published' => 0,
        'created_at' => current_time('mysql')
    ));

    if ($result === false) {
        error_log('Custom review Plugin: Database insert failed - ' . $wpdb->last_error);
        wp_send_json_error(array('message' => 'Failed to save review to database.'));
        return;
    }

    // Send admin email
    $admin_email = get_option('admin_email');
    $subject = 'New review Submission';
    $message = "New review submitted:\n\nName: $name\nCompany: $company_name\nLocation: $location\nWork Done: $work_done\nReview: $review_text\nRating: $star_rating";
    wp_mail($admin_email, $subject, $message);

    wp_send_json_success(array('message' => 'Thank you for your review!'));
}

// Admin menu for review management
add_action('admin_menu', 'ctp_admin_menu');
function ctp_admin_menu() {
    add_menu_page(
        'Reviews',
        'Reviews',
        'manage_options',
        'ctp-reviews',
        'ctp_admin_page',
        'dashicons-star-filled',
        21
    );
}

function ctp_admin_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'custom_reviews';

    // Handle delete
    if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
        $wpdb->delete($table_name, array('id' => intval($_GET['id'])));
        echo '<div class="updated"><p>review deleted.</p></div>';
    }

    // Handle publish/unpublish
    if (isset($_GET['action']) && in_array($_GET['action'], ['publish', 'unpublish']) && isset($_GET['id'])) {
        $wpdb->update($table_name, array('is_published' => $_GET['action'] === 'publish' ? 1 : 0), array('id' => intval($_GET['id'])));
        echo '<div class="updated"><p>review ' . $_GET['action'] . 'ed.</p></div>';
    }

    // Handle edit
    if (isset($_POST['ctp_edit_review'])) {
        $id = intval($_POST['id']);
        $wpdb->update($table_name, array(
            'name' => sanitize_text_field($_POST['name']),
            'company_name' => sanitize_text_field($_POST['company_name']),
            'location' => sanitize_text_field($_POST['location']),
            'work_done' => sanitize_text_field($_POST['work_done']),
            'review_text' => sanitize_textarea_field($_POST['review_text']),
            'star_rating' => floatval($_POST['star_rating']),
        ), array('id' => $id));
        echo '<div class="updated"><p>review updated.</p></div>';
    }

    $reviews = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");
    ?>
    <div class="wrap">
        <h1>Review Management</h1>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Company</th>
                    <th>Location</th>
                    <th>Work Done</th>
                    <th>Review</th>
                    <th>Rating</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reviews as $review) : ?>
                    <tr>
                        <td><?php echo esc_html($review->name); ?></td>
                        <td><?php echo esc_html($review->company_name); ?></td>
                        <td><?php echo esc_html($review->location); ?></td>
                        <td><?php echo esc_html($review->work_done); ?></td>
                        <td><?php echo esc_html($review->review_text); ?></td>
                        <td><?php echo esc_html($review->star_rating); ?></td>
                        <td><img src="<?php echo esc_url($review->profile_image); ?>" width="50" /></td>
                        <td><?php echo $review->is_published ? 'Published' : 'Unpublished'; ?></td>
                        <td><?php echo esc_html($review->created_at); ?></td>
                        <td>
                            <a href="?page=ctp-reviews&action=edit&id=<?php echo $review->id; ?>">Edit</a> |
                            <a href="?page=ctp-reviews&action=delete&id=<?php echo $review->id; ?>" onclick="return confirm('Are you sure?')">Delete</a> |
                            <a href="?page=ctp-reviews&action=<?php echo $review->is_published ? 'unpublish' : 'publish'; ?>&id=<?php echo $review->id; ?>">
                                <?php echo $review->is_published ? 'Unpublish' : 'Publish'; ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) :
            $id = intval($_GET['id']);
            $review = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $id));
        ?>
            <h2>Edit review</h2>
            <form method="post">
                <input type="hidden" name="id" value="<?php echo $review->id; ?>">
                <p><label>Name: <input type="text" name="name" value="<?php echo esc_attr($review->name); ?>" required></label></p>
                <p><label>Company Name: <input type="text" name="company_name" value="<?php echo esc_attr($review->company_name); ?>" required></label></p>
                <p><label>Location: <input type="text" name="location" value="<?php echo esc_attr($review->location); ?>" required></label></p>
                <p><label>Work Done: <input type="text" name="work_done" value="<?php echo esc_attr($review->work_done); ?>" required></label></p>
                <p><label>Review Text: <textarea name="review_text" required><?php echo esc_textarea($review->review_text); ?></textarea></label></p>
                <p><label>Star Rating: <input type="number" step="0.5" min="0" max="5" name="star_rating" value="<?php echo esc_attr($review->star_rating); ?>" required></label></p>
                <p><input type="submit" name="ctp_edit_review" value="Update review" class="button button-primary"></p>
            </form>
        <?php endif; ?>
    </div>
    <?php
}

// Shortcode for review slider
add_shortcode('ctp_review_slider', 'ctp_review_slider_shortcode');
function ctp_review_slider_shortcode() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'custom_reviews';
    $reviews = $wpdb->get_results("SELECT * FROM $table_name WHERE is_published = 1 ORDER BY created_at DESC");

    ob_start();
    ?>
    <div class="ctp-review-slider">
        <?php foreach ($reviews as $review) : ?>
            <div class="ctp-review-slide">
                <img src="<?php echo esc_url($review->profile_image); ?>" alt="Profile" class="ctp-profile-image">
                <h3><?php echo esc_html($review->name); ?> | <?php echo esc_html($review->company_name); ?>, <?php echo esc_html($review->work_done); ?></h3>
                <p class="ctp-location"><?php echo esc_html($review->location); ?></p>
                <p class="ctp-review-text"><?php echo esc_html($review->review_text); ?></p>
                <div class="ctp-star-rating"><?php echo str_repeat('★', floor($review->star_rating)) . str_repeat('☆', 5 - floor($review->star_rating)); ?></div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
}
?>