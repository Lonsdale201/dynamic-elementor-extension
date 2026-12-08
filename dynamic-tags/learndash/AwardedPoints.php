<?php
namespace DynamicElementorExtension\WooTags\LearnDash;

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;
use DynamicElementorExtension\Modules\Helpers\LDQuery;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * AwardedPoints Elementor Dynamic Tag
 *
 * Displays the points awarded for a specific course in Elementor.
 */
class AwardedPoints extends Tag {

    /**
     * Get tag name.
     *
     * @return string
     */
    public function get_name() {
        return 'awarded-points';
    }

    /**
     * Get tag title.
     *
     * @return string
     */
    public function get_title() {
        return __( 'Awarded on Completions', 'hw-ele-woo-dynamic' );
    }

    /**
     * Get tag group.
     *
     * @return string
     */
    public function get_group() {
        return 'ld_extras_courses';
    }

    /**
     * Get tag categories.
     *
     * Adds the tag to both text and number categories.
     *
     * @return array
     */
    public function get_categories() {
        return [ 
            'text',
            'number'
        ];
    }

    /**
     * Register controls for visibility.
     *
     * Adds options for visibility settings based on user access.
     *
     * @return void
     */
    protected function register_controls() {
        $this->tag_control(
            'visibility',
            [
                'label' => __( 'Visibility', 'hw-ele-woo-dynamic' ),
                'type' => 'select',
                'options' => LDQuery::get_visibility_options(), 
                'default' => 'everyone',
            ]
        );
    }

    /**
     * Render the awarded points for the course.
     *
     * Displays points if the user has access to the course based on visibility setting.
     *
     * @return void
     */
    public function render() {
        $course_id = $this->tag_course_id();

        // Exit if no course ID is available.
        if (!$course_id) {
            echo '';
            return;
        }

        $settings = $this->tag_settings();
        $visibility = $settings['visibility'];

        // Check user access based on visibility setting.
        if ('enrolled' === $visibility && !LDQuery::user_has_access($course_id)) {
            echo '';
            return;
        }

        // Retrieve and display awarded points if available.
        $awarded_points = learndash_get_setting($course_id, 'course_points');
        if (!empty($awarded_points) && $awarded_points > 0) {
            echo esc_html($awarded_points);
        } else {
            echo '';
        }
    }
}
