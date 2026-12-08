<?php

namespace DynamicElementorExtension\WooTags\Membership;

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;
use WC_Memberships;
class RestrictedProductsView extends Tag {

    public function get_name() {
        return 'restricted-products-view';
    }

    public function get_title() {
        return __('Restricted Products View (beta)', 'hw-ele-woo-dynamic');
    }

    public function get_group() {
        return 'woo-extras-user';
    }

    protected function register_controls() {
        $this->tag_control(
            'product_viewing_restricted_purchase_required_message',
            [
                'label' => esc_html__('Product Viewing Restricted (Purchase Required) Message', 'hw-ele-woo-dynamic'),
                'type' => 'textarea',
                'default' => esc_html__('This product can only be viewed by members.', 'hw-ele-woo-dynamic'),
            ]
        );

        $this->tag_control(
            'product_viewing_restricted_membership_required_message',
            [
                'label' => esc_html__('Product Viewing Restricted (Membership Required) Message', 'hw-ele-woo-dynamic'),
                'type' => 'textarea',
                'default' => esc_html__('This product can only be viewed by members.', 'hw-ele-woo-dynamic'),
            ]
        );

        $this->tag_control(
            'product_purchasing_restricted_purchase_required_message',
            [
                'label' => esc_html__('Product Buying Restricted (Purchase Required) Message', 'hw-ele-woo-dynamic'),
                'type' => 'textarea',
                'default' => esc_html__('This product can only be purchased by members.', 'hw-ele-woo-dynamic'),
            ]
        );

        $this->tag_control(
            'product_purchasing_restricted_membership_required_message',
            [
                'label' => esc_html__('Product Buying Restricted (Membership Required) Message', 'hw-ele-woo-dynamic'),
                'type' => 'textarea',
                'default' => esc_html__('This product can only be purchased by members.', 'hw-ele-woo-dynamic'),
            ]
        );
    }

    public function get_categories() {
        return ['text'];
    }

    public function render() {
        if (current_user_can('wc_memberships_access_all_restricted_content')) {
            echo '';
            return;
        }

        $product_id = $this->tag_post_id();
        $settings = $this->tag_display_settings();

        $viewing_restricted = wc_memberships_is_product_viewing_restricted($product_id);
        $purchasing_restricted = wc_memberships_is_product_purchasing_restricted($product_id);

        $message = ''; 

        if ($viewing_restricted && $purchasing_restricted) {
            $message = $settings['product_purchasing_restricted_membership_required_message'];
        } elseif ($viewing_restricted) {
            $message = $settings['product_viewing_restricted_membership_required_message'];
        } elseif ($purchasing_restricted) {
            $message = $settings['product_purchasing_restricted_purchase_required_message'];
        }

        echo esc_html($message);
    }
}
