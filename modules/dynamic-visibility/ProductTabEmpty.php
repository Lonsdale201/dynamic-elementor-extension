<?php
namespace DynamicElementorExtension\Modules\DynamicVisibility;

use DynamicElementorExtension\Modules\Conditions\CommerceVisibility;
use Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base;
use DynamicElementorExtension\Modules\Helpers\Dependencies;

class ProductTabEmpty extends Base {

    public function get_id() {
        return 'wc-product-tab-empty';
    }

    public function get_name() {
        return __( 'Product Tab Empty', 'hw-ele-woo-dynamic' );
    }

    public function get_group() {
        return 'WooCommerce Extra';
    }

    public function get_custom_controls() {
        return [
            'tab_to_check' => [
                'label'   => __( 'Select Tab', 'hw-ele-woo-dynamic' ),
                'type'    => 'select',
                'options' => $this->get_all_tabs(),
                'default' => '',
            ],
        ];
    }

    public function check( $args = [] ) {
        return CommerceVisibility::product_tab_empty($args, get_post());
    }

    public function is_for_fields() {
        return false;
    }

    public function need_value_detect() {
        return false;
    }

    /**
     * Retrieve all available tabs (default WooCommerce + Tab Manager).
     *
     * @return array
     */
    private function get_all_tabs() {
        $options    = [];
        $product_id = get_the_ID();
        if ( ! $product_id ) {
            return $options;
        }

        // Backup global variables
        global $product, $post;
        $backup_product = $product;
        $backup_post    = $post;

        $post    = get_post( $product_id );
        $product = wc_get_product( $product_id );
        if ( ! $product ) {
            $product = $backup_product;
            $post    = $backup_post;
            return $options;
        }

        $default_tabs = apply_filters( 'woocommerce_product_tabs', [] );

        $product = $backup_product;
        $post    = $backup_post;

        if ( is_array( $default_tabs ) ) {
            foreach ( $default_tabs as $key => $tab ) {
                if ( 'reviews' === $key ) {
                    continue;
                }
                $options[ $key ] = '[Default] ' . ( $tab['title'] ?? ucfirst( $key ) );
            }
        }

        if ( Dependencies::is_tab_manager_active() ) {
            $tab_posts = get_posts( [
                'post_type'      => 'wc_product_tab',
                'post_status'    => 'publish',
                'posts_per_page' => -1,
            ] );

            foreach ( $tab_posts as $tab ) {
                $options[ 'tm_' . $tab->ID ] = '[Tab Manager] ' . $tab->post_title;
            }
        }

        return $options;
    }


}
