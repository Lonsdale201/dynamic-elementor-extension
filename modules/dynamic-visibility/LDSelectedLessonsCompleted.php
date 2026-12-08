<?php

namespace DynamicElementorExtension\Modules\DynamicVisibility;

use DynamicElementorExtension\Modules\Conditions\LearningVisibility;
use Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base;

class LDSelectedLessonsCompleted extends Base {

    public function get_id() {
        return 'ld-selected-lessons-completed';
    }

    public function get_name() {
        return __( 'Lessons Completed', 'hw-ele-woo-dynamic' );
    }

    public function get_group() {
        return 'LearnDash';
    }

    public function check( $args = [] ) {
        return LearningVisibility::ld_selected_lessons_completed($args);
    }

    public function get_custom_controls() {
        return [
            'selected_lessons' => [
                'label'    => __( 'Select Lessons', 'hw-ele-woo-dynamic' ),
                'type'     => 'select2',
                'multiple' => true,
                'default'  => [],
                'options'  => $this->get_lessons_options(),
            ],
        ];
    }

    private function get_lessons_options() {
        $lessons = get_posts([
            'post_type'      => $this->get_lesson_post_type(),
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
            'fields'         => 'ids',
        ]);

        $options = [];

        foreach ( $lessons as $lesson_id ) {
            $options[ $lesson_id ] = get_the_title( $lesson_id );
        }

        return $options;
    }

    private function get_lesson_post_type() {
        return LearningVisibility::get_lesson_post_type();
    }

    public function is_for_fields() {
        return false;
    }

    public function need_value_detect() {
        return false;
    }
}
