<?php

namespace DynamicElementorExtension\Modules\Cli;

use DynamicElementorExtension\Modules\DynamicSettings;
use DynamicElementorExtension\Modules\SettingsStore;
use DynamicElementorExtension\Modules\Widgets\WidgetManager;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Discover, read, edit and transfer the Dynamic Elements settings.
 */
final class SettingsCommand {

    /**
     * Lists every admin setting, its current value, type, default and group.
     *
     * ## OPTIONS
     *
     * [--group=<group>]
     * : Limit to a section such as widgets, builders or woo_extras.
     *
     * [--format=<format>]
     * : Output format.
     * ---
     * default: table
     * options: [table, csv, json, yaml, count]
     * ---
     *
     * @subcommand list
     */
    public function list_( array $args, array $assoc_args ): void {
        $fields = DynamicSettings::get_fields( true );
        $values = DynamicSettings::get_values( Support::get_settings(), $fields );
        $format = $assoc_args['format'] ?? 'table';
        $text_output = in_array( $format, [ 'table', 'csv' ], true );
        $rows = [];
        foreach ( $fields as $key => $field ) {
            if ( isset( $assoc_args['group'] ) && $field['section'] !== $assoc_args['group'] ) {
                continue;
            }
            $toggle = 'toggle' === $field['type'];
            $default = Support::default_value( $key, $field );
            $rows[] = [
                'key' => $key, 'group' => $field['section'], 'label' => $field['label'],
                'type' => $toggle ? 'boolean' : 'text',
                'value' => $toggle && $text_output ? wp_json_encode( $values[ $key ] ) : $values[ $key ],
                'default' => $toggle && $text_output ? wp_json_encode( $default ) : $default,
            ];
        }
        \WP_CLI\Utils\format_items( $format, $rows, [ 'key', 'group', 'label', 'type', 'value', 'default' ] );
    }

    /**
     * Prints a setting as plain text, or a switch as true or false.
     *
     * ## OPTIONS
     *
     * <key>
     * : Field key from settings list.
     */
    public function get( array $args ): void {
        $key = $args[0];
        $field = $this->field( $key );
        $value = DynamicSettings::get_values( Support::get_settings(), [ $key => $field ] )[ $key ];
        \WP_CLI::line( is_bool( $value ) ? wp_json_encode( $value ) : $value );
    }

    /**
     * Sets one admin field, including account HTML, widgets and builder switches.
     *
     * ## OPTIONS
     *
     * <key>
     * : Field key from settings list.
     *
     * <value>
     * : Text or HTML for text fields. Switches accept true, false, yes, no, 1 or 0.
     *
     * [--dry-run]
     * : Validate without writing.
     */
    public function set( array $args, array $assoc_args ): void {
        [ $key, $value ] = $args;
        $field = $this->field( $key );
        Support::set_fields( [ $key => 'toggle' === $field['type'] ? Support::boolean( $value ) : $value ], Support::flag( $assoc_args, 'dry-run' ) );
    }

    /**
     * Restores one field to its default.
     *
     * ## OPTIONS
     *
     * <key>
     * : Field key from settings list.
     *
     * [--dry-run]
     * : Validate without writing.
     */
    public function reset( array $args, array $assoc_args ): void {
        $key = $args[0];
        Support::set_fields( [ $key => Support::default_value( $key, $this->field( $key ) ) ], Support::flag( $assoc_args, 'dry-run' ) );
    }

    private function field( string $key ): array {
        $fields = DynamicSettings::get_fields( true );
        if ( ! isset( $fields[ $key ] ) ) {
            \WP_CLI::error( "Unknown setting: {$key}" );
        }
        return $fields[ $key ];
    }

