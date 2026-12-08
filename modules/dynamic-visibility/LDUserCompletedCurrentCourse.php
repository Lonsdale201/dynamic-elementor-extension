<?php

namespace DynamicElementorExtension\Modules\DynamicVisibility;

use DynamicElementorExtension\Modules\Conditions\LearningVisibility;
use Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base;

class LDUserCompletedCurrentCourse extends Base {

    /**
     * Condition ID for visibility rule
     *
     * @return string
     */
    public function get_id() {
        return 'ld-user-completed-current-course';
    }

    /**
     * Condition display name for admin panel
     *
     * @return string
     */
    public function get_name() {
        return __('Course Completed', 'hw-ele-woo-dynamic');
    }

    /**
     * Group under which this condition falls in the visibility settings
     *
     * @return string
     */
    public function get_group() {
        return 'LearnDash';
    }

    /**
     * Main check function to determine if the condition is met
     *
     * @param array $args Visibility condition arguments
     * @return bool
     */
    public function check( $args = array() ) {
        return LearningVisibility::ld_user_completed_current_course($args, get_post());
    }

    /**
     * Set this condition not to be for form fields
     *
     * @return bool
     */
    public function is_for_fields() {
        return false;
    }

    /**
     * Indicate that value detection is not needed
     *
     * @return bool
     */
    public function need_value_detect() {
        return false;
    }
}
