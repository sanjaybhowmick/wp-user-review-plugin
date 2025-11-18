# WordPress Custom User Review Plugin

**Plugin Name:** Custom User Review Plugin
**Author:** Sanjay Bhowmick
**Author URI:** [https://github.com/sanjaybhowmick/wp-user-review-plugin]
**Version:** 1.2
**Requires at least:** 5.0
**Tested up to:** 6.x
**Requires PHP:** 7.0
**License:** GPL2 or later
**License URI:** https://www.gnu.org/licenses/gpl-2.0.html
**Tags:** review, review, elementor, slider, feedback, custom table

---

## Description

The Custom Review Plugin is a comprehensive solution for collecting, managing, and displaying customer reviews and reviews on your WordPress website. It is specifically designed to integrate seamlessly with **Elementor** using dedicated widgets for the submission form and the review slider display.

All reviews are submitted via AJAX, stored in a **custom database table**, and require **manual admin approval** before being published, ensuring content quality and control.

## Features

* **Custom Database Table:** Stores all review data efficiently, separate from standard WordPress post types.
* **Elementor Review Form Widget:** Easily embed a submission form for users to provide their name, company, location, work done, review text, star rating, and upload a profile image.
* **Elementor Review Slider Widget:** Displays approved reviews in a sleek, responsive **Slick Slider**.
* **AJAX Submission:** Provides a smooth, non-reloading submission experience.
* **Admin Management Panel:** A dedicated "reviews" menu in the WordPress admin dashboard for:
    * Viewing all submissions.
    * **Publishing/Unpublishing** reviews.
    * **Editing** review details.
    * **Deleting** reviews.
* **Admin Email Notification:** The site administrator receives an email notification upon a new review submission.
* **Shortcode Support:** Includes a `[ctp_review_slider]` shortcode for use in classic editors or non-Elementor pages.

## Installation

1.  **Upload** the entire `custom-review-plugin` folder to the `/wp-content/plugins/` directory.
2.  **Activate** the plugin through the 'Plugins' menu in WordPress.
3.  Upon activation, a custom table named `wp_custom_reviews` (using your site's prefix) will be created in your database.

## Usage

### 1. Review Submission Form

1.  Edit any page or post with Elementor.
2.  Search for the **"Review Form"** widget.
3.  Drag and drop the widget onto your page.
4.  No additional configuration is required; the form is ready to collect submissions.

### 2. Review Management (Admin)

1.  Navigate to the new **"reviews"** menu item in your WordPress dashboard.
2.  Here you can see all submitted reviews, their details, and current status (Published/Unpublished).
3.  Use the **Actions** column to:
    * `Publish` or `Unpublish` a review (only published reviews show on the front end).
    * `Edit` a review's text, rating, and other fields.
    * `Delete` a review.

### 3. Review Slider Display

1.  **Using Elementor (Recommended):**
    * Edit a page with Elementor.
    * Search for the **"Review Slider"** widget.
    * Drag and drop the widget onto your page.
    * Only **Published** reviews will appear in the slider.
2.  **Using Shortcode:**
    * Place the shortcode `[ctp_review_slider]` anywhere shortcodes are supported (e.g., in the Classic Editor or a Shortcode widget).

## Database Table Structure

The plugin creates the following table:

| Column | Type | Null | Default | Description |
| :--- | :--- | :--- | :--- | :--- |
| **id** | bigint(20) | NO | AUTO\_INCREMENT | Primary key, unique ID. |
| **name** | varchar(255) | NO | | Reviewer's name. |
| **profile\_image** | varchar(255) | NO | | URL of the uploaded profile image. |
| **company\_name** | varchar(255) | NO | | Reviewer's company. |
| **location** | varchar(255) | NO | | Reviewer's location. |
| **work\_done** | varchar(255) | NO | | Description of the work/project. |
| **review\_text** | text | NO | | The full text of the review. |
| **star\_rating** | float | NO | | Rating from 1.0 to 5.0. |
| **is\_published** | boolean | YES | 0 | **1** for published, **0** for pending/unpublished. |
| **created\_at** | datetime | YES | CURRENT\_TIMESTAMP | Submission date and time. |

## Changelog


### 1.0 - Initial Release

* Core plugin functionality with custom table creation.
* Elementor form submission and slider display widgets.