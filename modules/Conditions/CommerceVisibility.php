<?php

namespace DynamicElementorExtension\Modules\Conditions;

/** Predicates shared by the JetEngine and CrocoBuilder visibility integrations. */
final class CommerceVisibility {
    public static function current_membership_expired(array $args, ?\WP_Post $post): bool {
        if (!$post || 'wc_user_membership' !== $post->post_type) {
            return false;
        }

        $user_id = get_current_user_id();
        if (!$user_id) {
            return false; // Exit if no user is logged in
        }

        $user_membership_id = $post->ID;
        $membership = wc_memberships_get_user_membership($user_membership_id);

        if (!$membership || $membership->get_user_id() !== $user_id) {
            return false;
        }

        $type = isset($args['type']) ? $args['type'] : 'show';
        $expired = 'expired' === $membership->get_status();

        return ('hide' === $type) ? !$expired : $expired;
    }

    public static function mp_access_memberships(array $args): bool {
        $user_id = get_current_user_id();
        if ( !$user_id ) {
            return false;
        }

        $selected_memberships = isset( $args['condition_settings']['selected_memberships'] )
                                ? $args['condition_settings']['selected_memberships']
                                : array();

        $user = new \MeprUser($user_id);
        $user_memberships = $user->active_product_subscriptions();

        if ( empty( $user_memberships ) ) {
            return false;
        }

        $user_membership_ids = array_map('strval', $user_memberships);

        $has_membership = false;
        foreach ( $selected_memberships as $selected_membership ) {
            if ( in_array( $selected_membership, $user_membership_ids ) ) {
                $has_membership = true;
                break;
            }
        }

        $type = isset( $args['type'] ) ? $args['type'] : 'show';
        return ( 'hide' === $type ) ? !$has_membership : $has_membership;
    }

    private static function get_tab_content( $selected_tab, $product_id ) {
        if ( ! $product_id ) {
            return '';
        }

        // A tab template can itself contain an element with this same condition.
        static $rendering = [];
        $key = $product_id . ':' . $selected_tab;
        $current_product = wc_get_product($product_id);
        if (!$current_product || isset($rendering[$key])) {
            return '';
        }
        $rendering[$key] = true;
        $old_post = $GLOBALS['post'] ?? null;
        $old_product = $GLOBALS['product'] ?? null;
        $level = ob_get_level();
        try {
            $GLOBALS['post'] = get_post($product_id);
            $GLOBALS['product'] = $current_product;
            $tabs = apply_filters('woocommerce_product_tabs', []);
            if (!is_array($tabs)) {
                return '';
            }
            if (str_starts_with($selected_tab, 'tm_')) {
                return self::tab_manager_content(substr($selected_tab, 3), $tabs);
            }
            $callback = $tabs[$selected_tab]['callback'] ?? null;
            if (!is_callable($callback)) {
                return '';
            }
            ob_start();
            $callback($selected_tab, $tabs[$selected_tab]);
            return (string) ob_get_clean();
        } finally {
            while (ob_get_level() > $level) {
                ob_end_clean();
            }
            $GLOBALS['post'] = $old_post;
            $GLOBALS['product'] = $old_product;
            unset($rendering[$key]);
        }
    }

    private static function tab_manager_content(string $stored_id, array $visible_tabs): string {
        if (!ctype_digit($stored_id) || (int) $stored_id < 1 || !function_exists('wc_tab_manager')) {
            return '';
        }
        $id = (int) apply_filters('wc_tab_manager_tab_id', (int) $stored_id);
        if ($id < 1) {
            return '';
        }
        foreach ($visible_tabs as $tab) {
            $visible_id = $tab['id'] ?? null;
            if ($visible_id !== $id && $visible_id !== (string) $id) {
                continue;
            }
            // Tab Manager intentionally gives product tabs a password to protect the standalone post.
            // Its filtered WooCommerce tab list controls whether this product displays the content.
            $post = get_post($id);
            return $post && 'wc_product_tab' === $post->post_type && 'publish' === $post->post_status
                ? (string) $post->post_content : '';
        }
        return '';
    }

    public static function product_tab_empty(array $args, ?\WP_Post $post): bool {
        if (!$post) {
            return false;
        }

        $product_id = $post->ID;
        if ( ! $product_id ) {
            return false;
        }

        $tab_id = $args['condition_settings']['tab_to_check'] ?? '';
        if ( empty( $tab_id ) ) {
            return false;
        }

        $tab_content = self::get_tab_content( $tab_id, $product_id );
        $has_content = '' !== trim( $tab_content );

        $type = $args['type'] ?? 'show';
        return ( 'hide' === $type ) ? ! $has_content : $has_content;
    }

