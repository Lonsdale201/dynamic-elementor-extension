<?php

namespace DynamicElementorExtension\Modules\Conditions;

/** Predicates shared by the JetEngine and CrocoBuilder visibility integrations. */
final class GeneralVisibility {
    public static function check_url_path(array $args): bool {
        $raw_value = isset( $args['value'] ) ? (string) $args['value'] : '';
        $current_url = isset( $_SERVER['REQUEST_URI'] )
            ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) )
            : '';

        $type = isset( $args['type'] ) ? $args['type'] : 'show';

        $needle_list = preg_split( '/[\r\n,]+/', $raw_value );
        if ( ! is_array( $needle_list ) || empty( array_filter( $needle_list, 'strlen' ) ) ) {
            $needle_list = [ $raw_value ];
        }

        $needle_list = array_filter(
            array_map(
                static function ( $needle ) {
                    $needle = trim( (string) $needle );
                    return '' !== $needle ? sanitize_text_field( $needle ) : '';
                },
                $needle_list
            )
        );

        $is_param_present = false;
        foreach ( $needle_list as $needle ) {
            if ( false !== strpos( $current_url, $needle ) ) {
                $is_param_present = true;
                break;
            }
        }

        return ( 'hide' === $type ) ? ! $is_param_present : $is_param_present;
    }

    public static function is_front_page(array $args, ?\WP_Post $post): bool {
        if (!$post) {
            return false;
        }

        $front_page_id = get_option('page_on_front');
        $current_page_id = $post->ID;
        $is_front_page = ($front_page_id == $current_page_id);

        $type = isset($args['type']) ? $args['type'] : 'show';

        return ('hide' === $type) ? !$is_front_page : $is_front_page;
    }

    public static function user_registered_date_visibility(array $args): bool {
        $current_user = wp_get_current_user();
        if ( ! $current_user || 0 === $current_user->ID ) {
            return false;
        }

        $registered_date = strtotime( $current_user->user_registered );
        $unit = isset( $args['condition_settings']['time_unit'] ) ? $args['condition_settings']['time_unit'] : 'hours';
        $value = isset( $args['condition_settings']['value'] ) ? intval( $args['condition_settings']['value'] ) : 0;

        switch ( $unit ) {
            case 'days':
                $time_offset = $value * DAY_IN_SECONDS;
                break;
            case 'months':
                $time_offset = $value * 30 * DAY_IN_SECONDS;
                break;
            case 'years':
                $time_offset = $value * 365 * DAY_IN_SECONDS;
                break;
            default: // hours
                $time_offset = $value * HOUR_IN_SECONDS;
                break;
        }

        $target_time = $registered_date + $time_offset;
        $current_time = current_time( 'timestamp' );
        $type = isset( $args['type'] ) ? $args['type'] : 'show';

        return ( 'hide' === $type )
            ? $current_time < $target_time
            : $current_time >= $target_time;
    }
}
