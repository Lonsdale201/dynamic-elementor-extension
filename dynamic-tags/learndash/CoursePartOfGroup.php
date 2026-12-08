<?php
namespace DynamicElementorExtension\WooTags\LearnDash;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

use DynamicElementorExtension\Modules\Tags\TextTag as Tag;

/**
 * CourseGroups Elementor Dynamic Tag
 *
 * Displays the names of LearnDash groups the current course is part of.
 */
class CoursePartOfGroup extends Tag {

    /**
     * Returns the unique identifier for this tag.
     *
     * @return string
     */
    public function get_name() {
        return 'course-groups';
    }

    /**
     * Returns the title of the tag displayed in Elementor.
     *
     * @return string
     */
    public function get_title() {
        return __( 'Course Part of Groups', 'hw-ele-woo-dynamic' );
    }

    /**
     * Returns the group ID for this tag in Elementor.
     *
     * @return string
     */
    public function get_group() {
        return 'ld_extras_courses';
    }

    /**
     * Returns the categories this tag belongs to in Elementor.
     *
     * @return array
     */
    public function get_categories() {
        return [ 'text' ];
    }

    /**
     * Registers controls for the tag in the Elementor editor.
     */
    protected function register_controls() {
        $this->tag_control(
            'output_type',
            [
                'label' => __( 'Output', 'hw-ele-woo-dynamic' ),
                'type' => 'select',
                'options' => [
                    'all' => __( 'All Groups', 'hw-ele-woo-dynamic' ),
                    'latest' => __( 'Latest', 'hw-ele-woo-dynamic' ),
                ],
                'default' => 'all',
            ]
        );

        $this->tag_control(
            'linkable',
            [
                'label' => __( 'Linkable', 'hw-ele-woo-dynamic' ),
                'type' => 'switcher',
                'label_on' => __( 'Yes', 'hw-ele-woo-dynamic' ),
                'label_off' => __( 'No', 'hw-ele-woo-dynamic' ),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->tag_control(
            'delimiter',
            [
                'label' => __( 'Delimiter', 'hw-ele-woo-dynamic' ),
                'type' => 'text',
                'default' => ', ',
                'description' => __( 'Set a delimiter for multiple group names. Leave empty for no delimiter.', 'hw-ele-woo-dynamic' ),
                'condition' => [
                    'output_type' => 'all',
                ],
            ]
        );
    }

    /**
     * Renders the names of groups the current course is part of.
     */
    public function render() {
        $post = $this->tag_post();

        // Ensure the post type is 'sfwd-courses' (LearnDash course)
        if ( 'sfwd-courses' !== get_post_type( $post ) ) {
            echo '';
            return;
        }

        $course_id = $post->ID;
        $settings = $this->tag_settings();
        $output_type = $settings['output_type'];
        $linkable = $settings['linkable'] === 'yes';
        $delimiter = isset( $settings['delimiter'] ) ? $settings['delimiter'] : ', ';

        $course_groups = learndash_get_course_groups( $course_id );

        if ( ! empty( $course_groups ) && is_array( $course_groups ) ) {
            $group_names = array_map( function( $group_id ) use ( $linkable ) {
                $group = get_post( $group_id );
                if ( $group ) {
                    $group_name = $group->post_title;
                    if ( $linkable ) {
                        return '<a href="' . esc_url( get_permalink( $group_id ) ) . '">' . esc_html( $group_name ) . '</a>';
                    } else {
                        return esc_html( $group_name );
                    }
                }
                return '';
            }, $course_groups );

            $group_names = array_filter( $group_names );

            if ( 'latest' === $output_type ) {
                $latest_group = end( $group_names );
                echo wp_kses_post( $latest_group );
            } else {
                if ( ! empty( $group_names ) ) {
                    echo esc_html( implode( $delimiter, $group_names ) );
                } else {
                    echo '';
                }
            }
        } else {
            echo ''; // No groups found
        }
    }
}
