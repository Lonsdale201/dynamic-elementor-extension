<?php
namespace DynamicElementorExtension\WooTags\LearnDash;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;

/**
 * CourseResumeText Elementor Dynamic Tag
 *
 * Displays a custom resume text based on the user's progress in a course in Elementor.
 */
class CourseResumeText extends Tag {

    /**
     * Returns the unique name identifier for this tag.
     *
     * @return string
     */
    public function get_name() {
        return 'course-resume-text';
    }

    /**
     * Returns the title of this tag for display in Elementor.
     *
     * @return string
     */
    public function get_title() {
        return __( 'Course Resume Text', 'hw-ele-woo-dynamic' );
    }

    /**
     * Returns the group ID to categorize this tag in Elementor.
     *
     * @return string
     */
    public function get_group() {
        return 'ld_extras_courses';
    }

    /**
     * Returns the categories for this tag.
     *
     * @return array
     */
    public function get_categories() {
        return [ 'text' ];
    }

    /**
     * Registers controls for custom text options in Elementor.
     *
     * Adds controls to customize text for each course state: in progress, not started, completed, and not owned.
     *
     * @return void
     */
    protected function register_controls() {
        $this->tag_control(
            'in_progress_text',
            [
                'label'   => __( 'In Progress Text', 'hw-ele-woo-dynamic' ),
                'type'    => 'text',
                'default' => 'Continue Learning',
            ]
        );

        $this->tag_control(
            'not_started_text',
            [
                'label'   => __( 'Not Started Text', 'hw-ele-woo-dynamic' ),
                'type'    => 'text',
                'default' => 'Start Course',
            ]
        );

        $this->tag_control(
            'completed_text',
            [
                'label'   => __( 'Completed Text', 'hw-ele-woo-dynamic' ),
                'type'    => 'text',
                'default' => 'Read More',
            ]
        );

        $this->tag_control(
            'user_not_have_course_text',
            [
                'label'   => __( 'Not Owned Text', 'hw-ele-woo-dynamic' ),
                'type'    => 'text',
                'default' => 'Get Started',
            ]
        );
    }

    /**
     * Renders the appropriate resume text based on course progress.
     *
     * Outputs the custom text defined by the user for the course's current state:
     * - "In Progress" if the user has started but not completed the course
     * - "Not Started" if the user has access but has not started
     * - "Completed" if the user has finished the course
     * - "Not Owned" if the user does not have access
     *
     * @return void
     */
    public function render() {
        $post = $this->tag_post();

        if ( 'sfwd-courses' !== get_post_type( $post ) ) {
            echo ''; 
            return;
        }

        $course_id = $post->ID;
        $user_id   = get_current_user_id();

        if ( $user_id && sfwd_lms_has_access( $course_id, $user_id ) ) {

            $progress = learndash_course_progress( [
                'user_id'   => $user_id,
                'course_id' => $course_id,
                'array'     => true,
            ] );

            if ( isset( $progress['completed'], $progress['total'] ) ) {
                $completed_steps = (int) $progress['completed'];
                $total_steps     = (int) $progress['total'];

                if ( $completed_steps === $total_steps && $total_steps !== 0 ) {
                    echo esc_html( $this->tag_settings( 'completed_text' ) );
                } elseif ( $completed_steps > 0 ) {
                    echo esc_html( $this->tag_settings( 'in_progress_text' ) );
                } else {
                    echo esc_html( $this->tag_settings( 'not_started_text' ) );
                }
            } else {
                echo esc_html( $this->tag_settings( 'in_progress_text' ) );
            }

        } else {
            echo esc_html( $this->tag_settings( 'user_not_have_course_text' ) );
        }
    }
}
