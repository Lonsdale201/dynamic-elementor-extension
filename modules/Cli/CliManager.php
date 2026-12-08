<?php

namespace DynamicElementorExtension\Modules\Cli;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Registers the plugin's WP-CLI commands.
 *
 * The loader calls this only under WP-CLI.
 */
final class CliManager {

    public static function register(): void {
        \WP_CLI::add_command( 'dynamic-ext', RootCommand::class );
        \WP_CLI::add_command( 'dynamic-ext tags', TagsCommand::class );
        \WP_CLI::add_command( 'dynamic-ext settings', SettingsCommand::class );
        \WP_CLI::add_command( 'dynamic-ext widgets', new SwitchesCommand( 'widgets' ) );
        \WP_CLI::add_command( 'dynamic-ext builders', new SwitchesCommand( 'builders' ) );
    }
}
