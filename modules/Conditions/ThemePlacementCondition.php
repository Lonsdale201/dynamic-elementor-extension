<?php

namespace DynamicElementorExtension\Modules\Conditions;

use Crocoblocks\Theme_Builder\Conditions\Base;

final class ThemePlacementCondition extends Base {
    public function __construct( private ThemeRule $rule ) {}

    public function get_id(): string {
        return $this->rule->id();
    }

    public function get_label(): string {
        return $this->rule->label;
    }

    public function get_group(): string {
        return $this->rule->product ? 'singular' : 'advanced';
    }

    public function get_priority(): int {
        // CrocoBuilder ranks lower scores first: exact product (20), product attribute, all products (30).
        return $this->rule->product ? 26 : 95;
    }

    public function get_body_structure(): string {
        return $this->rule->product ? 'single-product' : 'page';
    }

    public function get_control() {
        return $this->rule->uses_role() ? [
            'type'        => 'f-select',
            'placeholder' => __( 'Select roles', 'hw-ele-woo-dynamic' ),
        ] : false;
    }

    public function get_available_options() {
        if ( ! $this->rule->uses_role() ) {
            return false;
        }
        $options = [];
        foreach ( ThemeRule::roles() as $slug => $label ) {
            $options[] = [ 'label' => $label, 'value' => $slug ];
        }
        return $options;
    }

    public function get_label_by_value( $value ): string {
        if ( ! $this->rule->uses_role() || ! $this->accepts_value( $value ) ) {
            return '';
        }
        return implode( ', ', array_intersect_key( ThemeRule::roles(), array_flip( (array) $value ) ) );
    }

    public function accepts_value( $value ): bool {
        if ( ! $this->rule->uses_role() ) {
            return '' === $value || [] === $value;
        }
        $roles = is_array( $value ) ? $value : [ $value ];
        if ( ! $roles ) {
            return false;
        }
        foreach ( $roles as $role ) {
            if ( ! is_string( $role ) || ! wp_roles()->is_role( $role ) ) {
                return false;
            }
        }
        return true;
    }

    protected function do_check( $value ): bool {
        if ( $this->rule->product ) {
            if ( ! is_singular( 'product' ) ) {
                return false;
            }
            $product = wc_get_product( get_queried_object_id() );
            return $this->rule->check_product( $product ?: null );
        }
        if ( ! $this->accepts_value( $value ) ) {
            return false;
        }
        return $this->rule->check_user( $this->rule->uses_role() ? (array) $value : [] );
    }
}
