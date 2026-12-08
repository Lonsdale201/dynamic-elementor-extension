<?php

namespace DynamicElementorExtension\WooTags;

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;
use WC_Product;

class SaleTime extends Tag {

    public function get_name() {
        return 'sale-time';
    }

    public function get_title() {
        return __('Sale Time', 'hw-ele-woo-dynamic');
    }

    public function get_group() {
        return 'woo-extras';
    }

    public function get_categories() {
        return ['datetime'];
    }

    protected function register_controls() {
    }

    public function render() {
        $product = $this->tag_product();

        if (!$product) {
            return;
        }

        $sale_end_date = $product->get_date_on_sale_to();

        if (!$sale_end_date) {
            echo '';
            return;
        }

        echo esc_html($sale_end_date->date('Y-m-d H:i:s'));
    }
}
