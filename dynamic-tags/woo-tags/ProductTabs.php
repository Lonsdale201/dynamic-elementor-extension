<?php
namespace DynamicElementorExtension\WooTags;

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;
use DynamicElementorExtension\Modules\Helpers\Dependencies;

class ProductTabs extends Tag {

    public function get_name() {
        return 'product-tabs';
    }

    public function get_title() {
        return __('Product Tabs', 'hw-ele-woo-dynamic');
    }

    public function get_group() {
        return 'woo-extras';
    }

    public function get_categories() {
        return ['text'];
    }

    protected function register_controls() {
        $tab_source_options = [
            'default' => __('Default Tabs', 'hw-ele-woo-dynamic')
        ];

        if (Dependencies::is_tab_manager_active()) {
            $tab_source_options['tab_manager'] = __('Tab Manager', 'hw-ele-woo-dynamic');
        }

        $this->tag_control(
            'tab_source',
            [
                'label' => __('Tab Source', 'hw-ele-woo-dynamic'),
                'type' => 'select',
                'options' => $tab_source_options,
                'default' => 'default',
            ]
        );

        $this->tag_control(
            'tab_selection',
            [
                'label' => __('Choose Tab', 'hw-ele-woo-dynamic'),
                'type' => 'select',
                'options' => $this->get_default_tabs(),
                'default' => 'description',
                'condition' => [
                    'tab_source' => 'default',
                ],
            ]
        );

        if (Dependencies::is_tab_manager_active()) {
            $this->tag_control(
                'tab_manager_selection',
                [
                    'label' => $this->is_token() ? __('Tab Manager tab ID', 'hw-ele-woo-dynamic') : __('Choose Tab', 'hw-ele-woo-dynamic'),
                    'type' => $this->is_token() ? 'number' : 'select',
                    'options' => $this->is_token() ? [] : $this->get_tab_manager_tabs(),
                    'condition' => [
                        'tab_source' => 'tab_manager',
                    ],
                ]
            );
        }

        $this->tag_control(
            'output',
            [
                'label' => __('Output', 'hw-ele-woo-dynamic'),
                'type' => 'select',
                'options' => [
                    'name' => __('Name', 'hw-ele-woo-dynamic'),
                    'content' => __('Content', 'hw-ele-woo-dynamic'),
                ],
                'default' => 'content',
            ]
        );
    }

    private function get_default_tabs() {
        return [
            'description' => __('Description', 'hw-ele-woo-dynamic'),
            'additional_information' => __('Additional Information', 'hw-ele-woo-dynamic'),
        ];
    }

    private function get_tab_manager_tabs() {
        if (!Dependencies::is_tab_manager_active()) {
            return [];
        }

        $args = [
            'post_type' => 'wc_product_tab',
            'post_status' => 'publish',
            'posts_per_page' => -1,
        ];
        $tabs = get_posts($args);
        $options = [];

        foreach ($tabs as $tab) {
            $options[$tab->ID] = $tab->post_title;
        }

        return $options;
    }

    public function render() {
        $product = $this->tag_product();
        if (!$product) {
            return;
        }

        $settings = $this->tag_settings();
        $tab_source = $settings['tab_source'];
        $output_type = $settings['output'];

        if ('default' === $tab_source) {
            $this->render_default_tab($settings['tab_selection'], $output_type, $product);
        } elseif ('tab_manager' === $tab_source && Dependencies::is_tab_manager_active()) {
            $this->render_tab_manager_tab($settings['tab_manager_selection'], $output_type);
        }
    }

    private function render_default_tab($selected_tab, $output_type, $product) {
        if ($this->is_token()) {
            if ('name' === $output_type) {
                echo esc_html($this->get_default_tabs()[$selected_tab] ?? '');
            } elseif ('description' === $selected_tab) {
                echo wp_kses_post($product->get_description());
            } elseif ('additional_information' === $selected_tab) {
                wc_display_product_attributes($product);
            }
            return;
        }
        global $product;
        $product = $this->tag_product();
        
        $tabs = apply_filters('woocommerce_product_tabs', []);
        
        if (!is_array($tabs) || !isset($tabs[$selected_tab])) {
            return;
        }
        
        $tab = $tabs[$selected_tab];
        
        if ('name' === $output_type && isset($tab['title'])) {
            echo esc_html($tab['title']);
        } elseif ('content' === $output_type) {
            add_filter('woocommerce_product_description_heading', '__return_false');
            ob_start();
            call_user_func($tab['callback'], $selected_tab, $tab);
            $content = ob_get_clean();
            echo wp_kses_post($content);
            remove_filter('woocommerce_product_description_heading', '__return_false');
        }
    }
    
    private function render_tab_manager_tab($tab_id, $output_type) {
        $product_tabs = get_post_meta($this->tag_post_id(), '_product_tabs', true);

        if (!$product_tabs || !in_array((string) $tab_id, array_map('strval', array_column($product_tabs, 'id')), true)) {
            return;
        }

        $tab_post = get_post($tab_id);
        if (!$tab_post || 'wc_product_tab' !== $tab_post->post_type || ($this->is_token() && ('publish' !== $tab_post->post_status || post_password_required($tab_post)))) {
            return;
        }

        if ('name' === $output_type) {
            echo esc_html($tab_post->post_title);
        } elseif ('content' === $output_type && !empty($tab_post->post_content)) {
            echo wp_kses_post($tab_post->post_content);
        }
    }
}
