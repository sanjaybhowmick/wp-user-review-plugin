<?php
class CTP_Review_Form_Widget extends \Elementor\Widget_Base {
    public function get_name() { return 'ctp_review_form'; }
    public function get_title() { return 'review Form'; }
    public function get_icon() { return 'eicon-form-horizontal'; }
    public function get_categories() { return ['general']; }

    protected function render() {
        ?>
        <form id="ctp-review-form" enctype="multipart/form-data">
            <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('ctp_review_nonce'); ?>">
            <input type="hidden" name="action" value="ctp_submit_review">
            <div class="ctp-form-field">
                <label for="name">Name *</label>
                <input type="text"  class="reviewsmfield" name="name" required>
            </div>
            <div class="ctp-form-field">
                <label for="profile_image">Profile Image *</label>
                <input type="file" name="profile_image" accept="image/*" required>
            </div>
            <div class="ctp-form-field">
                <label for="company_name">Company Name *</label>
                <input type="text" class="reviewsmfield" name="company_name" required>
            </div>
            <div class="ctp-form-field">
                <label for="location">Place, Country *</label>
                <input type="text" class="reviewsmfield" name="location" required>
            </div>
            <div class="ctp-form-field">
                <label for="work_done">Work Done *</label>
                <input type="text" class="reviewsmfield" name="work_done" required>
            </div>
            <div class="ctp-form-field">
                <label for="review_text">Review Text *</label>
                <textarea name="review_text" class="reviewbgfield" required></textarea>
            </div>
            <div class="ctp-form-field">
                <label>Star Rating *</label>
                <div class="ctp-star-rating-input">
                    <input type="radio" name="star_rating" value="1" id="star1" required>
                    <label for="star1">★</label>
                    <input type="radio" name="star_rating" value="2" id="star2">
                    <label for="star2">★</label>
                    <input type="radio" name="star_rating" value="3" id="star3">
                    <label for="star3">★</label>
                    <input type="radio" name="star_rating" value="4" id="star4">
                    <label for="star4">★</label>
                    <input type="radio" name="star_rating" value="5" id="star5">
                    <label for="star5">★</label>
                </div>
            </div>
            <button type="submit" class="customformsubmitbtn">Submit Review</button>
            
        </form>
        <div id="ctp-form-message" style="display: none;"></div>
        <?php
    }
}
?>