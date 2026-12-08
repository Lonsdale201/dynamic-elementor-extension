<?php

namespace DynamicElementorExtension\Modules\Cli;

use DynamicElementorExtension\Modules\DynamicSettings;
use DynamicElementorExtension\Modules\SettingsStore;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Shared, side-effect-light helpers for the WP-CLI commands.
 *
 * All plugin state lives in the single `dynamic_extension_settings` option;
 * these helpers read/write it without going through the admin Settings API
 * sanitiser (which is form-shaped and would drop unrelated keys). Writes are
 * always read-modify-write of the whole option so unrelated keys are preserved.
 */
final class Support {

    public const OPTION = SettingsStore::OPTION;

    /**
     * @return array<string,mixed>
     */
    public static function get_settings(): array {
        $options = SettingsStore::read();
        if ( is_wp_error( $options ) ) {
            \WP_CLI::error( $options->get_error_message() );
        }
        return $options;
    }

    /**
     * @param callable $edit Apply changes to the latest stored option.
     */
    public static function update_settings( callable $edit ): void {
        $result = SettingsStore::update( $edit );
        if ( is_wp_error( $result ) ) {
            \WP_CLI::error( $result->get_error_message() );
        }
    }

    /**
     * Current enabled-tags map ( "{section}_{tag_id}" => "1" ).
     *
     * @return array<string,mixed>
     */
    public static function get_enabled_tags(): array {
        $opt = self::get_settings();

        return ( isset( $opt['enabled_tags'] ) && is_array( $opt['enabled_tags'] ) )
            ? $opt['enabled_tags']
            : [];
    }

    /** Prepare the same field edits as the admin against the latest stored values. */
    public static function set_fields( array $values, bool $dry_run ): void {
        $edit = static function ( $options ) use ( $values ) {
            $fields = array_intersect_key( DynamicSettings::get_fields( true ), $values );
            $current = DynamicSettings::get_values( $options, $fields );
            $changes = [];
            foreach ( $values as $key => $value ) {
                $changes[ $key ] = [ 'from' => $current[ $key ] ?? null, 'to' => $value ];
            }
            return DynamicSettings::apply_changes( $options, $changes, true );
        };
        if ( $dry_run ) {
            $prepared = $edit( self::get_settings() );
            if ( is_wp_error( $prepared ) ) {
                \WP_CLI::error( $prepared->get_error_message() );
            }
            \WP_CLI::success( 'Dry run. No settings were written.' );
            return;
        }
        self::update_settings( $edit );
        \WP_CLI::success( 'Settings saved.' );
    }

    public static function default_value( string $key, array $field ) {
        if ( 'builders' === $field['section'] ) {
            return SettingsStore::BUILDERS[ substr( $key, 7 ) ];
        }
        return 'text' === $field['type'] ? '' : 'widgets' === $field['section'];
    }

    public static function boolean( $value ): bool {
        if ( is_bool( $value ) ) {
            return $value;
        }
        $values = [ 'true' => true, 'yes' => true, '1' => true, 'false' => false, 'no' => false, '0' => false ];
        $key = strtolower( (string) $value );
        if ( ! array_key_exists( $key, $values ) ) {
            \WP_CLI::error( 'Expected true, false, yes, no, 1 or 0.' );
        }
        return $values[ $key ];
    }

    public static function flag( array $args, string $key ): bool {
        return array_key_exists( $key, $args ) && self::boolean( $args[ $key ] );
    }

    public static function builder_available( string $name ): bool {
        if ( 'elementor' === $name ) {
            return \DynamicElementorExtension\Loader::instance()->elementor_initialized();
        }
        return interface_exists( \Crocoblocks\Dynamic\Token_Provider::class ) && class_exists( \Crocoblocks\Dynamic\Registry::class );
    }
}
