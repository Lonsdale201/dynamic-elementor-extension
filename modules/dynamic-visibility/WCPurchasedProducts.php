<?php

namespace DynamicElementorExtension\Modules\DynamicVisibility;

use DynamicElementorExtension\Modules\Conditions\CommerceVisibility;
use Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base;

class WCPurchasedProducts extends Base {

    /**
     * Returns the unique condition ID.
     *
     * @return string
     */
    public function get_id() {
        return 'wc-purchased-products';
    }

    /**
     * Returns the display name for this condition.
     *
     * @return string
     */
    public function get_name() {
        return __('Purchased Products', 'hw-ele-woo-dynamic');
    }

    /**
     * Returns the condition group.
     *
     * @return string
     */
    public function get_group() {
        return 'WooCommerce Extra';
    }

    /**
     * Check if the current user has purchased any of the selected products.
     *
     * @param array $args Condition arguments including 'type' (show/hide) and 'condition_settings'.
     * @return bool
     */
    public function check($args = []) {
        return CommerceVisibility::wc_purchased_products($args);
    }

    /**
     * Define custom controls — Elementor Pro AJAX-powered query control for product search.
     *
     * @return array
     */
    public function get_custom_controls() {
        return [
            'selected_products' => ProductSelector::control(
                __('Select Products', 'hw-ele-woo-dynamic'),
                __('If multiple products are selected, the condition uses OR logic — at least one must have been purchased.', 'hw-ele-woo-dynamic')
            ),
        ];
    }

    /**
     * This condition is not for field-based use.
     *
     * @return bool
     */
    public function is_for_fields() {
        return false;
    }

    /**
     * Value detection is not required.
     *
     * @return bool
     */
    public function need_value_detect() {
        return false;
    }
}
