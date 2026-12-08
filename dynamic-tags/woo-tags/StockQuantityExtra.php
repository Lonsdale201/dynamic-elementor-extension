<?php

namespace DynamicElementorExtension\WooTags;

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;
use WC_Product;

class StockQuantityExtra extends Tag {

    public function get_name() {
        return 'stock-quantity-extra';
    }

    public function get_title() {
        return esc_html__('Stock Quantity Extra', 'hw-ele-woo-dynamic');
    }

    public function get_group() {
        return 'woo-extras';
    }

    public function get_categories() {
        return ['text'];
    }

    protected function register_controls() {
        $this->tag_control(
            'show_label',
            [
                'label' => __('Show Label', 'hw-ele-woo-dynamic'),
                'type' => 'switcher',
                'label_on' => __('Yes', 'hw-ele-woo-dynamic'),
                'label_off' => __('No', 'hw-ele-woo-dynamic'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->tag_control(
            'stock_visibility',
            [
                'label' => __('Stock Visibility', 'hw-ele-woo-dynamic'),
                'type' => 'select',
                'default' => 'default',
                'options' => [
                    'default' => esc_html__('Default', 'hw-ele-woo-dynamic'),
                    'hide_if_not_specific' => esc_html__('Hide if not specific stock quantity', 'hw-ele-woo-dynamic'),
                    'hide_if_outofstock' => esc_html__('Hide if out of stock', 'hw-ele-woo-dynamic'),
                ],
            ]
        );

        $this->tag_control(
            'instock_text',
            [
                'label' => __('In Stock Text', 'hw-ele-woo-dynamic'),
                'type' => 'text',
                'default' => '',
                'condition' => [
                    'show_label' => 'yes',
                ],
            ]
        );

        $this->tag_control(
            'label_position',
            [
                'label' => __('Label Position', 'hw-ele-woo-dynamic'),
                'type' => 'select',
                'default' => 'after',
                'options' => [
                    'before' => esc_html__('Before quantity', 'hw-ele-woo-dynamic'),
                    'after'  => esc_html__('After quantity', 'hw-ele-woo-dynamic'),
                ],
                'condition' => [
                    'show_label' => 'yes',
                ],
            ]
        );

        $this->tag_control(
            'outofstock_text',
            [
                'label' => __('Out Of Stock Text', 'hw-ele-woo-dynamic'),
                'type' => 'text',
                'default' => '',
                'condition' => [
                    'show_label' => 'yes',
                ],
            ]
        );
    }

    public function render() {
        $settings = $this->tag_settings();
        $product = $this->tag_product();

        if (!$product || $product->is_type('external')) {
            return;
        }

        $stock_quantity = $product->get_stock_quantity();
        $stock_status = $product->get_stock_status();
        $show_label = $settings['show_label'] === 'yes';
        $instock_text = $settings['instock_text'];
        $outofstock_text = $settings['outofstock_text'];
        $visibility = $settings['stock_visibility'];
        $label_position = isset($settings['label_position']) ? $settings['label_position'] : 'after';

        if ('hide_if_not_specific' === $visibility && $stock_quantity === null) {
            return;
        }

        if ('hide_if_outofstock' === $visibility && 'outofstock' === $stock_status) {
            return; 
        }

        if ('outofstock' === $stock_status) {
            $out_text = !empty($outofstock_text) ? $outofstock_text : esc_html__('Out of stock', 'woocommerce');
            echo '<span class="hw-stock-quantity hw-out-of-stock">' . esc_html($out_text) . '</span>';
        } elseif ('instock' === $stock_status) {
            if ($stock_quantity !== null) {
                $quantity_display = wc_stock_amount($stock_quantity);
                if ($show_label && $instock_text !== '') {
                    $label = trim($instock_text);
                    if ('before' === $label_position) {
                        $output = $label . ' ' . $quantity_display;
                    } else {
                        $output = $quantity_display . ' ' . $label;
                    }
                } else {
                    $output = (string) $quantity_display;
                }
                echo '<span class="hw-stock-quantity">' . esc_html(trim($output)) . '</span>';
            } else {
                $instock_label = $show_label ? $instock_text : '';
                $fallback = !empty($instock_label) ? $instock_label : esc_html__('In stock', 'woocommerce');
                echo '<span class="hw-stock-quantity">' . esc_html($fallback) . '</span>';
            }
        }
    }
}
