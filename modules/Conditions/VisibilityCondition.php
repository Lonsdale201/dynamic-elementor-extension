<?php

namespace DynamicElementorExtension\Modules\Conditions;

use Crocoblocks\Compatibility\WooCommerce\Product_Resolver;
use Crocoblocks\Conditions\Condition;

final class VisibilityCondition extends Condition {
    private \Closure $predicate;

    public function __construct(
        private string $key,
        private string $label,
        private string $group,
        callable $predicate,
        private bool $needs_post = false
    ) {
        $this->predicate = \Closure::fromCallable($predicate);
    }

    public function get_id(): string {
        return 'dee_' . $this->key;
    }

    public function get_label(): string {
        return $this->label;
    }

    public function get_group(): string {
        /* translators: %s is the integration name, for example LearnDash. */
        return sprintf(__('Dynamic Elements · %s', 'hw-ele-woo-dynamic'), $this->group);
    }

    public function get_controls(): array {
        return VisibilityControls::for_rule($this->key);
    }

    public function sanitize_settings(array $settings): array {
        return VisibilityControls::sanitize($this->key, $settings);
    }

    public function check(array $settings, array $context = []): bool {
        $settings = $this->sanitize_settings($settings);
        if ('wc-access-memberships' === $this->key && empty($settings['selected_memberships'])) {
            return false;
        }
        // CrocoBuilder applies both per-item negation and the overall visibility mode.
        $args = ['type' => 'show', 'condition_settings' => $settings, 'value' => $settings['value'] ?? ''];
        if (!$this->needs_post) {
            return ($this->predicate)($args);
        }

        if ('is-front-page' === $this->key && 'posts' === get_option('show_on_front')) {
            return empty($context['context_free']) && !isset($context['collection']['item']) && is_front_page();
        }
        if (in_array($this->key, ['wc-product-tab-empty', 'wc-product-reviewed'], true)) {
            $product = Product_Resolver::resolve([], $context);
            $post = $product ? get_post($product->get_id()) : null;
        } else {
            $post = self::context_post($context);
        }
        if (!$post || ('current-membership-expired' === $this->key && 'wc_user_membership' !== $post->post_type)) {
            return false;
        }
        return ($this->predicate)($args, $post);
    }

    private static function context_post(array $context): ?\WP_Post {
        if (!empty($context['context_free'])) {
            return null;
        }
        if (array_key_exists('object', $context)) {
            $object = is_array($context['object']) ? ($context['object']['value'] ?? null) : null;
            return $object instanceof \WP_Post ? $object : ($object instanceof \WC_Product ? get_post($object->get_id()) : null);
        }
        if (array_key_exists('post', $context)) {
            return $context['post'] instanceof \WP_Post ? $context['post'] : null;
        }
        $id = $context['wp']['post_id'] ?? $context['post_id'] ?? null;
        if (null !== $id) {
            return is_numeric($id) && (int) $id > 0 ? get_post((int) $id) : null;
        }
        return get_post();
    }
}
