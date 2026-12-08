<?php
namespace DynamicElementorExtension\Modules\Tags;

/** Opt in only tags whose links, lists, tables, money, or content have a meaningful HTML representation. */
final class FormattedToken {
    public const TAGS = [
        'global_tags_global_post_content', 'global_advanced_product_category', 'global_free_shipping_amount',
        'woo_extras_advanced-price', 'woo_extras_variable-price-range', 'woo_extras_product_attributes',
        'woo_extras_product_description', 'woo_extras_product-tabs', 'woo_extras_taxonomy-acf-meta',
        'woo_extras_stock_quantity_extra', 'cart_value_cart_values', 'cart_value_cart_tax_values',
        'customer_specific_purchased_products', 'customer_specific_last_order', 'customer_specific_total_spent',
        'customer_specific_orders_hpos_order_id', 'customer_specific_orders_hpos_order_items_list',
        'customer_specific_orders_hpos_order_total', 'woo_membership_active_membership',
        'woo_membership_active_membership_data', 'woo_membership_current_membership_data',
        'woo_subscriptions_active_subscription', 'ld_extras_courses_course-content',
        'ld_extras_courses_course-materials', 'ld_extras_courses_course-prerequisites-list', 'ld_extras_courses_course-groups',
    ];
    public const CART_TAGS = [
        'cart_value_cart_values' => 'cart-values',
        'cart_value_cart_tax_values' => 'cart-tax-values',
        'global_free_shipping_amount' => 'free-shipping-amount',
    ];

    public static function sanitize_html( string $value ): string {
        // A saved setting, product description or post body cannot grant HTML trust.
        // Keep only passive formatting. The refresh attributes below are owned by this renderer.
        $allowed = [
            'a' => [ 'href' => true, 'title' => true ], 'time' => [ 'datetime' => true, 'title' => true ],
            'img' => [ 'src' => true, 'alt' => true, 'width' => true, 'height' => true ],
            'th' => [ 'scope' => true ], 'details' => [], 'summary' => [],
        ];
        foreach ( [ 'p', 'div', 'span', 'strong', 'b', 'em', 'i', 'br', 'bdi', 'del', 'ins', 'ul', 'ol', 'li',
            'table', 'thead', 'tbody', 'tr', 'td', 'dl', 'dt', 'dd', 'blockquote', 'h2', 'h3', 'h4' ] as $tag ) {
            $allowed[ $tag ] = [ 'class' => true ];
        }
        $allowed['del']['aria-hidden'] = true;
        $allowed['ins']['aria-hidden'] = true;
        return wp_kses( $value, $allowed, [ 'https', 'http', 'mailto', 'tel' ] );
    }

    public static function render( string $key, string $value, array $settings ): string {
        $html = self::sanitize_html( $value );
        if ( ! isset( self::CART_TAGS[ $key ] ) || ( 'global_free_shipping_amount' === $key && 'yes' !== ( $settings['advanced_mode'] ?? '' ) ) ) {
            return $html;
        }
        $settings['_dee_formatted'] = 'yes';
        return sprintf( '<span class="hw-cart-dynamic" data-tag="%s" data-settings="%s">%s</span>',
            esc_attr( self::CART_TAGS[ $key ] ), esc_attr( wp_json_encode( $settings, JSON_HEX_AMP ) ), $html );
    }
}
