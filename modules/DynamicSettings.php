<?php

namespace DynamicElementorExtension\Modules;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use DynamicElementorExtension\Modules\Helpers\Dependencies;
use DynamicElementorExtension\Modules\Widgets\WidgetManager;

/**
 * Class DynamicSettings
 *
 * Developer Notes:
 * ----------------
 * Registers an admin settings page with multiple sections and fields for various dynamic tags.
 * WooCommerce-specific sections/fields are shown only if WooCommerce is active.
 * LearnDash-, Membership-, and Subscriptions-specific sections are also conditionally shown.
 */
class DynamicSettings {

    /**
     * Singleton instance.
     *
     * @var DynamicSettings|null
     */
    private static $instance = null;

    private const ROUTE = 'dynamic-elements/v1';

    /**
     * Provides a global access point to get the single instance of this class.
     *
     * @return DynamicSettings
     */
    public static function get_instance() {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'admin_menu', [ $this, 'add_settings_page' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
        add_action( 'rest_api_init', [ $this, 'register_routes' ] );
    }

    public function add_settings_page() {
        add_menu_page(
            __( 'Dynamic Elements', 'hw-ele-woo-dynamic' ),
            __( 'Dynamic Elements', 'hw-ele-woo-dynamic' ),
            'manage_options',
            'dynamic-extension-settings',
            [ $this, 'settings_page_html' ],
            'dashicons-admin-generic',
            65
        );
    }

    public function enqueue_admin_assets( $hook_suffix ) {
        if ( 'toplevel_page_dynamic-extension-settings' !== $hook_suffix ) {
            return;
        }

        wp_enqueue_style( 'dee-settings', HW_ELE_DYNAMIC_URL . 'assets/dynamicsettings.css', [ 'wp-components' ], HW_ELE_DYNAMIC_VERSION );
        wp_enqueue_script( 'dee-settings', HW_ELE_DYNAMIC_URL . 'assets/settings.js', [ 'wp-element', 'wp-components', 'wp-dom-ready', 'wp-api-fetch', 'wp-i18n' ], HW_ELE_DYNAMIC_VERSION, true );
        wp_set_script_translations( 'dee-settings', 'hw-ele-woo-dynamic', HW_ELE_DYNAMIC_PATH . 'languages' );
    }

    public function settings_page_html() {
        echo '<div class="wrap dee-settings"><h1>' . esc_html__( 'Dynamic Elementor Extension', 'hw-ele-woo-dynamic' ) . '</h1>';
        echo '<div id="dee-settings-root"><p role="status">' . esc_html__( 'Loading settings…', 'hw-ele-woo-dynamic' ) . '</p></div></div>';
    }

    public function register_routes() {
        register_rest_route( self::ROUTE, '/settings', [
            [
                'methods'             => 'GET',
                'callback'            => [ $this, 'read_screen' ],
                'permission_callback' => [ $this, 'can_manage' ],
            ],
            [
                'methods'             => 'PUT',
                'callback'            => [ $this, 'save_changes' ],
                'permission_callback' => [ $this, 'can_manage' ],
            ],
        ] );
    }

    public function can_manage() {
        return current_user_can( 'manage_options' );
    }

    /**
     * Initializes sections data with titles and descriptions for each settings section.
     */
    private function get_sections() {
        return [
            'builders' => [
                'title' => __( 'Builder integrations', 'hw-ele-woo-dynamic' ),
                'description' => __( 'Choose which builders receive your enabled dynamic tags. CrocoBuilder also adds element visibility and Theme Builder conditions.', 'hw-ele-woo-dynamic' ),
            ],
            'widgets' => [
                'title'       => __( 'Elementor widgets', 'hw-ele-woo-dynamic' ),
                'description' => __( 'Turn off a widget to hide it from the widget panel and on pages that use it. Turn it back on to display its saved content again.', 'hw-ele-woo-dynamic' ),
            ],
            'global_tags' => [
                'title'       => __( 'Global dynamic tags', 'hw-ele-woo-dynamic' ),
                'description' => __( 'Settings that apply globally across the site.', 'hw-ele-woo-dynamic' ),
            ],
            'woo_extras' => [
                'title'       => __( 'Single product page / loop dynamic tags', 'hw-ele-woo-dynamic' ),
                'description' => __(
                    'This section contains settings for single product pages and product loops.<br> Check the <a href="https://lonsdale201.github.io/lonsdale-plugins.github.io/dynamic-ele-ext/dynamic-tags/woocommerce">wikipedia section</a> for tutorial',
                    'hw-ele-woo-dynamic'
                ),
            ],
            'global' => [
                'title'       => __( 'Global dynamic tags', 'hw-ele-woo-dynamic' ),
                'description' => __( 'Settings that apply globally across the site.', 'hw-ele-woo-dynamic' ),
            ],
            'cart_value' => [
                'title'       => __( 'Cart dynamic tags', 'hw-ele-woo-dynamic' ),
                'description' => __( 'Settings that apply globally across the site.', 'hw-ele-woo-dynamic' ),
            ],
            'customer_specific' => [
                'title'       => __( 'Customer-specific dynamic tags', 'hw-ele-woo-dynamic' ),
                'description' => __(
                    'Specific tags that return current logged-in user data. Check the <a href="https://lonsdale201.github.io/lonsdale-plugins.github.io/dynamic-ele-ext/dynamic-tags/woocommerce#customer-tags">wikipedia section</a> for tutorial',
                    'hw-ele-woo-dynamic'
                ),
            ],
            'customer_specific_orders_hpos' => [
                'title'       => __( 'Orders (HPOS)', 'hw-ele-woo-dynamic' ),
                'description' => __(
                    'Enable order-related tags built for JetEngine listings that use the WC Order HPOS query type.',
                    'hw-ele-woo-dynamic'
                ),
            ],
            'woo_membership' => [
                'title'       => __( 'Memberships dynamic tags', 'hw-ele-woo-dynamic' ),
                'description' => __(
                    'Specific tags for WooCommerce Membership. Check the <a href="https://lonsdale201.github.io/lonsdale-plugins.github.io/dynamic-ele-ext/dynamic-tags/membership">wikipedia section</a> for tutorial',
                    'hw-ele-woo-dynamic'
                ),
            ],
            'woo_subscriptions' => [
                'title'       => __( 'Subscriptions dynamic tags', 'hw-ele-woo-dynamic' ),
                'description' => __(
                    'Specific tags for WooCommerce Subscriptions. Check the <a href="https://lonsdale201.github.io/lonsdale-plugins.github.io/dynamic-ele-ext/dynamic-tags/subscriptions">wikipedia section</a> for tutorial',
                    'hw-ele-woo-dynamic'
                ),
            ],
            'ld_extras_courses' => [
                'title'       => __( 'Course dynamic tags', 'hw-ele-woo-dynamic' ),
                'description' => __(
                    'Specific tags for the Learndash courses single page. Check the <a href="https://lonsdale201.github.io/lonsdale-plugins.github.io/dynamic-ele-ext/dynamic-tags/learndash"> wikipedia section</a> for tutorial',
                    'hw-ele-woo-dynamic'
                ),
            ],
            'ld_extras_global' => [
                'title'       => __( 'Global dynamic tags', 'hw-ele-woo-dynamic' ),
                'description' => __(
                    'Specific Global tags for Learndash. Check the <a href="https://lonsdale201.github.io/lonsdale-plugins.github.io/dynamic-ele-ext/dynamic-tags/learndash"> wikipedia section</a> for tutorial',
                    'hw-ele-woo-dynamic'
                ),
            ],
            'wp_bar_products_informations' => [
                'title'       => __( 'Product information in the admin toolbar', 'hw-ele-woo-dynamic' ),
                'description' => __(
                    'In the WP admin top bar you can configure which product information is displayed when viewing the product page on the frontend',
                    'hw-ele-woo-dynamic'
                ),
            ],
            'wp_bar_learndash_informations' => [
                'title'       => __( 'Admin toolbar information', 'hw-ele-woo-dynamic' ),
                'description' => __(
                    'In the WP admin top bar you can configure which LearnDash information is displayed when viewing the course page on the frontend',
                    'hw-ele-woo-dynamic'
                ),
            ],
            'my_account_dashboard' => [
                'title'       => __( 'My Account Dashboard', 'hw-ele-woo-dynamic' ),
                'description' => __(
                    'Here you can insert shortcode content in your WooCommerce dashboard endpoint. You can use shortcode, plain text, or HTML.',
                    'hw-ele-woo-dynamic'
                ),
            ],
            'my_account_orders' => [
                'title'       => __( 'My Account Orders', 'hw-ele-woo-dynamic' ),
                'description' => __(
                    'Here you can insert shortcode content in your WooCommerce orders endpoint. You can use shortcode, plain text, or HTML.',
                    'hw-ele-woo-dynamic'
                ),
            ],
        ];
    }



    /**
     * Canonical tag catalog: [ section_id => [ tag_id => Label ] ].
     *
     * Single source of truth shared by the settings page AND the WP-CLI
     * commands (DynamicElementorExtension\Modules\Cli\*), so the two never drift.
     */
    public static function get_tags_config(): array {
        return [
            'global_tags' => [
                'global_dynamic_calculation'    => __( 'Dynamic Calculation', 'hw-ele-woo-dynamic' ),
                'global_author_url'             => __( 'Author URL', 'hw-ele-woo-dynamic' ),
                'global_post_content'           => __( 'Post Content', 'hw-ele-woo-dynamic' ),
            ],
            'global' => [
                'advanced_product_category'     => __( 'Advanced Product Category', 'hw-ele-woo-dynamic' ),
                'free_shipping_amount'          => __( 'Free Shipping Amount', 'hw-ele-woo-dynamic' ),
            ],
            'woo_extras' => [
                'advanced-price'               => __( 'Advanced Price', 'hw-ele-woo-dynamic' ),
                'advanced_sale_badge'          => __( 'Advanced Sale Badge', 'hw-ele-woo-dynamic' ),
                'advanced_stock'               => __( 'Advanced Stock', 'hw-ele-woo-dynamic' ),
                'featured_badge'               => __( 'Featured Badge', 'hw-ele-woo-dynamic' ),
                'next_product'                 => __( 'Next Product', 'hw-ele-woo-dynamic' ),
                'next_product_image'           => __( 'Next Product Image', 'hw-ele-woo-dynamic' ),
                'prev_product'                 => __( 'Previous Product', 'hw-ele-woo-dynamic' ),
                'prev_product_image'           => __( 'Previous Product Image', 'hw-ele-woo-dynamic' ),
                'product-tabs'                 => __( 'Product Tabs', 'hw-ele-woo-dynamic' ),
                'product_attributes'           => __( 'Product Attributes', 'hw-ele-woo-dynamic' ),
                'product_description'          => __( 'Product Description', 'hw-ele-woo-dynamic' ),
                'product_dimension'            => __( 'Product Dimension', 'hw-ele-woo-dynamic' ),
                'product_gallery'              => __( 'Product Gallery', 'hw-ele-woo-dynamic' ),
                'product_height'               => __( 'Product Height', 'hw-ele-woo-dynamic' ),
                'product_lenght'               => __( 'Product Length', 'hw-ele-woo-dynamic' ),
                'product_shipping_class'       => __( 'Product Shipping Class', 'hw-ele-woo-dynamic' ),
                'shipping_class'               => __( 'Shipping Class (legacy)', 'hw-ele-woo-dynamic' ),
                'product_weight'               => __( 'Product Weight', 'hw-ele-woo-dynamic' ),
                'product_width'                => __( 'Product Width', 'hw-ele-woo-dynamic' ),
                'purchased_badge'              => __( 'Purchased Badge', 'hw-ele-woo-dynamic' ),
                'sale_time'                    => __( 'Sale Time', 'hw-ele-woo-dynamic' ),
                'spec_badge'                   => __( 'Spec Badge', 'hw-ele-woo-dynamic' ),
                'stock_quantity'               => __( 'Stock Quantity', 'hw-ele-woo-dynamic' ),
                'stock_quantity_extra'         => __( 'Stock Quantity Extra', 'hw-ele-woo-dynamic' ),
                'taxonomy-acf-meta'            => __( 'ACF Taxonomy Meta', 'hw-ele-woo-dynamic' ),
                'variable-price-range'         => __( 'Variable Price', 'hw-ele-woo-dynamic' ),
            ],

            'cart_value' => [
                'cart_values'     => __( 'Cart Values', 'hw-ele-woo-dynamic' ),
                'cart_tax_values' => __( 'Cart Tax Values', 'hw-ele-woo-dynamic' ),
            ],
            'customer_specific' => [
                'customer_details'     => __( 'Customer Details', 'hw-ele-woo-dynamic' ),
                'completed_order'      => __( 'Completed Order', 'hw-ele-woo-dynamic' ),
                'purchased_products'   => __( 'Purchased Products', 'hw-ele-woo-dynamic' ),
                'total_spent'          => __( 'Total Spent', 'hw-ele-woo-dynamic' ),
                'my_account_endpoints' => __( 'MyAccount Endpoints', 'hw-ele-woo-dynamic' ),
                'last_order'           => __( 'Last Order', 'hw-ele-woo-dynamic' ),
                'user_role'            => __( 'User Role', 'hw-ele-woo-dynamic' ),
                'customer_logout'      => __( 'Customer logout', 'hw-ele-woo-dynamic' ),
            ],
            'customer_specific_orders_hpos' => [
                'order_id'        => __( 'Order ID', 'hw-ele-woo-dynamic' ),
                'order_date'      => __( 'Order Date', 'hw-ele-woo-dynamic' ),
                'order_status'    => __( 'Order Status', 'hw-ele-woo-dynamic' ),
                'order_link'      => __( 'Order Link', 'hw-ele-woo-dynamic' ),
                'order_total'     => __( 'Total Price', 'hw-ele-woo-dynamic' ),
                'order_items_count' => __( 'Order Items Count', 'hw-ele-woo-dynamic' ),
                'order_items_list'  => __( 'Ordered Items', 'hw-ele-woo-dynamic' ),
                'order_customer'    => __( 'Order Customer', 'hw-ele-woo-dynamic' ),
                'order_payment_method' => __( 'Order Payment Method', 'hw-ele-woo-dynamic' ),
            ],
            'woo_membership' => [
                'active_membership'         => __( 'Active Membership', 'hw-ele-woo-dynamic' ),
                'user_membership_plan_count'         => __( 'Membership Plan Count', 'hw-ele-woo-dynamic' ),
                'my_account_membershipLink' => __( 'MyAccount Membership Link', 'hw-ele-woo-dynamic' ),
                'active_membership_data'    => __( 'Active Membership Data', 'hw-ele-woo-dynamic' ),
                'current_membership_data'   => __( 'Current Membership Data', 'hw-ele-woo-dynamic' ),
                'restricted_products_view'  => __( 'Restricted Products View', 'hw-ele-woo-dynamic' ),
            ],
            'woo_subscriptions' => [
                'active_subscription'        => __( 'Active Subscription', 'hw-ele-woo-dynamic' ),
                'my_account_subscriptionlink'=> __( 'MyAccount Subscription Link', 'hw-ele-woo-dynamic' ),
                'active_subscription_data'   => __( 'Active Subscription Data', 'hw-ele-woo-dynamic' ),
            ],
            'ld_extras_courses' => [
                'awarded_points'              => __( 'Awarded on Completion', 'hw-ele-woo-dynamic' ),
                'ld_lessons'                  => __( 'Lessons Number', 'hw-ele-woo-dynamic' ),
                'ld_quiz'                     => __( 'Quiz Numbers', 'hw-ele-woo-dynamic' ),
                'enrolled_users_count'        => __( 'Students number', 'hw-ele-woo-dynamic' ),
                'last-activity'               => __( 'Last Activity', 'hw-ele-woo-dynamic' ),
                'progress-percentage'         => __( 'Course Progress', 'hw-ele-woo-dynamic' ),
                'user-course-status'          => __( 'Course Status', 'hw-ele-woo-dynamic' ),
                'access-expires'              => __( 'Access Expires', 'hw-ele-woo-dynamic' ),
                'course-materials'            => __( 'Course Materials', 'hw-ele-woo-dynamic' ),
                'course-access-type'          => __( 'Course Access Type', 'hw-ele-woo-dynamic' ),
                'student-limit'               => __( 'Student Limit', 'hw-ele-woo-dynamic' ),
                'course-start-date'           => __( 'Course Start Date', 'hw-ele-woo-dynamic' ),
                'required-points'            => __( 'Course Required Points For Access', 'hw-ele-woo-dynamic' ),
                'course-price'                => __( 'Course Price', 'hw-ele-woo-dynamic' ),
                'topics-counter'              => __( 'Topics Numbers', 'hw-ele-woo-dynamic' ),
                'certificates-link'           => __( 'Certificates Link', 'hw-ele-woo-dynamic' ),
                'course-prerequisites-list'   => __( 'Course Prerequisites List', 'hw-ele-woo-dynamic' ),
                'course-resume-text'          => __( 'Course Resume Text', 'hw-ele-woo-dynamic' ),
                'course-resume'               => __( 'Course Resume URL', 'hw-ele-woo-dynamic' ),
                'course-content'              => __( 'Course Content', 'hw-ele-woo-dynamic' ),
                'course-groups'               => __( 'Course Part of Groups', 'hw-ele-woo-dynamic' ),
            ],
            'ld_extras_global' => [
                'user-completed-courses-count'     => __( 'User Completed Courses Count', 'hw-ele-woo-dynamic' ),
                'user-course-points'               => __( 'User Course Points', 'hw-ele-woo-dynamic' ),
                'user-available-courses-count'      => __( 'User Enrolled Courses Count', 'hw-ele-woo-dynamic' ),
                'user-achieved-certificates-count'  => __( 'User Achieved Certificates Count', 'hw-ele-woo-dynamic' ),
                'user-groups-count'                 => __( 'User Groups Count', 'hw-ele-woo-dynamic' ),
            ],
            'wp_bar_products_informations' => [
                'product_type'     => __( 'Product Type', 'hw-ele-woo-dynamic' ),
                'product_sku'      => __( 'Product Sku', 'hw-ele-woo-dynamic' ),
                'product_inventory'=> __( 'Product Inventory', 'hw-ele-woo-dynamic' ),
                'shipping_class'   => __( 'Shipping Class', 'hw-ele-woo-dynamic' ),
                'product_status'   => __( 'Product Status', 'hw-ele-woo-dynamic' ),
            ],
            'wp_bar_learndash_informations' => [
                'ld_bar_lessons' => __( 'Lessons', 'hw-ele-woo-dynamic' ),
                'ld_bar_topics'  => __( 'Topics', 'hw-ele-woo-dynamic' ),
                'ld_bar_quizes'  => __( 'Quiz', 'hw-ele-woo-dynamic' ),
            ],
        ];
    }

    /**
     * Flat catalog keyed by the stored option key ( "{section}_{tag_id}" ),
     * which is exactly the key used in dynamic_extension_settings['enabled_tags']
     * and in TagManager::map_tag_class(). Convenience for the WP-CLI commands.
     *
     * @return array<string,array{label:string,section:string,tag:string}>
     */
    public static function get_flat_tag_catalog(): array {
        $flat = [];

        foreach ( self::get_tags_config() as $section => $tags ) {
            foreach ( $tags as $tag_id => $label ) {
                $flat[ $section . '_' . $tag_id ] = [
                    'label'   => $label,
                    'section' => $section,
                    'tag'     => $tag_id,
                ];
            }
        }

        return $flat;
    }

    /**
     * Text (HTML) settings stored alongside enabled_tags. Shared by
     * the admin and the CLI importer.
     *
     * @return string[]
     */
    public static function get_text_field_keys(): array {
        return [ 'dashboard_before_content', 'dashboard_after_content', 'orders_before_table', 'orders_after_table' ];
    }

    /**
     * Whether a settings section's plugin dependencies are met.
     *
     * Used by the CLI and the admin screen to agree on what is usable.
     */
    public static function is_section_available( string $section_id ): bool {
        switch ( $section_id ) {
            case 'global_tags':
                return true;

            case 'woo_extras':
            case 'global':
            case 'cart_value':
            case 'customer_specific':
            case 'customer_specific_orders_hpos':
            case 'my_account_dashboard':
            case 'my_account_orders':
            case 'wp_bar_products_informations':
                return Dependencies::is_woocommerce_active();

            case 'woo_membership':
                return Dependencies::is_woocommerce_active() && Dependencies::is_memberships_active();

            case 'woo_subscriptions':
                return Dependencies::is_woocommerce_active() && Dependencies::is_subscriptions_active();

            case 'ld_extras_courses':
            case 'ld_extras_global':
            case 'wp_bar_learndash_informations':
                return Dependencies::is_learndash_active();

            default:
                return true;
        }
    }

    public static function get_fields( bool $include_inactive = false ): array {
        $fields = [
            'enable_elementor' => [ 'section' => 'builders', 'type' => 'toggle', 'label' => __( 'Enable Elementor', 'hw-ele-woo-dynamic' ) ],
            'enable_crocobuilder' => [ 'section' => 'builders', 'type' => 'toggle', 'label' => __( 'Enable CrocoBuilder', 'hw-ele-woo-dynamic' ) ],
        ];
        foreach ( WidgetManager::get_catalog() as $name => $widget ) {
            $fields[ $name ] = [
                'section' => 'widgets',
                'type'    => 'toggle',
                'label'   => $widget['label'],
                'help'    => $widget['help'] ?? '',
            ];
        }
        foreach ( self::get_tags_config() as $section => $tags ) {
            if ( ! $include_inactive && ! self::is_section_available( $section ) ) {
                continue;
            }
            foreach ( $tags as $tag => $label ) {
                $fields[ $section . '_' . $tag ] = [ 'section' => $section, 'label' => $label, 'type' => 'toggle' ];
            }
        }

        if ( $include_inactive || Dependencies::is_woocommerce_active() ) {
            $labels = [
                'dashboard_before_content' => __( 'Insert Before Dashboard Content', 'hw-ele-woo-dynamic' ),
                'dashboard_after_content'  => __( 'Insert After Dashboard Content', 'hw-ele-woo-dynamic' ),
                'orders_before_table'      => __( 'Insert Before Orders Table', 'hw-ele-woo-dynamic' ),
                'orders_after_table'       => __( 'Insert After Orders Table', 'hw-ele-woo-dynamic' ),
            ];
            foreach ( $labels as $key => $label ) {
                $section = 0 === strpos( $key, 'dashboard_' ) ? 'my_account_dashboard' : 'my_account_orders';
                $fields[ $key ] = [ 'section' => $section, 'label' => $label, 'type' => 'text' ];
            }
        }
        return $fields;
    }

    public static function get_values( array $options, array $fields ): array {
        $values = [];
        foreach ( $fields as $key => $field ) {
            if ( 'builders' === $field['section'] ) {
                $values[ $key ] = SettingsStore::builder_enabled( substr( $key, 7 ), $options );
                continue;
            }
            if ( 'widgets' === $field['section'] ) {
                $values[ $key ] = empty( $options['disabled_widgets'][ $key ] );
                continue;
            }
            $values[ $key ] = 'toggle' === $field['type']
                ? ! empty( $options['enabled_tags'][ $key ] )
                : (string) ( $options[ $key ] ?? '' );
        }
        return $values;
    }

    public function read_screen() {
        $options = SettingsStore::read();
        if ( is_wp_error( $options ) ) {
            return $options;
        }
        $fields = self::get_fields();
        $sections = array_intersect_key( $this->get_sections(), array_flip( array_column( $fields, 'section' ) ) );
        foreach ( $sections as &$section ) {
            $section['description'] = wp_kses( $section['description'], [ 'a' => [ 'href' => true ], 'br' => [] ] );
        }
        unset( $section );
        return [
            'sections'  => $sections,
            'fields'    => $fields,
            'values'    => self::get_values( $options, $fields ),
            'resources' => require HW_ELE_DYNAMIC_PATH . 'templates/admin-resources.php',
        ];
    }

    /** Apply a field-level patch to the original option, retaining unavailable and unknown keys. */
    public function save_changes( \WP_REST_Request $request ) {
        $payload = $request->get_json_params();
        $changes = $payload['changes'] ?? null;
        if ( ! is_array( $changes ) || ! $changes ) {
            return new \WP_Error( 'dee_invalid_changes', __( 'No valid changes were supplied.', 'hw-ele-woo-dynamic' ), [ 'status' => 400 ] );
        }

        $saved = SettingsStore::update( function ( $options ) use ( $changes ) {
            return self::apply_changes( $options, $changes );
        } );
        return is_wp_error( $saved ) ? $saved : $this->read_screen();
    }

    public static function apply_changes( array $options, array $changes, bool $include_inactive = false ) {
        $fields = self::get_fields( $include_inactive );
        $values = self::get_values( $options, $fields );
        $next = $options;
        foreach ( $changes as $key => $change ) {
            if ( ! is_array( $change ) || ! isset( $fields[ $key ], $change['from'], $change['to'] ) ) {
                return new \WP_Error( 'dee_invalid_field', __( 'This setting is unavailable. Reload the page.', 'hw-ele-woo-dynamic' ), [ 'status' => 400 ] );
            }
            $toggle = 'toggle' === $fields[ $key ]['type'];
            $value = $change['to'];
            if ( $toggle ? ! is_bool( $value ) : ! is_string( $value ) ) {
                return new \WP_Error( 'dee_invalid_value', __( 'Invalid setting value.', 'hw-ele-woo-dynamic' ), [ 'status' => 400 ] );
            }
            if ( $values[ $key ] !== $change['from'] && $values[ $key ] !== $value ) {
                return new \WP_Error( 'dee_conflict', __( 'This setting changed in another session.', 'hw-ele-woo-dynamic' ), [
                    'status' => 409,
                    'field'  => $key,
                    'value'  => $values[ $key ],
                ] );
            }
            if ( ! $toggle ) {
                $next[ $key ] = wp_kses_post( $value );
            } elseif ( 'builders' === $fields[ $key ]['section'] ) {
                $next[ $key ] = $value;
            } elseif ( 'widgets' === $fields[ $key ]['section'] ) {
                if ( $value ) {
                    unset( $next['disabled_widgets'][ $key ] );
                } else {
                    $next['disabled_widgets'][ $key ] = '1';
                }
            } elseif ( $value ) {
                $next['enabled_tags'][ $key ] = '1';
            } else {
                unset( $next['enabled_tags'][ $key ] );
            }
        }

        return $next;
    }
}
