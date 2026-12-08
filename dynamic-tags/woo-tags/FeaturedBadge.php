<?php

namespace DynamicElementorExtension\WooTags;

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;
use WC_Product;

class FeaturedBadge extends Tag {

    public function get_name() {
        return 'featured-badge';
    }

    public function get_title() {
        return esc_html__('Featured Badge', 'hw-ele-woo-dynamic');
    }

    public function get_group() {
        return 'woo-extras';
    }

    public function get_categories() {
        return ['text'];
    }

    protected function register_controls() {
        $this->tag_control(
            'enable_custom_text',
            [
                'label' => esc_html__('Enable Custom Text', 'hw-ele-woo-dynamic'),
                'type' => 'switcher',
                'label_on' => esc_html__('Yes', 'hw-ele-woo-dynamic'),
                'label_off' => esc_html__('No', 'hw-ele-woo-dynamic'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->tag_control(
            'custom_text',
            [
                'label' => esc_html__('Custom Text for Featured Product', 'hw-ele-woo-dynamic'),
                'type' => 'text',
                'default' => esc_html__('Featured', 'hw-ele-woo-dynamic'),
                'condition' => [
                    'enable_custom_text' => 'yes',
                ],
            ]
        );
    }

    public function render() {
        $settings = $this->tag_settings();
        $product = $this->tag_product();

        if (!$product || !$product->is_featured()) {
            return;
        }

        $text = $settings['enable_custom_text'] === 'yes' && !empty($settings['custom_text']) ? $settings['custom_text'] : __('Featured', 'woocommerce');

        echo wp_kses_post($text);
    }
}
