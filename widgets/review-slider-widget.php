<?php
class CTP_Review_Slider_Widget extends \Elementor\Widget_Base {
    public function get_name() { return 'ctp_review_slider'; }
    public function get_title() { return 'Review Slider'; }
    public function get_icon() { return 'eicon-slider-album'; }
    public function get_categories() { return ['general']; }

    protected function render() {
        echo do_shortcode('[ctp_review_slider]');
    }
}
?>