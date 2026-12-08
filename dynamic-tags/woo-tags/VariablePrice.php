<?php

namespace DynamicElementorExtension\WooTags;

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;
use WC_Product;

class VariablePrice extends Tag {

    public function get_name() {
        return 'variable-price-range';
    }

    public function get_title() {
        return __('Variable Price Range', 'hw-ele-woo-dynamic');
    }

    public function get_group() {
        return 'woo-extras';
    }

    public function get_categories() {
        return ['text'];
    }

    protected function register_controls() {
        $this->tag_control(
            'price_output',
            [
                'label' => __('Price Output', 'hw-ele-woo-dynamic'),
                'type' => 'select',
                'default' => 'both',
                'options' => [
                    'min' => __('Minimum Price', 'hw-ele-woo-dynamic'),
                    'max' => __('Maximum Price', 'hw-ele-woo-dynamic'),
                    'both' => __('Price Range', 'hw-ele-woo-dynamic'),
                ],
            ]
        );

        $this->tag_control(
            'separator',
            [
                'label' => __('Price Range Separator', 'hw-ele-woo-dynamic'),
                'type' => 'text',
                'default' => ' - ',
                'condition' => [
                    'price_output' => 'both',
                ],
            ]
        );

        $this->tag_control(
            'hide_if_not_variable',
            [
                'label' => __('Hide if Product not Variable', 'hw-ele-woo-dynamic'),
                'type' => 'switcher',
                'default' => '',
                'label_on' => __('Yes', 'hw-ele-woo-dynamic'),
                'label_off' => __('No', 'hw-ele-woo-dynamic'),
                'return_value' => 'yes',
            ]
        );
    }

    public function render() {
        $product = $this->tag_product();

        if (!$product) {
            return;
        }

        if ($product->is_type('variable')) {
            $min_price = $product->get_variation_price('min', true);
            $max_price = $product->get_variation_price('max', true);
            $price_output = $this->tag_settings('price_output');
            $separator = $this->tag_settings('separator');

            if ('min' === $price_output) {
                echo wp_kses_post(wc_price($min_price));
            } elseif ('max' === $price_output) {
                echo wp_kses_post(wc_price($max_price));
            } else {
                echo wp_kses_post(wc_price($min_price) . $separator . wc_price($max_price));
            }

        } else {
            if ('yes' === $this->tag_settings('hide_if_not_variable')) {
                return;
            }

            echo wp_kses_post($product->get_price_html());
        }
    }
}
