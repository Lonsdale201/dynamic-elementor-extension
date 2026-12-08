<?php

namespace DynamicElementorExtension\Modules\DynamicVisibility;

use ElementorPro\Modules\QueryControl\Module as QueryModule;

final class ProductSelector {
    /** Both Elementor controls store the same array of product IDs. */
    public static function control(string $label, string $description): array {
        $control = [
            'label' => $label, 'description' => $description,
            'label_block' => true, 'multiple' => true, 'options' => [],
        ];
        if (class_exists(QueryModule::class)) {
            $control['type'] = QueryModule::QUERY_CONTROL_ID;
            $control['autocomplete'] = [
                'object' => QueryModule::QUERY_OBJECT_POST,
                'query' => ['post_type' => 'product'],
            ];
            return $control;
        }

        static $options = null;
        if (null === $options) {
            $options = [];
            $products = get_posts([
                'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => -1,
                'orderby' => 'title', 'order' => 'ASC',
                'update_post_meta_cache' => false, 'update_post_term_cache' => false,
            ]);
            foreach ($products as $product) {
                $options[$product->ID] = $product->post_title;
            }
        }
        $control['type'] = 'select2';
        $control['options'] = $options;
        return $control;
    }
}
