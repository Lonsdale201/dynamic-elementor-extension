<?php
namespace DynamicElementorExtension\Modules\Cli;

use DynamicElementorExtension\Modules\SettingsStore;
use DynamicElementorExtension\Modules\Widgets\WidgetManager;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** List and manage the plugin's widget or dynamic tag builder switches. */
final class SwitchesCommand {
    private string $group;

    public function __construct( string $group ) {
        $this->group = $group;
    }

    /** @return array<string,array{key:string,label:string,available:bool}> */
    private function catalog(): array {
        $catalog = [];
        if ( 'builders' === $this->group ) {
            foreach ( SettingsStore::BUILDERS as $name => $default ) {
                $catalog[ $name ] = [
                    'key' => 'enable_' . $name,
                    'label' => 'elementor' === $name ? 'Elementor' : 'CrocoBuilder',
                    'available' => Support::builder_available( $name ),
                ];
            }
            return $catalog;
        }
        foreach ( WidgetManager::get_catalog() as $name => $widget ) {
            $catalog[ $name ] = [
                'key' => $name,
                'label' => $widget['label'],
                'available' => Support::builder_available( 'elementor' ) && ( $widget['available'] ?? true ),
            ];
        }
        return $catalog;
    }

    /**
     * Lists switches, stored preferences and dependency availability.
     *
     * ## OPTIONS
     *
     * [--enabled]
     * : Only list enabled switches.
     *
     * [--available]
     * : Only list switches whose dependencies are loaded.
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
        $options = Support::get_settings();
        $id = 'builders' === $this->group ? 'builder' : 'widget';
        $only_enabled = Support::flag( $assoc_args, 'enabled' );
        $only_available = Support::flag( $assoc_args, 'available' );
        $rows = [];
        foreach ( $this->catalog() as $name => $item ) {
            $enabled = 'builder' === $id ? SettingsStore::builder_enabled( $name, $options ) : empty( $options['disabled_widgets'][ $name ] );
            if ( ( $only_enabled && ! $enabled ) || ( $only_available && ! $item['available'] ) ) {
                continue;
            }
            $rows[] = [ $id => $name, 'label' => $item['label'], 'enabled' => $enabled ? 'yes' : 'no', 'available' => $item['available'] ? 'yes' : 'no' ];
        }
        \WP_CLI\Utils\format_items( $assoc_args['format'] ?? 'table', $rows, [ $id, 'label', 'enabled', 'available' ] );
    }

    /**
     * Enables one or more switches.
     *
     * ## OPTIONS
     *
     * [<name>...]
     * : Identifiers from list.
     *
     * [--all]
     * : Select all switches in this group.
     *
     * [--dry-run]
     * : Validate without writing.
     */
    public function enable( array $args, array $assoc_args ): void {
        $this->toggle( $args, $assoc_args, true );
    }

    /**
     * Disables one or more switches.
     *
     * ## OPTIONS
     *
     * [<name>...]
     * : Identifiers from list.
     *
     * [--all]
     * : Select all switches in this group.
     *
     * [--dry-run]
     * : Validate without writing.
     */
    public function disable( array $args, array $assoc_args ): void {
        $this->toggle( $args, $assoc_args, false );
    }

    private function toggle( array $args, array $assoc_args, bool $enabled ): void {
        $catalog = $this->catalog();
        $all = Support::flag( $assoc_args, 'all' );
        if ( $all && $args ) {
            \WP_CLI::error( 'Choose names or --all.' );
        }
        $names = $all ? array_keys( $catalog ) : $args;
        if ( ! $names ) {
            \WP_CLI::error( 'Provide at least one name, or use --all.' );
        }
        $values = [];
        foreach ( $names as $name ) {
            if ( ! isset( $catalog[ $name ] ) ) {
                \WP_CLI::error( "Unknown name in {$this->group}: {$name}" );
            }
            $values[ $catalog[ $name ]['key'] ] = $enabled;
        }
        Support::set_fields( $values, Support::flag( $assoc_args, 'dry-run' ) );
    }
}
