<?php

namespace DynamicElementorExtension\Modules\Callbacks;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class UnitConverter {

    /**
     * Registers the UnitConverter callback with JetEngine.
     */
    public static function register() {
        // JetEngine calls the stored key as a global PHP function.
        if ( ! function_exists( 'unit_converter' ) ) {
            require_once __DIR__ . '/unit-converter-callback.php';
        }

        add_filter( 'jet-engine/listings/allowed-callbacks', [ __CLASS__, 'add_measurement_callback' ] );
        add_filter( 'jet-engine/listing/dynamic-field/callback-args', [ __CLASS__, 'add_measurement_callback_args' ], 10, 4 );
        add_filter( 'jet-engine/listings/allowed-callbacks-args', [ __CLASS__, 'add_measurement_callback_controls' ] );
    }

    public static function add_measurement_callback( $callbacks ) {
        $callbacks['unit_converter'] = 'Convert units';
        return $callbacks;
    }

    public static function add_measurement_callback_controls( $args ) {
        $unit_options = [
            'mm'   => esc_html__( 'Millimeters (mm)', 'hw-ele-woo-dynamic' ),
            'cm'   => esc_html__( 'Centimeters (cm)', 'hw-ele-woo-dynamic' ),
            'm'    => esc_html__( 'Meters (m)', 'hw-ele-woo-dynamic' ),
            'km'   => esc_html__( 'Kilometers (km)', 'hw-ele-woo-dynamic' ),
            'in'   => esc_html__( 'Inches (in)', 'hw-ele-woo-dynamic' ),
            'ft'   => esc_html__( 'Feet (ft)', 'hw-ele-woo-dynamic' ),
            'yd'   => esc_html__( 'Yards (yd)', 'hw-ele-woo-dynamic' ),
            'mile' => esc_html__( 'Miles', 'hw-ele-woo-dynamic' ),
            'ml'   => esc_html__( 'Milliliters (ml)', 'hw-ele-woo-dynamic' ),
            'dl'   => esc_html__( 'Deciliters (dl)', 'hw-ele-woo-dynamic' ),
            'l'    => esc_html__( 'Liters (l)', 'hw-ele-woo-dynamic' ),
            'g'    => esc_html__( 'Grams (g)', 'hw-ele-woo-dynamic' ),
            'dkg'  => esc_html__( 'Dekagrams (dkg)', 'hw-ele-woo-dynamic' ),
            'kg'   => esc_html__( 'Kilograms (kg)', 'hw-ele-woo-dynamic' ),
            'lb'   => esc_html__( 'Pounds (lb)', 'hw-ele-woo-dynamic' ),
            'byte' => esc_html__( 'Bytes', 'hw-ele-woo-dynamic' ),
            'mb'   => esc_html__( 'Megabytes (MB)', 'hw-ele-woo-dynamic' ),
            'gb'   => esc_html__( 'Gigabytes (GB)', 'hw-ele-woo-dynamic' ),
            'w'    => esc_html__( 'Watts (W)', 'hw-ele-woo-dynamic' ),
            'kw'   => esc_html__( 'Kilowatts (kW)', 'hw-ele-woo-dynamic' ),
            'mw'   => esc_html__( 'Megawatts (MW)', 'hw-ele-woo-dynamic' ),
            'gw'   => esc_html__( 'Gigawatts (GW)', 'hw-ele-woo-dynamic' ),
            'v'    => esc_html__( 'Volts (V)', 'hw-ele-woo-dynamic' ),
            'kmph' => esc_html__( 'Kilometers per hour (km/h)', 'hw-ele-woo-dynamic' ),
            'mph'  => esc_html__( 'Miles per hour (mph)', 'hw-ele-woo-dynamic' ),
            's'    => esc_html__( 'Seconds (s)', 'hw-ele-woo-dynamic' ),
            'min'  => esc_html__( 'Minutes (min)', 'hw-ele-woo-dynamic' ),
            'h'    => esc_html__( 'Hours (h)', 'hw-ele-woo-dynamic' ),
            'd'    => esc_html__( 'Days (d)', 'hw-ele-woo-dynamic' ),
            'c'    => esc_html__( 'Celsius (°C)', 'hw-ele-woo-dynamic' ),
            'k'    => esc_html__( 'Kelvin (K)', 'hw-ele-woo-dynamic' ),
            'f'    => esc_html__( 'Fahrenheit (°F)', 'hw-ele-woo-dynamic' ),
        ];

        $args['source_measurement_unit'] = [
            'label'   => esc_html__( 'Source Measurement Unit', 'hw-ele-woo-dynamic' ),
            'type'    => 'select',
            'default' => 'cm',
            'options' => $unit_options,
            'condition' => [
                'dynamic_field_filter' => 'yes',
                'filter_callback'      => [ 'unit_converter' ],
            ],
        ];

        $args['target_measurement_unit'] = [
            'label'   => esc_html__( 'Target Measurement Unit', 'hw-ele-woo-dynamic' ),
            'type'    => 'select',
            'default' => 'cm',
            'options' => $unit_options,
            'condition' => [
                'dynamic_field_filter' => 'yes',
                'filter_callback'      => [ 'unit_converter' ],
            ],
        ];

        $args['custom_format'] = [
            'label'   => esc_html__( 'Custom Format', 'hw-ele-woo-dynamic' ),
            'type'    => 'switcher',
            'default' => '',
            'return_value' => 'yes',
            'condition' => [
                'dynamic_field_filter' => 'yes',
                'filter_callback'      => [ 'unit_converter' ],
            ],
        ];

        $args['hide_unit'] = [
            'label'   => esc_html__( 'Hide Unit', 'hw-ele-woo-dynamic' ),
            'type'    => 'switcher',
            'default' => '',
            'return_value' => 'yes',
            'condition' => [
                'dynamic_field_filter' => 'yes',
                'filter_callback'      => [ 'unit_converter' ],
                'custom_format'        => 'yes',
            ],
        ];

        $args['decimal_point'] = [
            'label'       => esc_html__( 'Decimal Point', 'hw-ele-woo-dynamic' ),
            'type'        => 'text',
            'default'     => '.',
            'condition'   => [
                'dynamic_field_filter' => 'yes',
                'filter_callback'      => [ 'unit_converter' ],
                'custom_format'        => 'yes',
            ],
        ];

        $args['thousand_separator'] = [
            'label'       => esc_html__( 'Thousand Separator', 'hw-ele-woo-dynamic' ),
            'type'        => 'text',
            'default'     => ',',
            'condition'   => [
                'dynamic_field_filter' => 'yes',
                'filter_callback'      => [ 'unit_converter' ],
                'custom_format'        => 'yes',
            ],
        ];

        $args['decimal_points'] = [
            'label'       => esc_html__( 'Decimal Points', 'hw-ele-woo-dynamic' ),
            'type'        => 'number',
            'default'     => 0,
            'min'         => 0,
            'max'         => self::MAX_DECIMALS,
            'condition'   => [
                'dynamic_field_filter' => 'yes',
                'filter_callback'      => [ 'unit_converter' ],
                'custom_format'        => 'yes',
            ],
        ];

        return $args;
    }