    public static function user_membership_access_can_view(array $args, ?\WP_Post $post): bool {
        if (!$post) {
            return false;
        }

        $user_id = get_current_user_id();
        $post_id = $post->ID;
        $post_type = get_post_type($post_id);

        if (!$user_id || !$post_id) {
            return false;
        }

        $can_view = wc_memberships_user_can( $user_id, 'view', array( $post_type => $post_id ) );

        $type = isset( $args['type'] ) ? $args['type'] : 'show';
        return ( 'hide' === $type ) ? !$can_view : $can_view;
    }

    public static function wc_access_memberships(array $args): bool {
        $user_id = get_current_user_id();
        if ( !$user_id ) {
            return false;
        }

        $selected_memberships = isset( $args['condition_settings']['selected_memberships'] )
                                ? $args['condition_settings']['selected_memberships']
                                : array();

        $statuses = array( 'active' );
        if ( filter_var( $args['condition_settings']['dee_wc_include_free_trial'] ?? false, FILTER_VALIDATE_BOOLEAN ) ) {
            $statuses[] = 'free_trial';
        }
        $user_memberships = wc_memberships_get_user_memberships( $user_id, array( 'status' => $statuses ) );

        $has_membership = true;
        foreach ( $selected_memberships as $selected_membership ) {
            $has_this_membership = false;

            if ( $selected_membership == 'any_membership' ) {
                $has_this_membership = !empty( $user_memberships );
            } else {
                foreach ( $user_memberships as $membership ) {
                    $plan = $membership->get_plan();
                    if ( $plan && $plan->get_slug() === (string) $selected_membership ) {
                        $has_this_membership = true;
                        break;
                    }
                }
            }

            $has_membership = $has_membership && $has_this_membership;
        }

        $type = isset( $args['type'] ) ? $args['type'] : 'show';
        return ( 'hide' === $type ) ? !$has_membership : $has_membership;
    }

    public static function wc_product_reviewed(array $args, ?\WP_Post $post): bool {
        if (!$post) {
            return false;
        }

        $user_id = get_current_user_id();
        $product_id = $post->ID;

        if (!$user_id || !$product_id) {
            return false;
        }

        $comments = get_comments(array(
            'user_id' => $user_id,
            'post_id' => $product_id,
            'type'    => 'review', // Only fetch review-type comments
            'status'  => 'approve', // Only consider approved reviews
            'count'   => true // Count the reviews instead of fetching all details
        ));

        $has_reviewed = $comments > 0;

        $type = isset($args['type']) ? $args['type'] : 'show';
        return ('hide' === $type) ? !$has_reviewed : $has_reviewed;
    }

    public static function wc_purchased_products(array $args): bool {
        $user_id = get_current_user_id();

        if (!$user_id) {
            return false;
        }

        $selected = isset($args['condition_settings']['selected_products']) ? (array) $args['condition_settings']['selected_products'] : [];
        $selected = array_filter(array_map('absint', $selected));

        if (empty($selected)) {
            return false;
        }

        $has_purchased = false;

        foreach ($selected as $product_id) {
            if (wc_customer_bought_product('', $user_id, $product_id)) {
                $has_purchased = true;
                break;
            }
        }

        $type = isset($args['type']) ? $args['type'] : 'show';

        return ('hide' === $type) ? !$has_purchased : $has_purchased;
    }

    public static function wc_selected_subscriptions_active(array $args): bool {
        $user_id = get_current_user_id();

        if (!$user_id || !function_exists('wcs_get_users_subscriptions')) {
            return false;
        }

        $selected = isset($args['condition_settings']['selected_subscription_products']) ? (array) $args['condition_settings']['selected_subscription_products'] : [];
        $selected = array_filter(array_map('absint', $selected));

        if (empty($selected)) {
            return false;
        }

        $subscriptions = wcs_get_users_subscriptions($user_id);
        $has_active = false;

        foreach ($subscriptions as $subscription) {
            $status = $subscription->get_status();

            if (!in_array($status, ['active', 'pending-cancel'], true)) {
                continue;
            }

            foreach ($subscription->get_items() as $item) {
                $product_id = $item->get_product_id();

                if (in_array($product_id, $selected, true)) {
                    $has_active = true;
                    break 2;
                }
            }
        }

        $type = isset($args['type']) ? $args['type'] : 'show';

        return ('hide' === $type) ? !$has_active : $has_active;
    }

    public static function woo_subscriptions_active(array $args): bool {
        $user_id = get_current_user_id();

        if (!$user_id || !function_exists('wcs_get_users_subscriptions')) {
            return false;
        }

        $subscriptions = wcs_get_users_subscriptions($user_id);
        $selected_statuses = isset($args['condition_settings']['subscription_statuses'])
            ? $args['condition_settings']['subscription_statuses']
            : ['wc-active'];

        foreach ($subscriptions as $subscription) {
            if (in_array('wc-' . $subscription->get_status(), $selected_statuses)) {
                return ('hide' === $args['type']) ? false : true;
            }
        }

        return ('hide' === $args['type']) ? true : false;
    }
}
