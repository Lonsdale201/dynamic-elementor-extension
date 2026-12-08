<?php
namespace DynamicElementorExtension\Modules\Tags;

use DynamicElementorExtension\Modules\Helpers\LDQuery;

/** Each CrocoBuilder resolution gets its own instance, settings and explicit context. */
trait TagRuntime {
    protected ?array $token_context = null;
    private array $token_controls = [];
    private array $token_settings = [];

    final public function controls_for_token(): array {
        $this->token_context = [];
        if ( method_exists( $this, 'register_controls' ) ) {
            $this->register_controls();
        }
        return $this->token_controls;
    }

    final public function resolve_token_value( array $settings, array $context ) {
        $this->token_context = $context;
        $this->token_settings = $settings;
        // Existing text tags print their formatted value. Keep all output inside the resolver.
        $level = ob_get_level();
        ob_start();
        try {
            if ( $this instanceof DataTag ) {
                return $this->get_value();
            }
            $this->render();
            return ob_get_contents();
        } finally {
            while ( ob_get_level() > $level ) {
                ob_end_clean();
            }
        }
    }

    protected function is_token(): bool {
        return null !== $this->token_context;
    }

    protected function tag_control( $key, $definition ): void {
        if ( $this->is_token() ) {
            $this->token_controls[ $key ] = $definition;
        } else {
            $this->add_control( $key, $definition );
        }
    }

    protected function tag_settings( $key = null ) {
        if ( ! $this->is_token() ) {
            return $this->get_settings( $key );
        }
        return null === $key ? $this->token_settings : ( $this->token_settings[ $key ] ?? '' );
    }

    protected function tag_display_settings( $key = null ) {
        return $this->is_token() ? $this->tag_settings( $key ) : $this->get_settings_for_display( $key );
    }

    protected function tag_post() {
        return $this->is_token() ? ( $this->token_context['post'] ?? null ) : ( $GLOBALS['post'] ?? null );
    }

    protected function tag_post_id() {
        return $this->is_token() ? ( $this->tag_post()->ID ?? 0 ) : get_the_ID();
    }

    protected function tag_product() {
        if ( $this->is_token() ) {
            return $this->token_context['product'] ?? null;
        }
        return wc_get_product( get_the_ID() );
    }

    protected function tag_course_id() {
        if ( ! $this->is_token() ) {
            return LDQuery::get_course_id();
        }
        $post = $this->tag_post();
        return $post && 'sfwd-courses' === $post->post_type ? $post->ID : null;
    }

    protected function tag_queried_object() {
        return $this->is_token() ? ( $this->token_context['object'] ?? null ) : get_queried_object();
    }

    protected function tag_is_product_category() {
        if ( ! $this->is_token() ) {
            return is_tax( 'product_cat' );
        }
        $object = $this->tag_queried_object();
        return $object instanceof \WP_Term && 'product_cat' === $object->taxonomy;
    }

    protected function token_meta( string $key, string $source ) {
        $object = $this->tag_queried_object();
        if ( 'current_user' === $source || ( 'listing_grid' === $source && $object instanceof \WP_User ) ) {
            $user_id = get_current_user_id();
            if ( ! $user_id || ( 'listing_grid' === $source && $user_id !== $object->ID ) || is_protected_meta( $key, 'user' ) ) {
                return null;
            }
            return get_user_meta( $user_id, $key, true );
        }
        if ( $object instanceof \WP_Term && in_array( $source, [ 'current_term', 'listing_grid' ], true ) ) {
            return is_protected_meta( $key, 'term' ) ? null : get_term_meta( $object->term_id, $key, true );
        }
        if ( in_array( $source, [ 'current_post', 'listing_grid' ], true ) && $this->tag_post_id() && ! is_protected_meta( $key, 'post' ) ) {
            return get_post_meta( $this->tag_post_id(), $key, true );
        }
        return null;
    }
}
