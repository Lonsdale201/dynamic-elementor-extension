<?php

namespace DynamicElementorExtension\Modules\DynamicVisibility;

use DynamicElementorExtension\Modules\Conditions\LearningVisibility;
use Jet_Engine\Modules\Dynamic_Visibility\Conditions\Base;

class LDSelectedQuizzesCompleted extends Base {

    public function get_id() {
        return 'ld-selected-quizzes-completed';
    }

    public function get_name() {
        return __( 'Quizzes Completed', 'hw-ele-woo-dynamic' );
    }

    public function get_group() {
        return 'LearnDash';
    }

    public function check( $args = [] ) {
        return LearningVisibility::ld_selected_quizzes_completed($args);
    }

    public function get_custom_controls() {
        return [
            'selected_quizzes' => [
                'label'    => __( 'Select Quizzes', 'hw-ele-woo-dynamic' ),
                'type'     => 'select2',
                'multiple' => true,
                'default'  => [],
                'options'  => $this->get_quiz_options(),
            ],
        ];
    }

    private function get_quiz_options() {
        $quiz_post_type = $this->get_quiz_post_type();

        $quizzes = get_posts([
            'post_type'      => $quiz_post_type,
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
            'fields'         => 'ids',
        ]);

        $options = [];

        foreach ( $quizzes as $quiz_id ) {
            $options[ $quiz_id ] = get_the_title( $quiz_id );
        }

        return $options;
    }

    private function get_quiz_post_type() {
        return LearningVisibility::get_quiz_post_type();
    }

    public function is_for_fields() {
        return false;
    }

    public function need_value_detect() {
        return false;
    }
}