    /**
     * Exports the plugin settings (dynamic_extension_settings) as JSON.
     *
     * ## OPTIONS
     *
     * [--file=<path>]
     * : Write JSON to this file instead of stdout.
     *
     * ## EXAMPLES
     *
     *     wp dynamic-ext settings export > settings.json
     *     wp dynamic-ext settings export --file=settings.json
     *
     * @when after_wp_load
     */
    public function export( array $args, array $assoc_args ): void {
        $settings = Support::get_settings();
        $settings['enabled_tags'] ??= [];
        $settings['disabled_widgets'] ??= [];
        foreach ( DynamicSettings::get_text_field_keys() as $key ) {
            $settings[ $key ] ??= '';
        }
        foreach ( array_keys( SettingsStore::BUILDERS ) as $builder ) {
            $settings[ 'enable_' . $builder ] = SettingsStore::builder_enabled( $builder, $settings );
        }

        $json = wp_json_encode( $settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
        if ( false === $json ) {
            \WP_CLI::error( 'Failed to encode settings to JSON.' );
        }

        $file = (string) \WP_CLI\Utils\get_flag_value( $assoc_args, 'file', '' );

        if ( '' !== $file ) {
            if ( false === file_put_contents( $file, $json ) ) {
                \WP_CLI::error( "Cannot write to file: {$file}" );
            }
            \WP_CLI::success( sprintf( 'Exported %d setting key(s) to %s.', count( $settings ), $file ) );
            return;
        }

        // Raw JSON to stdout (WP_CLI::line adds no prefix, so it pipes cleanly).
        \WP_CLI::line( $json );
    }

    /**
     * Imports plugin settings from a JSON file, merging over current settings.
     *
     * enabled_tags from the file is filtered against the catalog (unknown keys
     * are dropped with a warning) and the HTML text fields are run through
     * wp_kses_post. Other existing option keys are preserved.
     *
     * ## OPTIONS
     *
     * <file>
     * : Path to a JSON file produced by `settings export`.
     *
     * [--yes]
     * : Skip the confirmation prompt.
     *
     * [--dry-run]
     * : Validate the import and report its contents without writing.
     *
     * ## EXAMPLES
     *
     *     wp dynamic-ext settings import settings.json
     *     wp dynamic-ext settings import settings.json --yes
     *
     * @when after_wp_load
     */
    public function import( array $args, array $assoc_args ): void {
        [ $file ] = $args;

        if ( ! is_readable( $file ) ) {
            \WP_CLI::error( "Cannot read file: {$file}" );
        }

        $object = json_decode( (string) file_get_contents( $file ) );
        if ( ! is_object( $object ) ) {
            \WP_CLI::error( 'Invalid JSON: expected an object of settings.' );
        }
        $data = get_object_vars( $object );

        $catalog   = DynamicSettings::get_flat_tag_catalog();
        $sanitized = [];
        $dropped   = 0;

        if ( array_key_exists( 'enabled_tags', $data ) ) {
            if ( ! is_object( $data['enabled_tags'] ) && [] !== $data['enabled_tags'] ) {
                \WP_CLI::error( 'Expected enabled_tags to be a map of tag names.' );
            }
            $sanitized['enabled_tags'] = [];
            foreach ( $data['enabled_tags'] as $full_id => $value ) {
                if ( ! isset( $catalog[ $full_id ] ) ) {
                    $dropped++;
                    continue;
                }
                if ( ! in_array( $value, [ '1', 1, true, '0', 0, false ], true ) ) {
                    \WP_CLI::error( "Invalid switch value for tag: {$full_id}" );
                }
                if ( ! empty( $value ) ) {
                    $sanitized['enabled_tags'][ $full_id ] = '1'; // disabled tags are simply omitted
                }
            }
        }

        foreach ( array_keys( SettingsStore::BUILDERS ) as $builder ) {
            $key = 'enable_' . $builder;
            if ( array_key_exists( $key, $data ) ) {
                if ( ! is_bool( $data[ $key ] ) ) {
                    \WP_CLI::error( 'Expected a boolean builder switch.' );
                }
                $sanitized[ $key ] = $data[ $key ];
            }
        }
        $text_fields = 0;
        if ( array_key_exists( 'disabled_widgets', $data ) ) {
            if ( ! is_object( $data['disabled_widgets'] ) && [] !== $data['disabled_widgets'] ) {
                \WP_CLI::error( 'Expected disabled_widgets to be a map of widget names.' );
            }
            $known_widgets = WidgetManager::get_catalog();
            $sanitized['disabled_widgets'] = [];
            foreach ( $data['disabled_widgets'] as $name => $disabled ) {
                if ( ! isset( $known_widgets[ $name ] ) || ! in_array( $disabled, [ '1', 1, true, '0', 0, false ], true ) ) {
                    \WP_CLI::error( 'Unknown widget name or invalid disabled_widgets value.' );
                }
                if ( in_array( $disabled, [ '1', 1, true ], true ) ) {
                    $sanitized['disabled_widgets'][ $name ] = '1';
                }
            }
        }
        foreach ( DynamicSettings::get_text_field_keys() as $field ) {
            if ( array_key_exists( $field, $data ) ) {
                if ( ! is_string( $data[ $field ] ) ) {
                    \WP_CLI::error( "Expected text for {$field}." );
                }
                $sanitized[ $field ] = wp_kses_post( $data[ $field ] );
                $text_fields++;
            }
        }

        $enabled_in_import = isset( $sanitized['enabled_tags'] ) ? count( $sanitized['enabled_tags'] ) : 0;

        $summary = [];
        if ( isset( $sanitized['enabled_tags'] ) ) {
            $summary[] = sprintf( '%d selected tag/toolbar switch(es)', $enabled_in_import );
        }
        if ( isset( $sanitized['disabled_widgets'] ) ) {
            $summary[] = sprintf( '%d disabled widget(s)', count( $sanitized['disabled_widgets'] ) );
        }
        foreach ( SettingsStore::BUILDERS as $builder => $default ) {
            if ( isset( $sanitized[ 'enable_' . $builder ] ) ) {
                $summary[] = $builder . '=' . ( $sanitized[ 'enable_' . $builder ] ? 'on' : 'off' );
            }
        }
        if ( $text_fields ) {
            $summary[] = sprintf( '%d account text field(s)', $text_fields );
        }
        \WP_CLI::log( 'Import preview: ' . ( $summary ? implode( ', ', $summary ) : 'no supplied settings' ) . '.' );
        if ( $dropped ) {
            \WP_CLI::warning( sprintf( 'Skipped %d unknown tag key(s).', $dropped ) );
        }

        $ignored = array_diff( array_keys( $data ), array_keys( $sanitized ) );
        if ( $ignored ) {
            \WP_CLI::warning( 'Skipped unknown settings: ' . implode( ', ', $ignored ) );
        }
        if ( Support::flag( $assoc_args, 'dry-run' ) ) {
            Support::get_settings();
            \WP_CLI::success( 'Dry run. No settings were written.' );
            return;
        }
        \WP_CLI::confirm( 'Apply the supplied settings? Omitted fields keep their current values.', $assoc_args );

        // Merge so unrelated existing keys survive; enabled_tags & text fields come from the file.
        Support::update_settings( static fn( $current ) => array_merge( $current, $sanitized ) );

        \WP_CLI::success( 'Settings imported.' );
    }
}
