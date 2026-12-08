<?php

namespace DynamicElementorExtension\Modules\Conditions;

/** Native editor controls for the settings consumed by the shared visibility predicates. */
final class VisibilityControls {
    private static function multi(string $label, array $options, array $default = []): array {
        return ['label' => $label, 'type' => 'multi-select', 'options' => $options, 'default' => $default];
    }

    private static function ids(string $label): array {
        return ['label' => $label, 'type' => 'text', 'default' => '',
            'description' => __('Enter one or more IDs separated by commas.', 'hw-ele-woo-dynamic')];
    }

    public static function for_rule(string $key): array {
        switch ($key) {
            case 'check-url-path':
                return ['value' => ['type' => 'text', 'label' => __('URL fragments, separated by commas', 'hw-ele-woo-dynamic')]];
            case 'wc-product-tab-empty':
                return ['tab_to_check' => ['type' => 'text', 'label' => __('Product tab key', 'hw-ele-woo-dynamic'),
                    'description' => __('Use a WooCommerce tab key such as description, or tm_ followed by a published Tab Manager tab ID.', 'hw-ele-woo-dynamic')]];
            case 'user-registered-date':
                return [
                    'value' => ['type' => 'number', 'label' => __('Elapsed time', 'hw-ele-woo-dynamic'), 'default' => 0],
                    'time_unit' => ['type' => 'select', 'label' => __('Time unit', 'hw-ele-woo-dynamic'), 'default' => 'hours',
                        'options' => ['hours' => __('Hours', 'hw-ele-woo-dynamic'), 'days' => __('Days', 'hw-ele-woo-dynamic'),
                            'months' => __('Months', 'hw-ele-woo-dynamic'), 'years' => __('Years', 'hw-ele-woo-dynamic')]],
                ];
            case 'course-access-type':
                return ['course_access_type' => ['type' => 'select', 'label' => __('Course access type', 'hw-ele-woo-dynamic'), 'default' => 'open',
                    'options' => ['open' => __('Open', 'hw-ele-woo-dynamic'), 'free' => __('Free', 'hw-ele-woo-dynamic'),
                        'paynow' => __('Buy now', 'hw-ele-woo-dynamic'), 'subscribe' => __('Recurring', 'hw-ele-woo-dynamic'),
                        'closed' => __('Closed', 'hw-ele-woo-dynamic')]]];
            case 'woo-subscriptions-active-subscription':
                return ['subscription_statuses' => self::multi(__('Subscription statuses', 'hw-ele-woo-dynamic'), wcs_get_subscription_statuses(), ['wc-active'])];
            case 'wc-access-memberships':
                $plans = ['any_membership' => __('Any membership', 'hw-ele-woo-dynamic')];
                foreach (wc_memberships_get_membership_plans(['post_status' => 'publish']) as $plan) {
                    $plans[$plan->get_slug()] = $plan->get_name();
                }
                return [
                    'selected_memberships' => self::multi(__('Membership plans (all selected)', 'hw-ele-woo-dynamic'), $plans),
                    'dee_wc_include_free_trial' => ['type' => 'select', 'label' => __('Include Free Trial memberships', 'hw-ele-woo-dynamic'),
                        'options' => ['no' => __('No', 'hw-ele-woo-dynamic'), 'yes' => __('Yes', 'hw-ele-woo-dynamic')], 'default' => 'no'],
                ];
            case 'mp-access-memberships':
                return ['selected_memberships' => self::ids(__('MemberPress membership IDs', 'hw-ele-woo-dynamic'))];
            case 'wc-purchased-products':
                return ['selected_products' => self::ids(__('Product IDs', 'hw-ele-woo-dynamic'))];
            case 'wc-selected-subscriptions-active':
                return ['selected_subscription_products' => self::ids(__('Subscription product IDs', 'hw-ele-woo-dynamic'))];
            case 'ld-selected-lessons-completed':
                return ['selected_lessons' => self::ids(__('Lesson IDs', 'hw-ele-woo-dynamic'))];
            case 'ld-selected-quizzes-completed':
                return ['selected_quizzes' => self::ids(__('Quiz IDs', 'hw-ele-woo-dynamic'))];
            case 'course-part-of-specific-groups':
                return [
                    'selected_groups' => self::ids(__('Group IDs', 'hw-ele-woo-dynamic')),
                    'course_name_contain' => ['type' => 'text', 'label' => __('Or group name contains', 'hw-ele-woo-dynamic')],
                ];
        }
        return [];
    }

    public static function sanitize(string $rule, array $settings): array {
        $clean = [];
        foreach ($settings as $key => $value) {
            switch ($key) {
                case 'selected_products':
                case 'selected_subscription_products':
                case 'selected_groups':
                case 'selected_lessons':
                case 'selected_quizzes':
                case 'selected_memberships':
                case 'subscription_statuses':
                    $list = is_array($value) ? $value : (is_string($value) || is_int($value) ? explode(',', (string) $value) : []);
                    $slugs = 'subscription_statuses' === $key || ('selected_memberships' === $key && 'wc-access-memberships' === $rule);
                    $items = [];
                    foreach ($list as $item) {
                        if (!is_string($item) && !is_int($item)) {
                            continue;
                        }
                        $item = trim((string) $item);
                        if ($slugs && '' !== $item && $item === sanitize_title($item)) {
                            $items[] = $item;
                        } elseif (!$slugs && ctype_digit($item) && (int) $item > 0) {
                            $items[] = (int) $item;
                        }
                    }
                    $clean[$key] = array_values(array_unique($items));
                    break;
                case 'dee_wc_include_free_trial':
                    $clean[$key] = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                    break;
                case 'value':
                    $clean[$key] = 'user-registered-date' === $rule
                        ? (is_numeric($value) ? max(0, (int) $value) : 0)
                        : (is_string($value) ? sanitize_text_field($value) : '');
                    break;
                case 'time_unit':
                case 'course_access_type':
                case 'tab_to_check':
                    $clean[$key] = is_string($value) ? sanitize_key($value) : '';
                    break;
                case 'course_name_contain':
                    $clean[$key] = is_string($value) ? sanitize_text_field($value) : '';
                    break;
            }
        }
        return $clean;
    }
}
