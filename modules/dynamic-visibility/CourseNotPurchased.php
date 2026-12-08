<?php

namespace DynamicElementorExtension\Modules\DynamicVisibility;

use DynamicElementorExtension\Modules\Conditions\LearningVisibility;
use Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base;

class CourseNotPurchased extends Base {

    /**
     * Retrieve the condition's unique ID.
     *
     * @return string
     */
    public function get_id() {
        return 'course-not-purchased';
    }

    /**
     * Retrieve the condition's display name.
     *
     * @return string
     */
    public function get_name() {
        return __('Course Not Enrolled', 'hw-ele-woo-dynamic');
    }

    /**
     * Assign this condition to the LearnDash group.
     *
     * @return string
     */
    public function get_group() {
        return 'LearnDash';
    }

    /**
     * Check if the user is not enrolled in the course.
     *
     * @param array $args Array of arguments specifying display conditions.
     * @return bool True if the condition meets the requirement to show/hide.
     */
    public function check($args = array()) {
        return LearningVisibility::course_not_purchased($args, get_post());
    }

    /**
     * Set condition usage to general content display rather than fields.
     *
     * @return bool
     */
    public function is_for_fields() {
        return false;
    }

    /**
     * Disable value detection for this condition, as it's not required.
     *
     * @return bool
     */
    public function need_value_detect() {
        return false;
    }
}
