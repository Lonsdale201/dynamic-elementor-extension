<?php
namespace DynamicElementorExtension\Modules\Tags;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Keep Elementor’s original inheritance when installed. Standalone providers use the same domain code.
if ( class_exists( \Elementor\Core\DynamicTags\Data_Tag::class ) ) {
    abstract class DataTag extends \Elementor\Core\DynamicTags\Data_Tag {
        use TagRuntime;
    }
} else {
    abstract class DataTag {
        use TagRuntime;
    }
}
