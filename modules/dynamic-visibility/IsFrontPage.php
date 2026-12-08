<?php

namespace DynamicElementorExtension\Modules\DynamicVisibility;

use DynamicElementorExtension\Modules\Conditions\GeneralVisibility;
use Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base;

class IsFrontPage extends Base {

    /**
     * Retrieves a unique identifier for this condition.
     *
     * @return string
     */
    public function get_id() {
        return 'is-front-page';
    }

    /**
     * Retrieves the display name for this condition.
     *
     * @return string
     */
    public function get_name() {
        return __('Is Front Page', 'hw-ele-woo-dynamic');
    }

    /**
     * Assigns this condition to the custom group.
     *
     * @return string
     */
    public function get_group() {
        return 'Other';
    }

    /**
     * Checks if the current page is the front page.
     *
     * @param array $args Array containing parameters for display conditions.
     * @return bool True if the current page is the front page and the condition is set to "show", false otherwise.
     */
    public function check($args = []) {
        return GeneralVisibility::is_front_page($args, get_post());
    }

    /**
     * Indicates that this condition is not field-specific.
     *
     * @return bool
     */
    public function is_for_fields() {
        return false;
    }

    /**
     * Indicates that this condition does not require value detection.
     *
     * @return bool
     */
    public function need_value_detect() {
        return false;
    }
}
