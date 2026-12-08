<?php
namespace DynamicElementorExtension\Modules\DynamicVisibility;

use DynamicElementorExtension\Modules\Conditions\CommerceVisibility;
use Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base;

class WCProductReviewed extends Base {

    /**
     * Returns the unique condition ID
     *
     * @return string
     */
    public function get_id() {
        return 'wc-product-reviewed';
    }

    /**
     * Returns the name displayed in the admin panel for this condition
     *
     * @return string
     */
    public function get_name() {
        return __('User Reviewed Product', 'hw-ele-woo-dynamic');
    }

    /**
     * Returns the condition group name for organizing in the visibility settings
     *
     * @return string
     */
    public function get_group() {
        return 'WooCommerce Extra';
    }

    /**
     * Checks if the current user has reviewed the specified product
     *
     * @param array $args Arguments for visibility condition (includes 'type' for show/hide)
     * @return bool True if condition is met, false otherwise
     */
    public function check($args = array()) {
        return CommerceVisibility::wc_product_reviewed($args, get_post());
    }

    /**
     * Specify that this condition is not for field-based use
     *
     * @return bool
     */
    public function is_for_fields() {
        return false;
    }

    /**
     * Indicate that value detection is not required for this condition
     *
     * @return bool
     */
    public function need_value_detect() {
        return false;
    }
}
