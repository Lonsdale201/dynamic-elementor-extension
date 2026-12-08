<?php

namespace DynamicElementorExtension;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

use Elementor\Core\DynamicTags\Manager;
use DynamicElementorExtension\Modules\Helpers\Dependencies;

/**
 * Class TagManager
 *
 * Developer Notes:
 * ----------------
 * Registers custom dynamic tags in Elementor. Also conditionally registers
 * tag groups for WooCommerce ("woo-extras", "woo-extras-user") and LearnDash
 * ("ld_extras_courses", "ld_extras_global") based on plugin availability.
 */
class TagManager {
    /**
     * Singleton instance.
     *
     * @var TagManager|null
     */
    private static $instance = null;

    /**
     * Provides a global access point to retrieve the single instance of this class.
     *
     * @return TagManager
     */
    public static function get_instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Private constructor to ensure only one instance.
     */
    private function __construct() {
        add_action( 'elementor/dynamic_tags/register', [ $this, 'register_tags' ] );
    }

    /**
     * Registers custom dynamic tags for Elementor.
     *
     * @param Manager $dynamic_tags The Elementor Dynamic Tags Manager.
     */
    public function register_tags( Manager $dynamic_tags ) {
        if ( ! Modules\SettingsStore::builder_enabled( 'elementor' ) ) {
            return;
        }


        $dynamic_tags->register_group( 'global-tags', [
            'title' => __( 'Global', 'hw-ele-woo-dynamic' ),
        ] );
        /**
         * Conditionally register WooCommerce-based tag groups only if WooCommerce is active.
         */
        if ( Dependencies::is_woocommerce_active() ) {
            $dynamic_tags->register_group( 'woo-extras', [
                'title' => __( 'Woo Extras', 'hw-ele-woo-dynamic' ),
            ] );
            $dynamic_tags->register_group( 'woo-extras-user', [
                'title' => __( 'Woo Extras User', 'hw-ele-woo-dynamic' ),
            ] );
        }

        /**
         * Conditionally register LearnDash-based tag groups only if LearnDash is active.
         */
        if ( Dependencies::is_learndash_active() ) {
            $dynamic_tags->register_group( 'ld_extras_courses', [
                'title' => __( 'LearnDash', 'hw-ele-woo-dynamic' ),
            ] );
            $dynamic_tags->register_group( 'ld_extras_global', [
                'title' => __( 'LearnDash Global', 'hw-ele-woo-dynamic' ),
            ] );
        }

        foreach ( self::enabled_tag_classes() as $class ) {
            $dynamic_tags->register( new $class() );
        }
    }

    /** Only selectable dynamic tags, using the existing persisted keys and plugin dependencies. */
    public static function enabled_tag_classes(): array {
        $options = get_option( Modules\SettingsStore::OPTION, [] );
        $catalog = Modules\DynamicSettings::get_flat_tag_catalog();
        $classes = [];
        foreach ( (array) ( $options['enabled_tags'] ?? [] ) as $key => $enabled ) {
            if ( ! $enabled || ! isset( $catalog[ $key ] ) || ! Modules\DynamicSettings::is_section_available( $catalog[ $key ]['section'] ) ) {
                continue;
            }
            $class = self::map_tag_class( $key );
            if ( $class && class_exists( $class ) ) {
                $classes[ $key ] = $class;
            }
        }
        return $classes;
    }

