<?php

namespace DynamicElementorExtension\Modules\DynamicVisibility;

use DynamicElementorExtension\Modules\Conditions\LearningVisibility;
use Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base;

class CoursePartOfSpecificGroups extends Base {

    /**
     * Retrieve the unique identifier for this condition.
     *
     * @return string
     */
    public function get_id() {
        return 'course-part-of-specific-groups';
    }

    /**
     * Retrieve the display name for this condition.
     *
     * @return string
     */
    public function get_name() {
        return __('Course Part of Specific Groups', 'hw-ele-woo-dynamic');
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
     * Check if the current course is part of any selected LearnDash group.
     *
     * @param array $args Array containing parameters specifying display conditions.
     * @return bool True if the course is part of any selected group, false otherwise.
     */
    public function check($args = []) {
        return LearningVisibility::course_part_of_specific_groups($args, get_post());
    }

    /**
     * Retrieve available LearnDash groups for the select2 control.
     *
     * @return array Associative array of group IDs and names.
     */
    private function get_learndash_groups() {
        return LearningVisibility::get_learndash_groups();
    }

    /**
     * Define custom controls for this condition.
     *
     * @return array Controls configuration.
     */
    public function get_custom_controls() {
        $group_options = $this->get_learndash_groups();

        return [
            'selected_groups' => [
                'label'    => __('Select Groups', 'hw-ele-woo-dynamic'),
                'type'     => 'select2',
                'multiple' => true,
                'default'  => [],
                'options'  => $group_options,
            ],
            'course_name_contain' => [
                'label'       => __('Group Name Contain', 'hw-ele-woo-dynamic'),
                'type'        => 'text',
                'default'     => '',
                'description' => __('If both options are filled, the condition will evaluate using an OR relationship.', 'hw-ele-woo-dynamic'),
            ],
        ];
    }

    /**
     * Indicate that this condition is not for field-specific visibility.
     *
     * @return bool
     */
    public function is_for_fields() {
        return false;
    }

    /**
     * Indicate that value detection is not required for this condition.
     *
     * @return bool
     */
    public function need_value_detect() {
        return false;
    }
}
