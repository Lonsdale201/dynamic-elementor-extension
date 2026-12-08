<?php
namespace DynamicElementorExtension\Modules\Tags;

/** Resolve only typed objects from the active CrocoBuilder context, never a document-supplied user/order ID. */
final class TokenContext {
    public static function prepare( string $key, string $section, array $context ): ?array {
        if ( 'cart_value' === $section ) {
            return WC()->cart ? [] : null;
        }
        if ( in_array( $section, [ 'customer_specific', 'ld_extras_global', 'woo_subscriptions' ], true ) || 'global_free_shipping_amount' === $key
            || ( 'woo_membership' === $section && ! in_array( $key, [ 'woo_membership_current_membership_data', 'woo_membership_restricted_products_view' ], true ) ) ) {
            return [];
        }
        $item = $context['collection']['item'] ?? $context['object'] ?? $context['order'] ?? $context['product'] ?? null;
        if ( null === $item && in_array( $key, [ 'global_advanced_product_category', 'woo_extras_taxonomy-acf-meta' ], true ) ) {
            $item = $context['term'] ?? null;
        }
        $item ??= $context['post'] ?? $context['term'] ?? $context['user'] ?? null;
        $post = $item instanceof \WP_Post ? $item : null;
        if ( $item instanceof \WC_Product ) {
            $post = get_post( $item->get_id() );
        }
        $scope = [ 'object' => $item ];
        if ( 'customer_specific_orders_hpos' === $section ) {
            $order = $item instanceof \WC_Order ? $item : null;
            if ( ! $order && $post && 'shop_order' === $post->post_type ) {
                $order = wc_get_order( $post->ID );
            }
            if ( ! $order || ( ! current_user_can( 'edit_shop_orders' ) &&
                ( ! get_current_user_id() || (int) $order->get_customer_id() !== get_current_user_id() ) ) ) {
                return null;
            }
            return [ 'order' => $order ];
        }
        if ( 'woo_membership_current_membership_data' === $key ) {
            if ( ! $post || 'wc_user_membership' !== $post->post_type || ! get_current_user_id() ) {
                return null;
            }
            return [ 'post' => $post ];
        }
        if ( 'woo_membership_restricted_products_view' === $key ) {
            return $post && 'product' === $post->post_type && is_post_publicly_viewable( $post )
                ? [ 'post' => $post ] : null;
        }
        if ( $post && self::readable( $post ) ) {
            $scope['post'] = $post;
        } elseif ( $post ) {
            $scope['object'] = null;
        }
        if ( 'woo_extras' === $section && 'woo_extras_taxonomy-acf-meta' !== $key ) {
            if ( ! isset( $scope['post'] ) || ! in_array( $post->post_type, [ 'product', 'product_variation' ], true ) ) {
                return null;
            }
            $scope['product'] = wc_get_product( $post->ID );
            if ( ! $scope['product'] ) {
                return null;
            }
        }
        if ( 'ld_extras_courses' === $section && ( ! isset( $scope['post'] ) || 'sfwd-courses' !== $post->post_type ) ) {
            return null;
        }
        if ( 'global_tags_global_post_content' === $key && ! isset( $scope['post'] ) ) {
            return null;
        }
        if ( isset( $scope['post'] ) && in_array( $key, [ 'global_tags_global_post_content', 'ld_extras_courses_course-content',
            'ld_extras_courses_course-materials' ], true ) && function_exists( 'sfwd_lms_has_access' )
            && in_array( $post->post_type, [ 'sfwd-courses', 'sfwd-lessons', 'sfwd-topic', 'sfwd-quiz' ], true )
            && ! sfwd_lms_has_access( $post->ID, get_current_user_id() ) ) {
            return null;
        }
        return $scope;
    }

    public static function readable( ?\WP_Post $post ): bool {
        if ( ! $post ) {
            return false;
        }
        if ( 'product_variation' === $post->post_type ) {
            $variation = wc_get_product( $post->ID );
            $parent = $post->post_parent ? get_post( $post->post_parent ) : null;
            return $parent && 'product' === $parent->post_type && self::readable( $parent )
                && ! post_password_required( $post ) && $variation instanceof \WC_Product_Variation && $variation->variation_is_visible();
        }
        if ( post_password_required( $post ) || ( ! is_post_publicly_viewable( $post ) && ! current_user_can( 'read_post', $post->ID ) ) ) {
            return false;
        }
        if ( function_exists( 'wc_memberships_user_can' ) ) {
            if ( in_array( $post->post_type, [ 'product', 'product_variation' ], true ) ) {
                return ! wc_memberships_is_product_viewing_restricted( $post->ID )
                    || wc_memberships_user_can( get_current_user_id(), 'view', [ 'product' => $post->ID ] );
            }
            return ! wc_memberships_is_post_content_restricted( $post->ID )
                || wc_memberships_user_can( get_current_user_id(), 'view', [ 'post' => $post->ID ] );
        }
        return true;
    }
}
