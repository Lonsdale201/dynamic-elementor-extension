<?php

namespace DynamicElementorExtension\WooTags;

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;
use WC_Customer;

class TotalSpent extends Tag {

    public function get_name() {
        return 'total-spent';
    }

    public function get_title() {
        return __('Total Spent', 'hw-ele-woo-dynamic');
    }

    public function get_group() {
        return 'woo-extras-user';
    }

    public function get_categories() {
        return ['number', 'text'];
    }

    protected function register_controls() {
        $this->tag_control(
            'formatted_output',
            [
                'label' => __('Formatted Output', 'hw-ele-woo-dynamic'),
                'type' => 'switcher',
                'label_on' => __('Yes', 'hw-ele-woo-dynamic'),
                'label_off' => __('No', 'hw-ele-woo-dynamic'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );
    }

    public function render() {
        $user_id = get_current_user_id();

        if (!$user_id) {
            echo '';
            return;
        }

        $customer = new WC_Customer($user_id);
        $total_spent = $customer->get_total_spent();

        if ('yes' === $this->tag_settings('formatted_output')) {
            echo esc_html(wc_price($total_spent));
        } else {
            echo esc_html($total_spent);
        }
    }
}
