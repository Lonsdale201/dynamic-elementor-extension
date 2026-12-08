<?php
namespace DynamicElementorExtension\Modules\DynamicVisibility;

use DynamicElementorExtension\Modules\Conditions\CommerceVisibility;
use Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base;

class WCAccessMemberships extends \Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base {

    /**
     * Returns the unique ID for the condition
     * 
     * @return string
     */
    public function get_id() {
        return 'wc-access-memberships';
    }

    /**
     * Returns the display name for the condition in the admin panel
     * 
     * @return string
     */
    public function get_name() {
        return __( 'Access Memberships', 'hw-ele-woo-dynamic' );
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
     * Main check function to verify if the user has access to specified memberships
     * 
     * @param array $args Arguments for the visibility check
     * @return bool True if the condition is met, false otherwise
     */
    public function check( $args = array() ) {
        return CommerceVisibility::wc_access_memberships($args);
    }

    /**
     * Retrieve custom controls for the visibility condition settings
     * 
     * @return array List of controls including selectable memberships
     */
    public function get_custom_controls() {
        // Fetch all published membership plans
        $memberships = wc_memberships_get_membership_plans( array( 'post_status' => 'publish' ) );

        // Set up the options list, starting with 'Any Membership'
        $options = array(
            'any_membership' => __( 'Any Membership', 'hw-ele-woo-dynamic' ),
        );

        // Add each available membership to the options list by slug
        foreach ( $memberships as $membership ) {
            $options[ $membership->get_slug() ] = $membership->get_name();
        }

        // Return the control for selecting memberships
        return array(
            'selected_memberships' => array(
                'label'    => __( 'Select Memberships', 'hw-ele-woo-dynamic' ),
                'type'     => 'select2',
                'multiple' => true,
                'default'  => array(),
                'options'  => $options,
            ),
            'dee_wc_include_free_trial' => array(
                'label'   => __( 'Include Free Trial memberships', 'hw-ele-woo-dynamic' ),
                'type'    => 'switcher',
                'default' => '',
            ),
        );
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
     * Indicates that no value detection is necessary for this condition
     * 
     * @return bool
     */
    public function need_value_detect() {
        return false; 
    }
}
