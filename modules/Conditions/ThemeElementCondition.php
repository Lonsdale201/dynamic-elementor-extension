<?php

namespace DynamicElementorExtension\Modules\Conditions;

use Crocoblocks\Compatibility\WooCommerce\Product_Resolver;
use Crocoblocks\Conditions\Condition;

final class ThemeElementCondition extends Condition {
    public function __construct( private ThemeRule $rule ) {}

    public function get_id(): string {
        return $this->rule->id();
    }

    public function get_label(): string {
        return $this->rule->label;
    }

    public function get_group(): string {
        return $this->rule->product
            ? __( 'Dynamic Elements · WooCommerce', 'hw-ele-woo-dynamic' )
            : __( 'Dynamic Elements · User', 'hw-ele-woo-dynamic' );
    }

    public function get_controls(): array {
        if ( ! $this->rule->uses_role() ) {
            return [];
        }
        return [
            'role' => [
                'type'    => 'select',
                'label'   => __( 'Role', 'hw-ele-woo-dynamic' ),
                'options' => ThemeRule::roles(),
                'default' => '',
            ],
        ];
    }

    public function sanitize_settings( array $settings ): array {
        if ( ! $this->rule->uses_role() ) {
            return [];
        }
        $role = $settings['role'] ?? '';
        return [ 'role' => is_string( $role ) && wp_roles()->is_role( $role ) ? $role : '' ];
    }

    public function check( array $settings, array $context = [] ): bool {
        if ( $this->rule->product ) {
            return $this->rule->check_product( Product_Resolver::resolve( [], $context ) );
        }
        return $this->rule->check_user( array_values( $this->sanitize_settings( $settings ) ) );
    }
}
