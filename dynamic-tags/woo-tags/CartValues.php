<?php

namespace DynamicElementorExtension\WooTags;

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;
use WC_Cart;

class CartValues extends Tag {

    public function get_name() {
        return 'cart-values';
    }

    public function get_title() {
        return esc_html__('Cart Values', 'hw-ele-woo-dynamic');
    }

    public function get_group() {
        return 'woo-extras';
    }

    public function get_categories() {
        return ['text'];
    }

    protected function register_controls() {

        $this->tag_control(
            'cart_value_type',
            [
                'label' => esc_html__('Cart Value', 'hw-ele-woo-dynamic'),
                'type' => 'select',
                'options' => [
                    'return_items' => esc_html__('Return items', 'hw-ele-woo-dynamic'),
                    'cart_total' => esc_html__('Cart total', 'hw-ele-woo-dynamic'),
                    'items_count' => esc_html__('Items count', 'hw-ele-woo-dynamic'),
                ],
                'default' => 'cart_total',
            ]
        );

        $this->tag_control(
            'delimiter',
            [
                'label' => esc_html__('Delimiter', 'hw-ele-woo-dynamic'),
                'type' => 'text',
                'default' => ', ',
                'condition' => [
                    'cart_value_type' => 'return_items',
                ],
            ]
        );

        $this->tag_control(
            'show_price_symbol',
            [
                'label' => esc_html__('Show Price Symbol', 'hw-ele-woo-dynamic'),
                'type' => 'switcher',
                'label_on' => esc_html__('Yes', 'hw-ele-woo-dynamic'),
                'label_off' => esc_html__('No', 'hw-ele-woo-dynamic'),
                'return_value' => 'yes',
                'default' => 'no',
                'condition' => [
                    'cart_value_type' => 'cart_total',
                ],
            ]
        );

        $this->tag_control(
            'include_tax',
            [
                'label' => esc_html__('Include Tax', 'hw-ele-woo-dynamic'),
                'type' => 'switcher',
                'label_on' => esc_html__('Yes', 'hw-ele-woo-dynamic'),
                'label_off' => esc_html__('No', 'hw-ele-woo-dynamic'),
                'return_value' => 'yes',
                'default' => 'no',
                'condition' => [
                    'cart_value_type' => 'cart_total',
                ],
            ]
        );

        $this->tag_control(
            'hide_if_cart_empty',
            [
                'label' => esc_html__('Hide if Cart Empty', 'hw-ele-woo-dynamic'),
                'type' => 'switcher',
                'label_on' => esc_html__('Yes', 'hw-ele-woo-dynamic'),
                'label_off' => esc_html__('No', 'hw-ele-woo-dynamic'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );
    }

    public function render() {
        if ( ! function_exists( 'WC' ) ) {
            return;
        }

        if ( null === WC()->cart ) {
            wc_load_cart();
        }

        $settings = $this->tag_settings();
        $cart = WC()->cart;

        $refresh_data = wp_json_encode([
            'cart_value_type'    => $settings['cart_value_type'],
            'delimiter'          => $settings['delimiter'] ?? ', ',
            'show_price_symbol'  => $settings['show_price_symbol'] ?? 'no',
            'include_tax'        => $settings['include_tax'] ?? 'no',
            'hide_if_cart_empty' => $settings['hide_if_cart_empty'] ?? 'no',
        ], JSON_HEX_AMP);

        if (!$this->is_token()) {
            echo '<span class="hw-cart-dynamic" data-tag="cart-values" data-settings="' . esc_attr($refresh_data) . '">';
        }

        if ( ! ('yes' === $settings['hide_if_cart_empty'] && $cart->is_empty()) ) {
            $cart_value_type = $settings['cart_value_type'];

            switch ($cart_value_type) {
                case 'return_items':
                    $this->render_cart_items($settings['delimiter']);
                    break;
                case 'cart_total':
                    $this->render_cart_total();
                    break;
                case 'items_count':
                    $this->render_items_count();
                    break;
            }
        }

        if (!$this->is_token()) {
            echo '</span>';
        }
    }

    private function render_cart_items($delimiter) {
        $items = WC()->cart->get_cart();
        $item_names = [];

        foreach ($items as $item => $values) {
            $item_names[] = esc_html($values['data']->get_name());
        }

        echo esc_html(implode($delimiter, $item_names));
    }

    private function render_cart_total() {
        $cart = WC()->cart;
        
        $include_tax = 'yes' === $this->tag_settings('include_tax');
        $cart_contents_total = $include_tax ? $cart->get_cart_contents_total() + $cart->get_cart_contents_tax() : $cart->get_cart_contents_total();
        
        $show_price_symbol = $this->tag_settings('show_price_symbol');
    
        if ('yes' === $show_price_symbol) {
            echo wp_kses_post(wc_price($cart_contents_total));
        } else {
            echo esc_html(number_format($cart_contents_total, wc_get_price_decimals(), wc_get_price_decimal_separator(), wc_get_price_thousand_separator()));
        }
    }

    private function render_items_count() {
        echo intval(WC()->cart->get_cart_contents_count());
    }
    
}
