<?php

namespace DynamicElementorExtension\Modules\Conditions;

/** A single Elementor-equivalent rule and its builder-independent WooCommerce/user check. */
final class ThemeRule {
    public const PREFIX = 'dee_theme_';

    public function __construct( public string $key, public string $label, public bool $product ) {}

    public function id(): string {
        return self::PREFIX . $this->key;
    }

    public function uses_role(): bool {
        return 'user_role' === $this->key;
    }

    public static function roles(): array {
        return array_map( 'translate_user_role', wp_roles()->get_names() );
    }

    public function check_user( array $roles = [] ): bool {
        switch ( $this->key ) {
            case 'logged_in':
                return is_user_logged_in();
            case 'logged_out':
                return ! is_user_logged_in();
            case 'user_role':
                return is_user_logged_in() && (bool) array_intersect( wp_get_current_user()->roles, $roles );
            case 'not_have_active_subs':
                if ( ! is_user_logged_in() ) {
                    return true;
                }
                foreach ( wcs_get_users_subscriptions( get_current_user_id() ) as $subscription ) {
                    if ( $subscription->has_status( 'active' ) ) {
                        return false;
                    }
                }
                return true;
        }
        return false;
    }

    public function check_product( ?\WC_Product $product ): bool {
        if ( ! $product ) {
            return false;
        }
        return match ( $this->key ) {
            'product_is_digital', 'is_downloadable_product' => $this->product_or_variation_matches( $product ),
            'is_product_featured'          => $product->is_featured(),
            'is_product_out_of_stock'      => ! $product->is_in_stock(),
            'is_product_on_sale'           => $product->is_on_sale(),
            'is_variable_product'          => $product->is_type( 'variable' ),
            'is_external_product'          => $product->is_type( 'external' ),
            'is_purchased_by_user'         => is_user_logged_in() && wc_customer_bought_product( '', get_current_user_id(), $product->get_id() ),
            'is_individually_sold_product' => $product->is_sold_individually(),
            'is_product_subscription'      => $product->is_type( [ 'subscription', 'variable-subscription' ] ),
            'is_product_bundle'            => $product instanceof \WC_Product_Bundle,
            'product_is_name_your_price'   => 'yes' === $product->get_meta( '_nyp' ),
            default                        => false,
        };
    }

    private function product_or_variation_matches( \WC_Product $product ): bool {
        $matches = 'product_is_digital' === $this->key
            ? static fn( $item ) => $item->is_virtual()
            : static fn( $item ) => $item->is_downloadable();
        if ( $matches( $product ) ) {
            return true;
        }
        if ( $product->is_type( 'variable' ) ) {
            foreach ( $product->get_children() as $id ) {
                $child = wc_get_product( $id );
                if ( $child && $matches( $child ) ) {
                    return true;
                }
            }
        }
        return false;
    }
}