    /**
     * Maps tag keys to their corresponding class names.
     *
     * @param string $tag_key
     * @return string|null
     */
    private static function map_tag_class( $tag_key ) {
        $map = [

            // Global tags
            'global_tags_global_dynamic_calculation'           => 'DynamicElementorExtension\GlobalTags\DynamicCalculation',
            'global_tags_global_author_url'                    => 'DynamicElementorExtension\GlobalTags\AuthorUrl',
            'global_tags_global_post_content'                  => 'DynamicElementorExtension\GlobalTags\PostContent',

            // Woo Extras
            'woo_extras_advanced-price'            => 'DynamicElementorExtension\WooTags\AdvancedPrice',
            'woo_extras_advanced_stock'            => 'DynamicElementorExtension\WooTags\AdvancedStock',
            'woo_extras_advanced_sale_badge'       => 'DynamicElementorExtension\WooTags\AdvancedSaleBadge',
            'woo_extras_featured_badge'            => 'DynamicElementorExtension\WooTags\FeaturedBadge',
            'woo_extras_product_attributes'        => 'DynamicElementorExtension\WooTags\ProductAttributes',
            'woo_extras_product_description'       => 'DynamicElementorExtension\WooTags\ProductDescription',
            'woo_extras_product_height'            => 'DynamicElementorExtension\WooTags\ProductHeight',
            'woo_extras_product_lenght'            => 'DynamicElementorExtension\WooTags\ProductLength',
            'woo_extras_product_shipping_class'    => 'DynamicElementorExtension\WooTags\ProductShippingClass',
            'woo_extras_product-tabs'              => 'DynamicElementorExtension\WooTags\ProductTabs',
            'woo_extras_product_width'             => 'DynamicElementorExtension\WooTags\ProductWidth',
            'woo_extras_product_weight'            => 'DynamicElementorExtension\WooTags\ProductWeight',
            'woo_extras_purchased_badge'           => 'DynamicElementorExtension\WooTags\PurchasedBadge',
            'woo_extras_sale_time'                 => 'DynamicElementorExtension\WooTags\SaleTime',
            'woo_extras_shipping_class'            => 'DynamicElementorExtension\WooTags\ShippingClass',
            'woo_extras_stock_quantity_extra'      => 'DynamicElementorExtension\WooTags\StockQuantityExtra',
            'woo_extras_spec_badge'                => 'DynamicElementorExtension\WooTags\SpecBadge',
            'woo_extras_stock_quantity'            => 'DynamicElementorExtension\WooTags\StockQuantity',
            'woo_extras_product_gallery'           => 'DynamicElementorExtension\WooTags\ProductGallery',
            'woo_extras_next_product'              => 'DynamicElementorExtension\WooTags\NextProduct',
            'woo_extras_next_product_image'        => 'DynamicElementorExtension\WooTags\NextProductImage',
            'woo_extras_prev_product'              => 'DynamicElementorExtension\WooTags\PreviousProduct',
            'woo_extras_prev_product_image'        => 'DynamicElementorExtension\WooTags\PreviousProductImage',
            'woo_extras_taxonomy-acf-meta'         => 'DynamicElementorExtension\WooTags\TaxonomyACFMeta',
            'woo_extras_variable-price-range'      => 'DynamicElementorExtension\WooTags\VariablePrice',
            'woo_extras_product_dimension'         => 'DynamicElementorExtension\WooTags\ProductDimension',

            // Global
            'global_advanced_product_category'     => 'DynamicElementorExtension\WooTags\AdvancedProductCategory',
            'global_free_shipping_amount'          => 'DynamicElementorExtension\WooTags\FreeShippingAmount',

            // Cart Value
            'cart_value_cart_values'               => 'DynamicElementorExtension\WooTags\CartValues',
            'cart_value_cart_tax_values'           => 'DynamicElementorExtension\WooTags\CartTaxValues',

            // Customer Specific
            'customer_specific_customer_details'     => 'DynamicElementorExtension\WooTags\CustomerDetails',
            'customer_specific_completed_order'      => 'DynamicElementorExtension\WooTags\CompletedOrder',
            'customer_specific_purchased_products'   => 'DynamicElementorExtension\WooTags\PurchasedProducts',
            'customer_specific_total_spent'          => 'DynamicElementorExtension\WooTags\TotalSpent',
            'customer_specific_my_account_endpoints' => 'DynamicElementorExtension\WooTags\MyAccountEndpoints',
            'customer_specific_last_order'           => 'DynamicElementorExtension\WooTags\LastOrder',
            'customer_specific_user_role'            => 'DynamicElementorExtension\WooTags\UserRole',
            'customer_specific_customer_logout'      => 'DynamicElementorExtension\WooTags\CustomerLogout',
            'customer_specific_orders_hpos_order_id'     => 'DynamicElementorExtension\WooTags\OrderID',
            'customer_specific_orders_hpos_order_date'   => 'DynamicElementorExtension\WooTags\OrderDate',
            'customer_specific_orders_hpos_order_status' => 'DynamicElementorExtension\WooTags\OrderStatus',
            'customer_specific_orders_hpos_order_link'   => 'DynamicElementorExtension\WooTags\OrderLink',
            'customer_specific_orders_hpos_order_total'  => 'DynamicElementorExtension\WooTags\TotalPrice',
            'customer_specific_orders_hpos_order_payment_method' => 'DynamicElementorExtension\WooTags\OrderPaymentMethod',
            'customer_specific_orders_hpos_order_items_count' => 'DynamicElementorExtension\WooTags\OrderItemsCount',
            'customer_specific_orders_hpos_order_items_list'  => 'DynamicElementorExtension\WooTags\OrderedItems',
            'customer_specific_orders_hpos_order_customer'    => 'DynamicElementorExtension\WooTags\OrderCustomer',

            // Woo Membership
            'woo_membership_active_membership'            => 'DynamicElementorExtension\WooTags\Membership\ActiveMembership',
            'woo_membership_my_account_membershipLink'    => 'DynamicElementorExtension\WooTags\Membership\MyAccountMembershipLink',
            'woo_membership_active_membership_data'       => 'DynamicElementorExtension\WooTags\Membership\ActiveMembershipData',
            'woo_membership_current_membership_data'      => 'DynamicElementorExtension\WooTags\Membership\CurrentMembershipData',
            'woo_membership_restricted_products_view'     => 'DynamicElementorExtension\WooTags\Membership\RestrictedProductsView',
            'woo_membership_user_membership_plan_count'   => 'DynamicElementorExtension\WooTags\Membership\MembershipPlanCount',


            // Woo Subscriptions
            'woo_subscriptions_active_subscription'        => 'DynamicElementorExtension\WooTags\Subscription\ActiveSubscription',
            'woo_subscriptions_my_account_subscriptionlink'=> 'DynamicElementorExtension\WooTags\Subscription\MyAccountSubscriptionLink',
            'woo_subscriptions_active_subscription_data'   => 'DynamicElementorExtension\WooTags\Subscription\ActiveSubscriptionData',

            // LearnDash - Courses
            'ld_extras_courses_ld_lessons'                => 'DynamicElementorExtension\WooTags\LearnDash\LessonsNumber',
            'ld_extras_courses_ld_quiz'                   => 'DynamicElementorExtension\WooTags\LearnDash\QuizNumbers',
            'ld_extras_courses_awarded_points'            => 'DynamicElementorExtension\WooTags\LearnDash\AwardedPoints',
            'ld_extras_courses_enrolled_users_count'      => 'DynamicElementorExtension\WooTags\LearnDash\EnrolledUsersCount',
            'ld_extras_courses_last-activity'             => 'DynamicElementorExtension\WooTags\LearnDash\LastActivity',
            'ld_extras_courses_progress-percentage'       => 'DynamicElementorExtension\WooTags\LearnDash\CourseProgress',
            'ld_extras_courses_user-course-status'        => 'DynamicElementorExtension\WooTags\LearnDash\CourseStatus',
            'ld_extras_courses_access-expires'            => 'DynamicElementorExtension\WooTags\LearnDash\AccessExpires',
            'ld_extras_courses_course-materials'          => 'DynamicElementorExtension\WooTags\LearnDash\CourseMaterials',
            'ld_extras_courses_course-access-type'        => 'DynamicElementorExtension\WooTags\LearnDash\CourseAccessType',
            'ld_extras_courses_student-limit'             => 'DynamicElementorExtension\WooTags\LearnDash\StudentLimit',
            'ld_extras_courses_course-start-date'         => 'DynamicElementorExtension\WooTags\LearnDash\CourseStartDate',
            'ld_extras_courses_required-points'           => 'DynamicElementorExtension\WooTags\LearnDash\RequiredPoints',
            'ld_extras_courses_course-price'              => 'DynamicElementorExtension\WooTags\LearnDash\CoursePrice',
            'ld_extras_courses_topics-counter'            => 'DynamicElementorExtension\WooTags\LearnDash\TopicsCounter',
            'ld_extras_courses_certificates-link'         => 'DynamicElementorExtension\WooTags\LearnDash\CourseCertificatesLink',
            'ld_extras_courses_course-prerequisites-list' => 'DynamicElementorExtension\WooTags\LearnDash\CoursePrerequisitesList',
            'ld_extras_courses_course-resume-text'        => 'DynamicElementorExtension\WooTags\LearnDash\CourseResumeText',
            'ld_extras_courses_course-resume'             => 'DynamicElementorExtension\WooTags\LearnDash\CourseResumeLink',
            'ld_extras_courses_course-content'            => 'DynamicElementorExtension\WooTags\LearnDash\CourseContent',
            'ld_extras_courses_course-groups'             => 'DynamicElementorExtension\WooTags\LearnDash\CoursePartOfGroup',

            // LearnDash - Global
            'ld_extras_global_user-completed-courses-count'    => 'DynamicElementorExtension\WooTags\LearnDash\UserCompletedCourse',
            'ld_extras_global_user-course-points'              => 'DynamicElementorExtension\WooTags\LearnDash\UserCoursePoints',
            'ld_extras_global_user-available-courses-count'     => 'DynamicElementorExtension\WooTags\LearnDash\UserAvailableCoursesCount',
            'ld_extras_global_user-achieved-certificates-count' => 'DynamicElementorExtension\WooTags\LearnDash\UserAchievedCertificatesCount',
            'ld_extras_global_user-groups-count'                => 'DynamicElementorExtension\WooTags\LearnDash\UserGroupsCount',
        ];

        return $map[ $tag_key ] ?? null;
    }
}
