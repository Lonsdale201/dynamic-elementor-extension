<?php

namespace DynamicElementorExtension\Modules;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** The admin and the CLI edit the same legacy option. */
final class SettingsStore {
    public const OPTION = 'dynamic_extension_settings';

    public const BUILDERS = [ 'elementor' => true, 'crocobuilder' => false ];

    public static function builder_enabled( string $name, ?array $options = null ): bool {
        $options ??= (array) get_option( self::OPTION, [] );
        return (bool) ( $options[ 'enable_' . $name ] ?? self::BUILDERS[ $name ] );
    }

    public static function read() {
        $options = get_option( self::OPTION, [] );
        if ( ! is_array( $options )
            || ( isset( $options['enabled_tags'] ) && ! is_array( $options['enabled_tags'] ) )
            || ( isset( $options['disabled_widgets'] ) && ! is_array( $options['disabled_widgets'] ) ) ) {
            return new \WP_Error( 'dee_invalid_option', __( 'The stored settings could not be read.', 'hw-ele-woo-dynamic' ), [ 'status' => 409 ] );
        }
        return $options;
    }

    /** Pass the current options to the edit callback and persist its result under one core lock. */
    public static function update( callable $edit ) {
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        $deadline = microtime( true ) + 3;
        while ( ! \WP_Upgrader::create_lock( self::OPTION, 300 ) ) {
            if ( microtime( true ) >= $deadline ) {
                return new \WP_Error( 'dee_busy', __( 'Another save is in progress. Try again.', 'hw-ele-woo-dynamic' ), [ 'status' => 503 ] );
            }
            usleep( 50000 );
        }

        try {
            // Another request may have committed after the bootstrap read these caches.
            wp_cache_delete( self::OPTION, 'options' );
            wp_cache_delete( 'alloptions', 'options' );
            wp_cache_delete( 'notoptions', 'options' );
            $original = self::read();
            if ( is_wp_error( $original ) ) {
                return $original;
            }
            $next = $edit( $original );
            if ( is_wp_error( $next ) ) {
                return $next;
            }
            if ( $next !== $original && ! update_option( self::OPTION, $next ) && get_option( self::OPTION ) !== $next ) {
                return new \WP_Error( 'dee_save_failed', __( 'WordPress could not save the settings.', 'hw-ele-woo-dynamic' ), [ 'status' => 500 ] );
            }
            if ( self::builder_enabled( 'elementor', $original ) !== self::builder_enabled( 'elementor', $next )
                || ( $original['disabled_widgets'] ?? [] ) != ( $next['disabled_widgets'] ?? [] ) ) {
                Widgets\WidgetManager::clear_widget_cache();
            }
            return true;
        } finally {
            \WP_Upgrader::release_lock( self::OPTION );
        }
    }
}
