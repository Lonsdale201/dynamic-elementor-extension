<?php

namespace DynamicElementorExtension\WooTags;

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;

class PurchasedBadge extends Tag {

    public function get_name() {
        return 'purchased-badge';
    }

    public function get_title() {
        return __('Purchased Badge', 'hw-ele-woo-dynamic');
    }

    public function get_group() {
        return 'woo-extras';
    }

    public function get_categories() {
        return ['text'];
    }

    protected function register_controls() {
        $this->tag_control(
            'purchased_text',
            [
                'label' => __('Purchased Text', 'hw-ele-woo-dynamic'),
                'type' => 'text',
                'default' => __('You have purchased this in the past. Buy again?', 'hw-ele-woo-dynamic'),
            ]
        );
    }

    public function render() {
        if (!is_user_logged_in() || !($this->is_token() ? $this->tag_product() : is_product())) {
            return;
        }

        $user_id = get_current_user_id();
        $product_id = $this->tag_post_id();
        
        if (wc_customer_bought_product('', $user_id, $product_id)) {
            $purchased_text = $this->tag_settings('purchased_text');
            echo esc_html($purchased_text);
        }
    }
}
