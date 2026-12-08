<?php
namespace DynamicElementorExtension\Modules\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widgets_Manager;
use Elementor\Elements_Manager;
use DynamicElementorExtension\Modules\Widgets\Dynamic\DynamicAddToCalendarWidget;
use DynamicElementorExtension\Modules\Widgets\Dynamic\DynamicAddToCartWidget;
use DynamicElementorExtension\Modules\Widgets\Dynamic\DynamicCalculationWidget;
use DynamicElementorExtension\Modules\Widgets\Dynamic\DynamicCheckboxWidget;
use DynamicElementorExtension\Modules\Widgets\Dynamic\DynamicOpeningHoursWidget;
use DynamicElementorExtension\Modules\Widgets\Dynamic\MemberShipCardWidget;
use DynamicElementorExtension\Modules\Widgets\Dynamic\DynamicTextEditorWidget;
use DynamicElementorExtension\Modules\Helpers\Dependencies;

class WidgetManager {
    private const CACHE_PENDING = 'dynamic_extension_widget_cache_pending';

    public function __construct() {
        add_action( 'wp_loaded', [ $this, 'clear_pending_cache' ] );
        add_action( 'elementor/widgets/register', [ $this, 'register_new_widgets' ], 20 );
        add_action( 'elementor/elements/categories_registered', [ $this, 'add_widget_category' ] );
        add_action( 'elementor/frontend/after_register_styles', [ $this, 'register_widget_styles' ] );
    }

    public function add_widget_category( Elements_Manager $elements_manager ) {
        $elements_manager->add_category(
            'dynamic-elements',
            [
                'title' => __( 'Dynamic Elements', 'hw-elementor-woo-dynamic' ),
                'icon'  => 'fa fa-plug',
            ]
        );
    }

    public static function clear_widget_cache(): void {
        if ( class_exists( \Elementor\Plugin::class ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
            \Elementor\Plugin::$instance->files_manager->clear_cache();
        } else {
            // CLI imports can run with Elementor skipped. Refresh on its next normal load.
            update_option( self::CACHE_PENDING, '1', true );
        }
    }

    public function clear_pending_cache(): void {
        if ( get_option( self::CACHE_PENDING ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
            \Elementor\Plugin::$instance->files_manager->clear_cache();
            delete_option( self::CACHE_PENDING );
        }
    }

    /** Keys are the Elementor widget names stored in existing documents. */
    public static function get_catalog(): array {
        return [
            'dynamic-checkbox' => [
                'class' => DynamicCheckboxWidget::class,
                'label' => __( 'Dynamic Checkbox', 'hw-ele-woo-dynamic' ),
            ],
            'dynamic-calculation' => [
                'class' => DynamicCalculationWidget::class,
                'label' => __( 'Dynamic Calculations', 'hw-ele-woo-dynamic' ),
            ],
            'membership_cards' => [
                'class'     => MemberShipCardWidget::class,
                'label'     => __( 'Membership Cards', 'hw-ele-woo-dynamic' ),
                'available' => Dependencies::is_memberships_active(),
                'help'      => __( 'Requires WooCommerce Memberships.', 'hw-ele-woo-dynamic' ),
            ],
            'dynamic_add_to_cart' => [
                'class'     => DynamicAddToCartWidget::class,
                'label'     => __( 'Dynamic Bulk Add to Cart', 'hw-ele-woo-dynamic' ),
                'available' => Dependencies::is_woocommerce_active(),
                'help'      => __( 'Requires WooCommerce.', 'hw-ele-woo-dynamic' ),
            ],
            'dynamic_add_to_calendar' => [
                'class' => DynamicAddToCalendarWidget::class,
                'label' => __( 'Dynamic Add to Calendar', 'hw-ele-woo-dynamic' ),
            ],
            'dynamic-opening-hours' => [
                'class' => DynamicOpeningHoursWidget::class,
                'label' => __( 'Dynamic Opening Hours', 'hw-ele-woo-dynamic' ),
            ],
            'dynamic-text-editor' => [
                'class' => DynamicTextEditorWidget::class,
                'label' => __( 'Dynamic Text Editor', 'hw-ele-woo-dynamic' ),
            ],
        ];
    }

    public function register_new_widgets( Widgets_Manager $widgets_manager ) {
        foreach ( self::get_catalog() as $widget ) {
            if ( ! ( $widget['available'] ?? true ) ) {
                continue;
            }

            $class = $widget['class'];
            if ( class_exists( $class ) ) {
                $widgets_manager->register( new $class() );
            }
        }
    }


    public function register_widget_styles() {
        wp_register_style(
            'hw-ele-woo-dynamic-css',
            plugins_url( 'widgets/assets/dynamic-extension.css', __DIR__ ),
            [],       
            '1.0.0'
        );
    }
}
