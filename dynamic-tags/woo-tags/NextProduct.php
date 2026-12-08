<?php

namespace DynamicElementorExtension\WooTags;

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;
use WC_Product;

class NextProduct extends Tag {

    public function get_name() {
        return 'next-product';
    }

    public function get_title() {
        return __('Next Product', 'hw-ele-woo-dynamic');
    }

    public function get_group() {
        return 'woo-extras';
    }

    public function get_categories() {
        return ['url', 'text'];
    }

    protected function register_controls() {
        $this->tag_control(
            'display_type',
            [
                'label' => __('Display Type', 'hw-ele-woo-dynamic'),
                'type' => 'select',
                'options' => [
                    'title' => __('Product Title', 'hw-ele-woo-dynamic'),
                    'link' => __('Product Link', 'hw-ele-woo-dynamic'),
                    'price' => __('Product Price', 'hw-ele-woo-dynamic'),
                ],
                'default' => 'title',
            ]
        );
    }

    public function render() {
        $post = $this->tag_post();

        $args = [
            'post_type' => 'product',
            'posts_per_page' => 1,
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'ASC',
            'date_query' => [
                ['after' => $post->post_date],
            ],
            'fields' => 'ids',
        ];

        $next_product_query = new \WP_Query($args);
        if (empty($next_product_query->posts)) {
            echo '';  
            return;
        }
        $next_product_id = $next_product_query->posts[0];
        $next_product = wc_get_product($next_product_id);
        if (!$next_product || ($this->is_token() && !\DynamicElementorExtension\Modules\Tags\TokenContext::readable(get_post($next_product_id)))) {
            echo '';  
            return;
        }

        $display_type = $this->tag_settings('display_type');
        switch ($display_type) {
            case 'link':
                echo esc_url(get_permalink($next_product_id));
                break;
            case 'price':
                echo wp_kses_post($next_product->get_price_html());
                break;
            default: 
                echo esc_html($next_product->get_name());
                break;
        }
        
    }
}
