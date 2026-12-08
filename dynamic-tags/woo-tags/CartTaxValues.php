<?php

namespace DynamicElementorExtension\WooTags;

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;
use WC_Cart;

class CartTaxValues extends Tag {

    public function get_name() {
        return 'cart-tax-values';
    }

    public function get_title() {
        return esc_html__('Cart Tax Values', 'hw-ele-woo-dynamic');
    }

    public function get_group() {
        return 'woo-extras';
    }

    public function get_categories() {
        return ['text'];
    }

    protected function register_controls() {
        $this->tag_control(
            'show_price_symbol',
            [
                'label' => esc_html__('Show Price Symbol', 'hw-ele-woo-dynamic'),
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

        $refresh_data = wp_json_encode([
            'show_price_symbol' => $settings['show_price_symbol'] ?? 'no',
        ]);

        if (!$this->is_token()) {
            echo '<span class="hw-cart-dynamic" data-tag="cart-tax-values" data-settings="' . esc_attr($refresh_data) . '">';
        }

        $cart = WC()->cart;
        $cart_tax_total = floatval($cart->get_taxes_total());

        $show_price_symbol = $settings['show_price_symbol'];

        if ( 'yes' === $show_price_symbol ) {
            echo wp_kses_post( wc_price( $cart_tax_total ) );
        } else {
            echo wp_kses_post( number_format( $cart_tax_total, wc_get_price_decimals(), wc_get_price_decimal_separator(), wc_get_price_thousand_separator() ) );
        }

        if (!$this->is_token()) {
            echo '</span>';
        }
    }
}