    public static function add_measurement_callback_args( $args, $callback, $settings = [], $widget = null ) {
        if ( 'unit_converter' === $callback ) {
            if ( isset( $args[0] ) && ! empty( $settings['filter_callbacks'] ) ) {
                $base = $widget instanceof \Jet_Engine_Render_Dynamic_Field ? $widget->get_settings() : [];
                $args[0] = self::read_previous_conversion( $args[0], $settings, $base );
            }
            $args[] = $settings['source_measurement_unit'] ?? 'cm';
            $args[] = $settings['target_measurement_unit'] ?? 'cm';
            $args[] = $settings['custom_format'] ?? false;
            $args[] = $settings['hide_unit'] ?? false;
            $args[] = $settings['decimal_point'] ?? '.';
            $args[] = $settings['thousand_separator'] ?? ',';
            $args[] = $settings['decimal_points'] ?? 0;
        }
        return $args;
    }

    /** In a callback chain JetEngine passes the previous field's displayed text to the next row. */
    private static function read_previous_conversion( $value, array $settings, array $base ) {
        if ( ! is_string( $value ) || ! is_array( $settings['filter_callbacks'] ) ) {
            return $value;
        }
        $previous = [];
        foreach ( $settings['filter_callbacks'] as $row ) {
            if ( ! is_array( $row ) ) {
                return $value;
            }
            // JetEngine overlays the active repeater row, including its _id, on the field settings.
            if ( array_replace( $settings, $row ) === $settings ) {
                if ( 'unit_converter' !== ( $previous['filter_callback'] ?? '' ) ) {
                    return $value;
                }
                $format = array_replace( $base, $previous );
                if ( ! filter_var( $format['custom_format'] ?? false, FILTER_VALIDATE_BOOLEAN ) ) {
                    return $value;
                }
                $group = $format['thousand_separator'] ?? ',';
                $decimal = $format['decimal_point'] ?? '.';
                if ( ! is_string( $group ) || ! is_string( $decimal ) || $group === $decimal ) {
                    return $value;
                }
                $value = html_entity_decode( $value, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
                if ( '' !== $group ) {
                    $value = str_replace( $group, '', $value );
                }
                return '' !== $decimal ? str_replace( $decimal, '.', $value ) : $value;
            }
            $previous = $row;
        }
        return $value;
    }

    /** Number of base units in one unit. Data sizes use decimal MB and GB. */
    private const UNIT_GROUPS = [
        [ 'mm' => 0.001, 'cm' => 0.01, 'm' => 1, 'km' => 1000, 'in' => 0.0254, 'ft' => 0.3048, 'yd' => 0.9144, 'mile' => 1609.344 ],
        [ 'ml' => 1, 'dl' => 100, 'l' => 1000 ],
        [ 'g' => 1, 'dkg' => 10, 'kg' => 1000, 'lb' => 453.59237 ],
        [ 'byte' => 1, 'mb' => 1000000, 'gb' => 1000000000 ],
        [ 'w' => 1, 'kw' => 1000, 'mw' => 1000000, 'gw' => 1000000000 ],
        [ 'v' => 1 ],
        [ 'kmph' => 1, 'mph' => 1.609344 ],
        [ 's' => 1, 'min' => 60, 'h' => 3600, 'd' => 86400 ],
    ];

    private const MAX_DECIMALS = 100;

    public static function unit_converter( $field_value = null, $source_unit = 'cm', $target_unit = 'cm', $custom_format = false, $hide_unit = false, $decimal_point = '.', $thousand_separator = ',', $decimal_points = 0 ) {
        global $original_field_value;
        $original_field_value = $field_value;

        if ( ! is_scalar( $field_value ) || is_bool( $field_value ) ) {
            return '';
        }
        // A field may include a unit, a currency prefix or a space-grouped amount.
        $number = trim( (string) $field_value );
        if ( ! is_numeric( $number ) ) {
            $number = preg_replace( '/(?<=\d)[\x20\x{00a0}\x{202f}](?=\d{3}(?:\D|$))/u', '', $number );
            if ( null === $number || ! preg_match( '/^[^\d.,+\-]*([+-]?(?:\d+(?:[.,]\d*)?|[.,]\d+)(?:[eE][+-]?\d+)?)\s*[^\d.,+\-]*$/uD', $number, $parts ) ) {
                return '';
            }
            $number = str_replace( ',', '.', $parts[1] );
        }
        $value = (float) $number;
        if ( ! is_string( $source_unit ) || ! is_string( $target_unit ) ) {
            return 'Invalid conversion';
        }
        $converted = self::convert( $value, $source_unit, $target_unit );
        if ( null === $converted ) {
            return 'Invalid conversion';
        }
        if ( ! is_finite( $converted ) ) {
            return '';
        }

        if ( filter_var( $custom_format, FILTER_VALIDATE_BOOLEAN ) ) {
            $precision = is_numeric( $decimal_points ) ? max( 0, min( self::MAX_DECIMALS, (int) $decimal_points ) ) : 0;
            $converted = number_format( $converted, $precision, is_string( $decimal_point ) ? $decimal_point : '.', is_string( $thousand_separator ) ? $thousand_separator : ',' );
            $converted = esc_html( $converted );
            if ( filter_var( $hide_unit, FILTER_VALIDATE_BOOLEAN ) ) {
                return $converted;
            }
        }
        return $converted . ' ' . $target_unit;
    }

    private static function convert( float $value, string $source, string $target ): ?float {
        foreach ( self::UNIT_GROUPS as $factors ) {
            if ( isset( $factors[ $source ], $factors[ $target ] ) ) {
                return $value * ( $factors[ $source ] / $factors[ $target ] );
            }
        }

        $temperatures = [ 'c', 'f', 'k' ];
        if ( ! in_array( $source, $temperatures, true ) || ! in_array( $target, $temperatures, true ) ) {
            return null;
        }
        if ( $source === $target ) {
            return $value;
        }
        $celsius = match ( $source ) {
            'f' => ( $value - 32 ) * 5 / 9,
            'k' => $value - 273.15,
            default => $value,
        };
        return match ( $target ) {
            'f' => $celsius * 9 / 5 + 32,
            'k' => $celsius + 273.15,
            default => $celsius,
        };
    }
}
