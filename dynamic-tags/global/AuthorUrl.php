<?php

namespace DynamicElementorExtension\GlobalTags;

use DynamicElementorExtension\Modules\Tags\DataTag as Data_Tag;

class AuthorUrl extends Data_Tag {

	public function get_name() {
		return 'global-author-url';
	}

	public function get_title() {
		return esc_html__( 'Author URL', 'hw-elementor-woo-dynamic' );
	}

	public function get_group() {
		return 'global-tags';
	}

	public function get_categories() {
		return [ 'url' ];
	}

	protected function register_controls() {
	}

	public function get_value( array $options = [] ) {
		$user_id = 0;

		$queried = $this->tag_queried_object();
		if ( $queried instanceof \WP_User ) {
			$user_id = (int) $queried->ID;
		}

		if ( ! $user_id && $this->tag_post_id() ) {
			$user_id = (int) get_post_field( 'post_author', $this->tag_post_id() );
		}

		if ( ! $user_id ) {
			return '';
		}

		$url = get_author_posts_url( $user_id );

		return esc_url( $url );
	}
}
