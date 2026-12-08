<?php
namespace DynamicElementorExtension\Modules\Widgets;

use Elementor\Widget_Base;
use DynamicElementorExtension\Modules\SettingsStore;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Keep the original widget type and controls available to Elementor document serialization. */
abstract class ToggleableWidget extends Widget_Base {
    private function is_enabled(): bool {
        $options = get_option( SettingsStore::OPTION, [] );
        return empty( $options['disabled_widgets'][ $this->get_name() ] );
    }

    public function show_in_panel() {
        return $this->is_enabled();
    }

    public function hide_on_search() {
        return ! $this->is_enabled();
    }

    public function print_element() {
        if ( $this->is_enabled() ) {
            parent::print_element();
        }
    }

    public function render_content() {
        if ( $this->is_enabled() ) {
            parent::render_content();
        }
    }
}
