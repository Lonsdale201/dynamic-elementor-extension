<?php
namespace DynamicElementorExtension\Modules\Tags;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Keep Elementor’s original inheritance when installed. Standalone providers use the same domain code.
if ( class_exists( \Elementor\Core\DynamicTags\Tag::class ) ) {
    abstract class TextTag extends \Elementor\Core\DynamicTags\Tag {
        use TagRuntime;
    }
} else {
    abstract class TextTag {
        use TagRuntime;
    }
}
