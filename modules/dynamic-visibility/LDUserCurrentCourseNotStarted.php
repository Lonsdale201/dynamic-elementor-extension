<?php
namespace DynamicElementorExtension\Modules\DynamicVisibility;

use DynamicElementorExtension\Modules\Conditions\LearningVisibility;
use Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base;

/**
 * Class LDUserCurrentCourseNotStarted
 *
 * Checks if the current logged-in user has NOT started the current LearnDash course.
 */
class LDUserCurrentCourseNotStarted extends Base {

    /**
     * Condition ID (slug) used internally by JetEngine
     *
     * @return string
     */
    public function get_id() {
        return 'ld-user-current-course-not-started';
    }

    /**
     * Display name in the JetEngine admin UI
     *
     * @return string
     */
    public function get_name() {
        return __( 'Course Not Started', 'hw-ele-woo-dynamic' );
    }

    /**
     * Group name under which it appears in the JetEngine condition selection
     *
     * @return string
     */
    public function get_group() {
        return 'LearnDash';
    }

    /**
     * The main check function to determine if the user has NOT started the current course.
     * 
     * @param array $args Condition arguments (e.g. "type" => "show" or "hide")
     * @return bool true if condition is met, false otherwise
     */
    public function check( $args = array() ) {
        return LearningVisibility::ld_user_current_course_not_started($args, get_post());
    }

    /**
     * We don't use this condition for form fields
     *
     * @return bool
     */
    public function is_for_fields() {
        return false;
    }

    /**
     * We don't need a value detection for this condition
     *
     * @return bool
     */
    public function need_value_detect() {
        return false;
    }
}
