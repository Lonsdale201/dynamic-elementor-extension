<?php

namespace DynamicElementorExtension\Modules\Cli;

use DynamicElementorExtension\Modules\DynamicSettings;
use DynamicElementorExtension\Modules\Helpers\Dependencies;
use DynamicElementorExtension\Modules\SettingsStore;
use DynamicElementorExtension\Modules\Tags\FormattedToken;
use DynamicElementorExtension\Modules\Widgets\WidgetManager;
use DynamicElementorExtension\TagManager;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Top-level `wp dynamic-ext` command — environment diagnostics.
 */
final class RootCommand {

    /**
     * Shows installed integrations, builder switches, tag counts and effective widgets.
     *
     * Read-only. Useful for support ("why doesn't my tag show up?") — it tells
     * you whether Elementor (Pro), the AJAX query control, and each integration
     * are loaded, and how many selected tags and widgets are available to each builder.
     *
     * ## OPTIONS
     *
     * [--format=<format>]
     * : Output format.
     * ---
     * default: table
     * options:
     *   - table
     *   - csv
     *   - json
     *   - yaml
     * ---
     *
     * ## EXAMPLES
     *
     *     wp dynamic-ext status
     *     wp dynamic-ext status --format=json
     *
     * @when after_wp_load
     */
    public function status( array $args, array $assoc_args ): void {
        $catalog = DynamicSettings::get_flat_tag_catalog();
        $options = Support::get_settings();
        $selected = array_intersect_key( array_filter( $options['enabled_tags'] ?? [] ), $catalog );
        $toolbar = array_filter( $catalog, static fn( $field ) => str_starts_with( $field['section'], 'wp_bar_' ) );
        $enabled_count = count( array_diff_key( $selected, $toolbar ) );
        $eligible = TagManager::enabled_tag_classes();
        $effective_count = count( $eligible );
        $elementor = SettingsStore::builder_enabled( 'elementor', $options );
        $croco = SettingsStore::builder_enabled( 'crocobuilder', $options );
        $elementor_ready = Support::builder_available( 'elementor' );
        $croco_ready = $croco && Support::builder_available( 'crocobuilder' );
        $visibility_count = 0;
        $placement_count = 0;
        if ( $croco && class_exists( \Crocoblocks\Plugin::class ) ) {
            $builder = \Crocoblocks\Plugin::instance();
            if ( isset( $builder->conditions ) && is_callable( [ $builder->conditions, 'all' ] ) ) {
                foreach ( $builder->conditions->all() as $condition ) {
                    if ( $condition instanceof \DynamicElementorExtension\Modules\Conditions\VisibilityCondition
                        || $condition instanceof \DynamicElementorExtension\Modules\Conditions\ThemeElementCondition ) {
                        ++$visibility_count;
                    }
                }
            }
            if ( method_exists( $builder, 'get_theme_builder' ) && class_exists( \Crocoblocks\Theme_Builder\Conditions\Manager::class ) ) {
                $placements = $builder->get_theme_builder()->get_conditions()->get_conditions();
                $placement_count = count( array_filter( $placements, static fn( $rule ) => $rule instanceof \DynamicElementorExtension\Modules\Conditions\ThemePlacementCondition ) );
            }
        }
        $widgets = WidgetManager::get_catalog();
        $enabled_widgets = array_diff_key( $widgets, array_filter( $options['disabled_widgets'] ?? [] ) );
        $registered_widgets = $elementor_ready ? \Elementor\Plugin::$instance->widgets_manager->get_widget_types() : [];
        $effective_widgets = array_intersect_key( $registered_widgets, $enabled_widgets );

        $rows = [
            [ 'setting' => 'Plugin version',                  'value' => defined( 'HW_ELE_DYNAMIC_VERSION' ) ? HW_ELE_DYNAMIC_VERSION : 'unknown' ],
            [ 'setting' => 'Elementor',                       'value' => defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : 'not active' ],
            [ 'setting' => 'Elementor Pro',                   'value' => defined( 'ELEMENTOR_PRO_VERSION' ) ? ELEMENTOR_PRO_VERSION : 'not active' ],
            [ 'setting' => 'AJAX query control (Pro picker)', 'value' => class_exists( '\ElementorPro\Modules\QueryControl\Module' ) ? 'available' : 'unavailable' ],
            [ 'setting' => 'WooCommerce',                     'value' => Dependencies::is_woocommerce_active() ? 'active' : 'inactive' ],
            [ 'setting' => 'WC Memberships',                  'value' => Dependencies::is_memberships_active() ? 'active' : 'inactive' ],
            [ 'setting' => 'WC Subscriptions',                'value' => Dependencies::is_subscriptions_active() ? 'active' : 'inactive' ],
            [ 'setting' => 'LearnDash',                       'value' => Dependencies::is_learndash_active() ? 'active' : 'inactive' ],
            [ 'setting' => 'JetEngine + Dynamic Visibility',  'value' => Dependencies::is_jetengine_active_and_visibility_enabled() ? 'active' : 'inactive' ],
            [ 'setting' => 'Tags enabled',                    'value' => (string) $enabled_count ],
            [ 'setting' => 'Tags effective (deps met)',       'value' => (string) $effective_count ],
            [ 'setting' => 'Tags available (catalog)',        'value' => (string) ( count( $catalog ) - count( $toolbar ) ) ],
            [ 'setting' => 'Toolbar options enabled',         'value' => (string) count( array_intersect_key( $selected, $toolbar ) ) ],
            [ 'setting' => 'Elementor tag switch',            'value' => $elementor ? 'on' : 'off' ],
            [ 'setting' => 'CrocoBuilder',                    'value' => defined( 'CROCOBLOCKS_VERSION' ) ? CROCOBLOCKS_VERSION : 'not active' ],
            [ 'setting' => 'CrocoBuilder tag switch',         'value' => $croco ? 'on' : 'off' ],
            [ 'setting' => 'CrocoBuilder visibility conditions', 'value' => (string) $visibility_count ],
            [ 'setting' => 'CrocoBuilder template conditions',   'value' => (string) $placement_count ],
            [ 'setting' => 'Elementor tags effective',        'value' => (string) ( $elementor && $elementor_ready ? $effective_count : 0 ) ],
            [ 'setting' => 'CrocoBuilder tags effective',     'value' => (string) ( $croco_ready ? $effective_count : 0 ) ],
            [ 'setting' => 'CrocoBuilder HTML variants',      'value' => (string) ( $croco_ready && defined( 'Crocoblocks\Dynamic\Token::OUTPUT_TRUSTED_HTML' ) ? count( array_intersect( array_keys( $eligible ), FormattedToken::TAGS ) ) : 0 ) ],
            [ 'setting' => 'Widgets enabled',                 'value' => (string) count( $enabled_widgets ) ],
            [ 'setting' => 'Widgets effective',               'value' => (string) count( array_filter( $effective_widgets, static fn( $widget ) => $widget->show_in_panel() ) ) ],
            [ 'setting' => 'Widgets in catalog',              'value' => (string) count( $widgets ) ],
        ];

        $format = \WP_CLI\Utils\get_flag_value( $assoc_args, 'format', 'table' );

        \WP_CLI\Utils\format_items( $format, $rows, [ 'setting', 'value' ] );
    }
}
