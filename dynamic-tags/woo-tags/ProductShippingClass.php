<?php

namespace DynamicElementorExtension\WooTags;

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;
use WC_Product;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Dynamic tag: Product Shipping Class
 *
 * Returns the product’s shipping class information: name, slug, or description.
 * If no class is set, outputs nothing, so Elementor fallback can apply.
 */
class ProductShippingClass extends Tag {

    public function get_name(): string {
        return 'product-shipping-class';
    }

    public function get_title(): string {
        return __( 'Product Shipping Class', 'hw-ele-woo-dynamic' );
    }

    public function get_group(): string {
        return 'woo-extras';
    }

    public function get_categories(): array {
        return [ 'text' ];
    }

    protected function register_controls(): void {
        $this->tag_control(
            'return_value',
            [
                'label'   => __( 'Return Value', 'hw-ele-woo-dynamic' ),
                'type'    => 'select',
                'options' => [
                    'name'        => __( 'Name', 'hw-ele-woo-dynamic' ),
                    'slug'        => __( 'Slug', 'hw-ele-woo-dynamic' ),
                    'description' => __( 'Description', 'hw-ele-woo-dynamic' ),
                ],
                'default' => 'name',
            ]
        );
    }

    public function render(): void {
        $product = $this->tag_product();
        if ( ! $product instanceof WC_Product ) {
            return;
        }

        $shipping_class_id = $product->get_shipping_class_id();
        if ( ! $shipping_class_id ) {
            return;
        }

        $term = get_term( $shipping_class_id, 'product_shipping_class' );
        if ( ! $term || is_wp_error( $term ) ) {
            return;
        }

        $return_value = $this->tag_display_settings( 'return_value' );
        $value = '';

        switch ( $return_value ) {
            case 'slug':
                $value = $term->slug;
                break;
            case 'description':
                $value = $term->description;
                break;
            case 'name':
            default:
                $value = $term->name;
                break;
        }

        if ( '' !== trim( $value ) ) {
            echo esc_html( $value );
        }
        
    }
}
