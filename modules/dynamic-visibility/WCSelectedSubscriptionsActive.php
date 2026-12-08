<?php

namespace DynamicElementorExtension\Modules\DynamicVisibility;

use DynamicElementorExtension\Modules\Conditions\CommerceVisibility;
use Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base;

class WCSelectedSubscriptionsActive extends Base {

    /**
     * Returns the unique condition ID.
     *
     * @return string
     */
    public function get_id() {
        return 'wc-selected-subscriptions-active';
    }

    /**
     * Returns the display name for this condition.
     *
     * @return string
     */
    public function get_name() {
        return __('Has Selected Subscription Active', 'hw-ele-woo-dynamic');
    }

    /**
     * Returns the condition group.
     *
     * @return string
     */
    public function get_group() {
        return 'Woo Subscriptions';
    }

    /**
     * Check if the current user has an active or pending-cancellation subscription
     * for any of the selected subscription products.
     *
     * @param array $args Condition arguments including 'type' (show/hide) and 'condition_settings'.
     * @return bool
     */
    public function check($args = []) {
        return CommerceVisibility::wc_selected_subscriptions_active($args);
    }

    /**
     * Define custom controls — Elementor Pro AJAX-powered query control for subscription product search.
     *
     * @return array
     */
    public function get_custom_controls() {
        return [
            'selected_subscription_products' => ProductSelector::control(
                __('Select Subscription Products', 'hw-ele-woo-dynamic'),
                __('If multiple products are selected, the condition uses OR logic — at least one must have an active subscription.', 'hw-ele-woo-dynamic')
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
