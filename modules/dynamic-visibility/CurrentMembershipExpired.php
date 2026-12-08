<?php

namespace DynamicElementorExtension\Modules\DynamicVisibility;

use DynamicElementorExtension\Modules\Conditions\CommerceVisibility;
use Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base;

class CurrentMembershipExpired extends Base {

    /**
     * Retrieve the unique identifier for this condition.
     *
     * @return string
     */
    public function get_id() {
        return 'current-membership-expired';
    }

    /**
     * Retrieve the display name for this condition.
     *
     * @return string
     */
    public function get_name() {
        return __( 'Current Membership Expired', 'hw-ele-woo-dynamic' );
    }

    /**
     * Assign this condition to the Woo Membership group.
     *
     * @return string
     */
    public function get_group() {
        return 'Woo Membership';
    }

    /**
     * Check if the user's current membership has expired.
     *
     * @param array $args Array containing parameters specifying display conditions.
     * @return bool True if the membership is expired and condition is set to 'show', false otherwise.
     */
    public function check($args = []) {
        return CommerceVisibility::current_membership_expired($args, get_post());
    }

    /**
     * Set custom controls for this condition if needed.
     *
     * @return void
     */
    public function get_custom_controls() {
        // Custom controls are not required for this condition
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
