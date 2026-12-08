<?php

namespace DynamicElementorExtension\Modules\Conditions;

use DynamicElementorExtension\Modules\Helpers\Dependencies;

final class VisibilityRules {
    public static function register_elements(\Crocoblocks\Conditions\Registry $registry): void {
        $registry->register(new VisibilityCondition('check-url-path', __('Check URL Path', 'hw-ele-woo-dynamic'), 'General', [GeneralVisibility::class, 'check_url_path']));
        $registry->register(new VisibilityCondition('is-front-page', __('Is Front Page', 'hw-ele-woo-dynamic'), 'General', [GeneralVisibility::class, 'is_front_page'], true));
        $registry->register(new VisibilityCondition('user-registered-date', __('User Registration Time Elapsed', 'hw-ele-woo-dynamic'), 'General', [GeneralVisibility::class, 'user_registered_date_visibility']));
        if (Dependencies::is_learndash_active()) {
            $registry->register(new VisibilityCondition('course-access-type', __('Course Access Type', 'hw-ele-woo-dynamic'), 'LearnDash', [LearningVisibility::class, 'course_access_type'], true));
            $registry->register(new VisibilityCondition('course-certificates-available', __('Course Certificates Available', 'hw-ele-woo-dynamic'), 'LearnDash', [LearningVisibility::class, 'course_certificates_available'], true));
            $registry->register(new VisibilityCondition('course-not-purchased', __('Course Not Enrolled', 'hw-ele-woo-dynamic'), 'LearnDash', [LearningVisibility::class, 'course_not_purchased'], true));
            $registry->register(new VisibilityCondition('course-part-of-group', __('Course Part of Any Group', 'hw-ele-woo-dynamic'), 'LearnDash', [LearningVisibility::class, 'course_part_of_group'], true));
            $registry->register(new VisibilityCondition('course-part-of-specific-groups', __('Course Part of Specific Groups', 'hw-ele-woo-dynamic'), 'LearnDash', [LearningVisibility::class, 'course_part_of_specific_groups'], true));
            $registry->register(new VisibilityCondition('ld-current-user-purchased-current-course', __('Course Enrolled', 'hw-ele-woo-dynamic'), 'LearnDash', [LearningVisibility::class, 'ld_current_user_purchased_current_course'], true));
            $registry->register(new VisibilityCondition('ld-not-have-enough-points', __('Not Have Enough Points', 'hw-ele-woo-dynamic'), 'LearnDash', [LearningVisibility::class, 'ld_not_have_enough_points'], true));
            $registry->register(new VisibilityCondition('ld-selected-lessons-completed', __('Lessons Completed', 'hw-ele-woo-dynamic'), 'LearnDash', [LearningVisibility::class, 'ld_selected_lessons_completed']));
            $registry->register(new VisibilityCondition('ld-selected-quizzes-completed', __('Quizzes Completed', 'hw-ele-woo-dynamic'), 'LearnDash', [LearningVisibility::class, 'ld_selected_quizzes_completed']));
            $registry->register(new VisibilityCondition('ld-student-limit-reached', __('Course Reached Student Limit', 'hw-ele-woo-dynamic'), 'LearnDash', [LearningVisibility::class, 'ld_student_limit_reached'], true));
            $registry->register(new VisibilityCondition('ld-user-completed-current-course', __('Course Completed', 'hw-ele-woo-dynamic'), 'LearnDash', [LearningVisibility::class, 'ld_user_completed_current_course'], true));
            $registry->register(new VisibilityCondition('ld-user-current-course-not-started', __('Course Not Started', 'hw-ele-woo-dynamic'), 'LearnDash', [LearningVisibility::class, 'ld_user_current_course_not_started'], true));
        }
        if (Dependencies::is_memberships_active()) {
            $registry->register(new VisibilityCondition('current-membership-expired', __('Current Membership Expired', 'hw-ele-woo-dynamic'), 'WooCommerce Memberships', [CommerceVisibility::class, 'current_membership_expired'], true));
            $registry->register(new VisibilityCondition('user-membership-access-can-view', __('User Membership Access Can View', 'hw-ele-woo-dynamic'), 'WooCommerce Memberships', [CommerceVisibility::class, 'user_membership_access_can_view'], true));
            $registry->register(new VisibilityCondition('wc-access-memberships', __('Access Memberships', 'hw-ele-woo-dynamic'), 'WooCommerce Memberships', [CommerceVisibility::class, 'wc_access_memberships']));
        }
        if (Dependencies::is_memberpress_active()) {
            $registry->register(new VisibilityCondition('mp-access-memberships', __('MemberPress Access Memberships', 'hw-ele-woo-dynamic'), 'MemberPress', [CommerceVisibility::class, 'mp_access_memberships']));
        }
        if (Dependencies::is_woocommerce_active()) {
            $registry->register(new VisibilityCondition('wc-product-tab-empty', __('Product Tab Has Content', 'hw-ele-woo-dynamic'), 'WooCommerce', [CommerceVisibility::class, 'product_tab_empty'], true));
            $registry->register(new VisibilityCondition('wc-product-reviewed', __('User Reviewed Product', 'hw-ele-woo-dynamic'), 'WooCommerce', [CommerceVisibility::class, 'wc_product_reviewed'], true));
            $registry->register(new VisibilityCondition('wc-purchased-products', __('Purchased Products', 'hw-ele-woo-dynamic'), 'WooCommerce', [CommerceVisibility::class, 'wc_purchased_products']));
        }
        if (Dependencies::is_subscriptions_active()) {
            $registry->register(new VisibilityCondition('wc-selected-subscriptions-active', __('Has Selected Subscription Active', 'hw-ele-woo-dynamic'), 'WooCommerce Subscriptions', [CommerceVisibility::class, 'wc_selected_subscriptions_active']));
            $registry->register(new VisibilityCondition('woo-subscriptions-active-subscription', __('Has Active Subscriptions With Selected Statuses', 'hw-ele-woo-dynamic'), 'WooCommerce Subscriptions', [CommerceVisibility::class, 'woo_subscriptions_active']));
        }
    }
}
