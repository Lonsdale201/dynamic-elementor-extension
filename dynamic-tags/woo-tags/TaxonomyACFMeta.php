<?php

namespace DynamicElementorExtension\WooTags;

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;

class TaxonomyACFMeta extends Tag {

    public function get_name() {
        return 'taxonomy-acf-meta';
    }

    public function get_title() {
        return esc_html__('Taxonomy ACF Meta', 'hw-ele-woo-dynamic');
    }

    public function get_group() {
        return 'woo-extras';
    }

    public function get_categories() {
        return ['text'];
    }

    protected function register_controls() {
        $this->tag_control(
            'acf_meta_key',
            [
                'label' => esc_html__('ACF Meta Key', 'hw-ele-woo-dynamic'),
                'type' => 'text',
                'default' => '',
                'description' => esc_html__('Enter the ACF meta key (field name) to retrieve.', 'hw-ele-woo-dynamic'),
            ]
        );

        $this->tag_control(
            'read_more_switcher',
            [
                'label' => __('Enable Read More', 'hw-ele-woo-dynamic'),
                'type' => 'switcher',
                'default' => '',
                'label_off' => __('Off', 'hw-ele-woo-dynamic'),
                'label_on' => __('On', 'hw-ele-woo-dynamic'),
                'return_value' => 'yes',
            ]
        );

        $this->tag_control(
            'trim_length',
            [
                'label' => __('Character Length', 'hw-ele-woo-dynamic'),
                'type' => 'number',
                'default' => 100,
                'condition' => [
                    'read_more_switcher' => 'yes',
                ],
            ]
        );

        $this->tag_control(
            'read_more_text',
            [
                'label' => __('Read More Text', 'hw-ele-woo-dynamic'),
                'type' => 'text',
                'default' => __('Read More', 'hw-ele-woo-dynamic'),
                'condition' => [
                    'read_more_switcher' => 'yes',
                ],
            ]
        );

        $this->tag_control(
            'read_less_text',
            [
                'label' => __('Read Less Text', 'hw-ele-woo-dynamic'),
                'type' => 'text',
                'default' => __('Read Less', 'hw-ele-woo-dynamic'),
                'condition' => [
                    'read_more_switcher' => 'yes',
                ],
            ]
        );
    }

    public function render() {
        $settings = $this->tag_settings();
        $acf_meta_key = $settings['acf_meta_key']; 

        if (empty($acf_meta_key) || !function_exists('get_field') || ($this->is_token() && is_protected_meta($acf_meta_key, 'term'))) {
            return; 
        }

        if ($this->tag_is_product_category()) {
            $queried_object = $this->tag_queried_object();

            if ($this->is_token()) {
                $field = get_field_object($acf_meta_key, $queried_object, false, false);
                if (!$field || empty($field['name']) || is_protected_meta($field['name'], 'term')) {
                    return;
                }
            }
            $acf_value = get_field($acf_meta_key, $queried_object);
            if ($this->is_token() && !is_scalar($acf_value)) {
                return;
            }

            if (empty($acf_value)) {
                return;
            }

            if ('yes' === $settings['read_more_switcher']) {
                $trim_length = !empty($settings['trim_length']) ? $settings['trim_length'] : 100;
                if ($this->is_token()) {
                    $plain = wp_strip_all_tags((string) $acf_value);
                    $excerpt = wp_html_excerpt($plain, max(0, (int) $trim_length), '…');
                    if (empty($this->token_context['formatted']) || $excerpt === $plain) {
                        echo esc_html($excerpt);
                    } else {
                        echo '<details><summary>' . esc_html($excerpt . ' ' . $settings['read_more_text']) . '</summary>';
                        echo wp_kses_post((string) $acf_value) . '</details>';
                    }
                    return;
                }
                $read_more_text = !empty($settings['read_more_text']) ? $settings['read_more_text'] : __('Read More', 'hw-ele-woo-dynamic');
                $read_less_text = !empty($settings['read_less_text']) ? $settings['read_less_text'] : __('Read Less', 'hw-ele-woo-dynamic');

                if (strlen($acf_value) > $trim_length) {
                    $trimmed_acf_value = substr($acf_value, 0, $trim_length) . '...';

                    echo '<div id="acf-meta-description">';
                    echo '<div class="acf-meta-short">' . wp_kses_post($trimmed_acf_value) . '</div>';
                    echo '<div class="acf-meta-full" style="display: none;">' . wp_kses_post($acf_value) . '</div>';
                    echo '<a href="#" class="acf-read-more" data-expanded="false">' . esc_html($read_more_text) . '</a>';
                    echo '</div>';

                    echo '
                    <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        const readMoreLink = document.querySelector(".acf-read-more");
                        const shortDescription = document.querySelector(".acf-meta-short");
                        const fullDescription = document.querySelector(".acf-meta-full");

                        readMoreLink.addEventListener("click", function(e) {
                            e.preventDefault();
                            const isExpanded = this.getAttribute("data-expanded") === "true";
                            if (isExpanded) {
                                shortDescription.style.display = "block";
                                fullDescription.style.display = "none";
                                this.innerText = "' . esc_js($read_more_text) . '";
                                this.setAttribute("data-expanded", "false");
                            } else {
                                shortDescription.style.display = "none";
                                fullDescription.style.display = "block";
                                this.innerText = "' . esc_js($read_less_text) . '";
                                this.setAttribute("data-expanded", "true");
                            }
                        });
                    });
                    </script>
                    ';
                    return;
                }
            }

            echo wp_kses_post($acf_value);
        }
    }
}
