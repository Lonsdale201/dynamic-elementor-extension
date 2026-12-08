<?php

namespace DynamicElementorExtension\WooTags;

use DynamicElementorExtension\Modules\Tags\DataTag as Data_Tag;

class ProductGallery extends Data_Tag {

    public function get_name() {
        return 'product-gallery-first-image';
    }

    public function get_title() {
        return __('Product Gallery Image', 'hw-ele-woo-dynamic');
    }

    public function get_group() {
        return 'woo-extras';
    }

    public function get_categories() {
        return [ 'image' ];
    }

    protected function register_controls() {
        $this->tag_control(
            'image_index',
            [
                'label' => __('Image Index', 'hw-ele-woo-dynamic'),
                'type' => 'number',
                'default' => 0,
                'description' => __('Set the index of the image in the gallery. 0 for the first image.', 'hw-ele-woo-dynamic'),
            ]
        );

        $this->tag_control(
            'fallback_featured_image',
            [
                'label' => __('Fallback to Featured Image', 'hw-ele-woo-dynamic'),
                'type' => 'switcher',
                'label_on' => __('Yes', 'hw-ele-woo-dynamic'),
                'label_off' => __('No', 'hw-ele-woo-dynamic'),
                'return_value' => 'yes',
                'default' => 'no',
                'description' => __('If enabled, and there is no gallery or the index is out of bounds, the featured image will be displayed.', 'hw-ele-woo-dynamic'),
            ]
        );
    }

    public function get_value( array $options = [] ) {
        $product = $this->tag_product();

        if (!$product) {
            return [];
        }

        $attachment_ids = $product->get_gallery_image_ids();
        $image_index = $this->tag_settings('image_index');

        if (empty($attachment_ids) || !isset($attachment_ids[$image_index])) {
            if ($this->tag_settings('fallback_featured_image') === 'yes') {
                $featured_image_id = $product->get_image_id();
                if ($featured_image_id) {
                    return [
                        'id' => $featured_image_id,
                        'url' => wp_get_attachment_url($featured_image_id)
                    ];
                }
            }

            $image_index = 0;
        }

        if (!empty($attachment_ids) && isset($attachment_ids[$image_index])) {
            $image_id = $attachment_ids[$image_index];
        } else {
            return [];
        }

        return [
            'id' => $image_id,
            'url' => esc_url(wp_get_attachment_url($image_id))
        ];
    }
}
