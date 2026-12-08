<?php
namespace DynamicElementorExtension\Modules\DynamicVisibility;

use DynamicElementorExtension\Modules\Conditions\GeneralVisibility;
use Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base;

class UserRegisteredDateVisibility extends Base {

    public function get_id() {
        return 'user-registered-date';
    }

    public function get_name() {
        return __( 'User Registration Time Elapsed', 'hw-ele-woo-dynamic' );
    }

    public function get_group() {
        return 'Other';
    }

    public function check( $args = array() ) {
        return GeneralVisibility::user_registered_date_visibility($args);
    }

    public function get_custom_controls() {
        return [
            'time_unit' => [
                'label'   => __( 'Time Unit', 'hw-ele-woo-dynamic' ),
                'type'    => 'select',
                'options' => [
                    'hours'  => __( 'Hours', 'hw-ele-woo-dynamic' ),
                    'days'   => __( 'Days', 'hw-ele-woo-dynamic' ),
                    'months' => __( 'Months', 'hw-ele-woo-dynamic' ),
                    'years'  => __( 'Years', 'hw-ele-woo-dynamic' ),
                ],
                'default' => 'hours',
            ],
            'value' => [
                'label'   => __( 'Value', 'hw-ele-woo-dynamic' ),
                'type'    => 'number',
                'default' => 0,
            ],
        ];
    }

    public function is_for_fields() {
        return false;
    }

    public function need_value_detect() {
        return false;
    }
}
