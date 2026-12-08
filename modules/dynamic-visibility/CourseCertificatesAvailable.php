<?php

namespace DynamicElementorExtension\Modules\DynamicVisibility;

use DynamicElementorExtension\Modules\Conditions\LearningVisibility;
use Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base;

class CourseCertificatesAvailable extends Base {

    /**
     * Retrieve the condition's unique ID.
     *
     * @return string
     */
    public function get_id() {
        return 'course-certificates-available';
    }

    /**
     * Retrieve the condition's display name.
     *
     * @return string
     */
    public function get_name() {
        return __('Course Certificates Available', 'hw-ele-woo-dynamic');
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
     * Check if a certificate is assigned to the course.
     *
     * @param array $args Array of arguments specifying display conditions.
     * @return bool True if the condition meets the requirement to show/hide.
     */
    public function check($args = array()) {
        return LearningVisibility::course_certificates_available($args, get_post());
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
