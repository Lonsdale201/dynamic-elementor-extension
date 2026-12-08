<?php
namespace DynamicElementorExtension\Modules\Tags;

use Crocoblocks\Dynamic\Registry;
use Crocoblocks\Dynamic\Token;
use Crocoblocks\Dynamic\Token_Provider;
use DynamicElementorExtension\TagManager;
use DynamicElementorExtension\Modules\DynamicSettings;

final class CrocoProvider implements Token_Provider {
    /** Content filters can re-enter the same post-content token. */
    private array $resolving = [];

    public function get_definition(): array {
        return [ 'id' => 'hellowp_dynamic_elements', 'label' => __( 'Dynamic Elements', 'hw-ele-woo-dynamic' ),
            'source' => 'dynamic-elementor-extension' ];
    }

    public function register_tokens( Registry $registry ): void {
        $registry->register_from_provider( $this );
    }

    public function provide_tokens(): array {
        $catalog = DynamicSettings::get_flat_tag_catalog();
        $tokens = [];
        $groups = [
            'global-tags' => __( 'WordPress', 'hw-ele-woo-dynamic' ),
            'woo-extras' => __( 'WooCommerce', 'hw-ele-woo-dynamic' ),
            'woo-extras-user' => __( 'WooCommerce customers', 'hw-ele-woo-dynamic' ),
            'ld_extras_courses' => __( 'LearnDash courses', 'hw-ele-woo-dynamic' ),
            'ld_extras_global' => __( 'LearnDash', 'hw-ele-woo-dynamic' ),
        ];
        foreach ( TagManager::enabled_tag_classes() as $key => $class ) {
            $tag = new $class();
            $controls = $tag->controls_for_token();
            $section = $catalog[ $key ]['section'];
            $name = 'dee:' . str_replace( '-', '_', strtolower( $key ) );
            $schema = TokenArguments::schema( $controls );
            $meta = [
                'label' => $catalog[ $key ]['label'],
                'group' => $groups[ $tag->get_group() ] ?? $tag->get_group(),
                'source' => 'dynamic-elementor-extension',
                'returnType' => in_array( 'image', $tag->get_categories(), true ) ? 'mixed' : 'string',
            ];
            $tokens[] = new Token( $name, fn( $args, $context ) => $this->resolve( $key, $class, $section, $controls, $args, $context, false ), $schema, $meta );
            if ( defined( Token::class . '::OUTPUT_TRUSTED_HTML' ) && in_array( $key, FormattedToken::TAGS, true ) ) {
                /* translators: %s: dynamic tag name. */
                $meta['label'] = sprintf( __( '%s (HTML)', 'hw-ele-woo-dynamic' ), $meta['label'] );
                $tokens[] = new Token( $name . '_html', fn( $args, $context ) => $this->resolve( $key, $class, $section, $controls, $args, $context, true ),
                    $schema, $meta, Token::OUTPUT_TRUSTED_HTML );
            }
        }
        return $tokens;
    }

    private function resolve( string $key, string $class, string $section, array $controls, array $args, array $context, bool $formatted ) {
        $settings = TokenArguments::settings( $controls, $args );
        if ( null === $settings || isset( $this->resolving[ $key ] ) ) {
            return '';
        }
        $scope = TokenContext::prepare( $key, $section, $context );
        if ( null === $scope ) {
            return '';
        }
        $this->resolving[ $key ] = true;
        try {
            $scope['formatted'] = $formatted;
            $value = ( new $class() )->resolve_token_value( $settings, $scope );
            if ( $formatted ) {
                return FormattedToken::render( $key, (string) $value, $settings );
            }
            if ( is_array( $value ) ) {
                return $value;
            }
            $text = preg_replace( '~</(?:li|p|div|td|th|tr)>|<br\s*/?>~i', "$0\n", (string) $value );
            return trim( html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
        } finally {
            unset( $this->resolving[ $key ] );
        }
    }
}
