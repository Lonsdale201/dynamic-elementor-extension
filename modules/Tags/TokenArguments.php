<?php
namespace DynamicElementorExtension\Modules\Tags;

/** Convert tag controls to CrocoBuilder authoring metadata and validate saved expression arguments separately. */
final class TokenArguments {
    public static function schema( array $controls ): array {
        $schema = [];
        foreach ( $controls as $key => $control ) {
            $type = $control['type'];
            $field = [ 'label' => $control['label'], 'type' => 'number' === $type ? 'number' : 'string' ];
            if ( 'switcher' === $type ) {
                // Use the actual switch values so conditions compare identically in both editors.
                $field['options'] = [ 'no' => $control['label_off'] ?? __( 'No', 'hw-ele-woo-dynamic' ),
                    'yes' => $control['label_on'] ?? __( 'Yes', 'hw-ele-woo-dynamic' ) ];
                $field['default'] = 'yes' === ( $control['default'] ?? '' ) ? 'yes' : 'no';
            } elseif ( in_array( $type, [ 'select', 'select2' ], true ) && isset( $control['options'] ) ) {
                $field['options'] = (object) $control['options'];
                if ( ! empty( $control['multiple'] ) ) {
                    $field['multiple'] = true;
                }
            }
            if ( ! isset( $field['default'] ) && isset( $control['default'] ) ) {
                $default = $control['default'];
                $field['default'] = is_array( $default ) ? implode( ',', $default ) : $default;
            }
            if ( 'textarea' === $type ) {
                $field['multiline'] = true;
            }
            if ( 'text' === $type || 'textarea' === $type || ! empty( $control['multiple'] ) || array_key_exists( '', $control['options'] ?? [] ) ) {
                $field['allowEmpty'] = true;
            }
            if ( ! empty( $control['description'] ) ) {
                $field['help'] = wp_strip_all_tags( $control['description'] );
            }
            foreach ( [ 'condition', 'min', 'max', 'step' ] as $prop ) {
                if ( isset( $control[ $prop ] ) ) {
                    $field[ $prop ] = $control[ $prop ];
                }
            }
            $schema[ $key ] = $field;
        }
        return $schema;
    }

    /** Null denotes an unrecognized or malformed expression. Omitted arguments retain the tag defaults. */
    public static function settings( array $controls, array $args ): ?array {
        if ( array_diff_key( $args, $controls ) ) {
            return null;
        }
        $settings = [];
        foreach ( $controls as $key => $control ) {
            $multiple = ! empty( $control['multiple'] );
            if ( ! array_key_exists( $key, $args ) ) {
                $settings[ $key ] = $control['default'] ?? ( $multiple ? [] : '' );
                continue;
            }
            if ( ! is_scalar( $args[ $key ] ) ) {
                return null;
            }
            $value = (string) $args[ $key ];
            switch ( $control['type'] ) {
                case 'switcher':
                    if ( ! in_array( $value, [ 'yes', 'no', '', '1', '0' ], true ) ) {
                        return null;
                    }
                    $value = in_array( $value, [ 'yes', '1' ], true ) ? ( $control['return_value'] ?? 'yes' ) : '';
                    break;
                case 'number':
                    if ( ! is_numeric( $value ) || ! is_finite( (float) $value )
                        || ( isset( $control['min'] ) && $value < $control['min'] )
                        || ( isset( $control['max'] ) && $value > $control['max'] ) ) {
                        return null;
                    }
                    $value += 0;
                    break;
                case 'select':
                case 'select2':
                    $selected = $multiple ? ( '' === $value ? [] : array_map( 'trim', explode( ',', $value ) ) ) : [ $value ];
                    foreach ( $selected as $option ) {
                        if ( ! array_key_exists( $option, $control['options'] ?? [] ) ) {
                            return null;
                        }
                    }
                    $value = $multiple ? $selected : $value;
                    break;
            }
            $settings[ $key ] = $value;
        }
        return $settings;
    }
}
