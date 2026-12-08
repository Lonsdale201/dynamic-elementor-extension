<?php

namespace DynamicElementorExtension\Modules\Conditions;

use Crocoblocks\Conditions\Registry;
use Crocoblocks\Theme_Builder\Conditions\Manager;
use DynamicElementorExtension\Modules\Helpers\Dependencies;

/** Register the same product and current-user predicates on both CrocoBuilder surfaces. */
final class ThemeRules {
    private static function rules(): array {
        $users = [
            'logged_in'  => __( 'Logged In', 'hw-ele-woo-dynamic' ),
            'logged_out' => __( 'Logged Out', 'hw-ele-woo-dynamic' ),
            'user_role'  => __( 'Current user role', 'hw-ele-woo-dynamic' ),
        ];
        if ( Dependencies::is_subscriptions_active() ) {
            $users['not_have_active_subs'] = __( 'Current user has no active subscriptions', 'hw-ele-woo-dynamic' );
        }
        $products = [];
        if ( Dependencies::is_woocommerce_active() ) {
            $products = [
                'product_is_digital'             => __( 'Is Product Virtual', 'hw-ele-woo-dynamic' ),
                'is_downloadable_product'        => __( 'Is Product Downloadable', 'hw-ele-woo-dynamic' ),
                'is_product_featured'            => __( 'Is Product Featured', 'hw-ele-woo-dynamic' ),
                'is_product_out_of_stock'        => __( 'Is Product Out Of Stock', 'hw-ele-woo-dynamic' ),
                'is_product_on_sale'             => __( 'Is Product On Sale', 'hw-ele-woo-dynamic' ),
                'is_variable_product'            => __( 'Is Product Variable', 'hw-ele-woo-dynamic' ),
                'is_external_product'            => __( 'Is Product External', 'hw-ele-woo-dynamic' ),
                'is_purchased_by_user'           => __( 'Is Purchased By User', 'hw-ele-woo-dynamic' ),
                'is_individually_sold_product'   => __( 'Is Product Individually Sold', 'hw-ele-woo-dynamic' ),
            ];
            if ( class_exists( 'WC_Subscriptions' ) ) {
                $products['is_product_subscription'] = __( 'Is Product Subscription', 'hw-ele-woo-dynamic' );
            }
            if ( Dependencies::is_product_bundles_active() ) {
                $products['is_product_bundle'] = __( 'Is Product Bundle', 'hw-ele-woo-dynamic' );
            }
            if ( Dependencies::is_name_your_price_active() ) {
                $products['product_is_name_your_price'] = __( 'Is Name Your Price', 'hw-ele-woo-dynamic' );
            }
        }
        $rules = [];
        foreach ( $users + $products as $key => $label ) {
            $rules[] = new ThemeRule( $key, $label, isset( $products[ $key ] ) );
        }
        return $rules;
    }

    public static function register_elements( Registry $registry ): void {
        foreach ( self::rules() as $rule ) {
            $registry->register( new ThemeElementCondition( $rule ) );
        }
    }

    public static function register_templates( Manager $manager ): void {
        foreach ( self::rules() as $rule ) {
            $definition = new ThemePlacementCondition( $rule );
            $manager->add_condition( $definition->get_id(), $definition );
        }
    }

    /** Refuse an unavailable saved exclusion before the Theme Builder combines include/exclude rows. */
    public static function availability( ?bool $available, array $row, Manager $manager ): ?bool {
        $id = $row['subGroup'] ?? null;
        if ( false === $available || ! is_string( $id ) || ! str_starts_with( $id, ThemeRule::PREFIX ) ) {
            return $available;
        }
        if ( ! self::valid_row_shape( $row ) ) {
            return false;
        }
        $rule = $manager->get_condition( $id );
        return $rule instanceof ThemePlacementCondition && $rule->get_group() === ( $row['group'] ?? null )
            && $rule->accepts_value( $row['subGroupValue'] ?? '' );
    }

    /** CrocoBuilder supplies the current owner's stored rows on edits and an empty baseline on creation. */
    public static function validate( ?\WP_Error $error, array $items, array $baseline, Manager $manager ): ?\WP_Error {
        if ( $error ) {
            return $error;
        }
        $baseline = count( $baseline ) <= 50 ? $baseline : [];
        foreach ( $items as $row ) {
            $id = $row['subGroup'] ?? null;
            if ( ! is_string( $id ) || ! str_starts_with( $id, ThemeRule::PREFIX ) ) {
                continue;
            }
            if ( self::valid_row_shape( $row ) ) {
                if ( true === $manager->get_condition_availability( $row ) ) {
                    continue;
                }
                // Workspace serialization can reorder fields. Values, types and selection order must match.
                ksort( $row, SORT_STRING );
                foreach ( $baseline as $index => $stored ) {
                    if ( ! is_array( $stored ) ) {
                        continue;
                    }
                    ksort( $stored, SORT_STRING );
                    if ( $row === $stored ) {
                        unset( $baseline[ $index ] );
                        continue 2;
                    }
                }
            }
            return new \WP_Error( 'theme_builder_conditions_invalid', __( 'Invalid Dynamic Elements template condition.', 'hw-ele-woo-dynamic' ), [ 'status' => 400 ] );
        }
        return null;
    }

    private static function valid_row_shape( array $row ): bool {
        $fields = [ 'id', 'include', 'group', 'subGroup', 'subGroupValue', 'subGroupArg', 'subGroupValueVerbose', 'priority' ];
        if ( array_diff_key( $row, array_flip( $fields ) ) || ! in_array( $row['include'] ?? null, [ true, false, 'true', 'false' ], true )
            || ( array_key_exists( 'subGroupArg', $row ) && '' !== $row['subGroupArg'] )
            || ( array_key_exists( 'priority', $row ) && ! is_int( $row['priority'] ) ) ) {
            return false;
        }
        foreach ( [ 'id', 'group', 'subGroup' ] as $key ) {
            if ( array_key_exists( $key, $row ) && ( ! is_string( $row[ $key ] ) || strlen( $row[ $key ] ) > 191 ) ) {
                return false;
            }
        }
        $value = array_key_exists( 'subGroupValue', $row ) ? $row['subGroupValue'] : '';
        $values = is_array( $value ) ? $value : [ $value ];
        $labels = array_key_exists( 'subGroupValueVerbose', $row ) ? $row['subGroupValueVerbose'] : [];
        foreach ( [ $values, $labels ] as $list ) {
            if ( ! is_array( $list ) || count( $list ) > 50 || array_values( $list ) !== $list ) {
                return false;
            }
            foreach ( $list as $item ) {
                if ( ! is_string( $item ) || strlen( $item ) > 2048 ) {
                    return false;
                }
            }
        }
        return true;
    }
}
