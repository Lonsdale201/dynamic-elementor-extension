<?php

namespace DynamicElementorExtension\WooTags;

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;
use WC_Product;

class StockQuantity extends Tag {

    public function get_name() {
        return 'stock-quantity';
    }

    public function get_title() {
        return __('Stock Quantity', 'hw-ele-woo-dynamic');
    }

    public function get_group() {
        return 'woo-extras';
    }

    public function get_categories() {
        return ['text', 'number'];
    }

    protected function register_controls() {

    }

    public function render() {
        $product = $this->tag_product();

        if (!$product) {
            return;
        }

        $stock_quantity = $product->get_stock_quantity();

        if ($stock_quantity === null) {
            echo '';
        } else {
            echo esc_html($stock_quantity);
        }
    }
}
