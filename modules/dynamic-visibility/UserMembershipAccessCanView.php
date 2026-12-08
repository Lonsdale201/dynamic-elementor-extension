<?php

namespace DynamicElementorExtension\Modules\DynamicVisibility;

use DynamicElementorExtension\Modules\Conditions\CommerceVisibility;
use Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base;

class UserMembershipAccessCanView extends Base {

    /**
     * Returns the unique ID for the condition
     * 
     * @return string
     */
    public function get_id() {
        return 'user-membership-access-can-view';
    }

    /**
     * Returns the display name for the condition in the admin panel
     * 
     * @return string
     */
    public function get_name() {
        return __( 'User Membership Access Can View', 'hw-ele-woo-dynamic' );
    }

    /**
     * Defines the group this condition belongs to in JetEngine's visibility settings
     * 
     * @return string
     */
    public function get_group() {
        return 'Woo Membership';
    }

    /**
     * Main check method to determine if the user can view the current post based on membership
     * 
     * @param array $args Arguments for the visibility check
     * @return bool True if the condition is met, false otherwise
     */
    public function check( $args = array() ) {
        return CommerceVisibility::user_membership_access_can_view($args, get_post());
    }

    /**
     * Specifies that this condition is not intended for form fields
     * 
     * @return bool
     */
    public function is_for_fields() {
        return false;
    }

    /**
     * Specifies that no value detection is necessary for this condition
     * 
     * @return bool
     */
    public function need_value_detect() {
        return false;
    }
}
