<?php

namespace DynamicElementorExtension\Modules\Conditions;

/** Predicates shared by the JetEngine and CrocoBuilder visibility integrations. */
final class LearningVisibility {
    public static function course_access_type(array $args, ?\WP_Post $post): bool {
        if (!$post) {
            return false;
        }

        $course_id = $post->ID;

        if ('sfwd-courses' !== get_post_type($course_id)) {
            return false;
        }

        $course_access_type = learndash_get_setting($course_id, 'course_price_type');
        $selected_access_type = isset($args['condition_settings']['course_access_type']) ? $args['condition_settings']['course_access_type'] : 'open';

        $type = isset($args['type']) ? $args['type'] : 'show';
        return ('hide' === $type) ? ($course_access_type !== $selected_access_type) : ($course_access_type === $selected_access_type);
    }

    public static function course_certificates_available(array $args, ?\WP_Post $post): bool {
        if (!$post) {
            return false;
        }

        $course_id = $post->ID;

        if ('sfwd-courses' != get_post_type($course_id)) {
            return false;
        }

        $certificate_id = learndash_get_setting($course_id, 'certificate');
        $certificate_available = !empty($certificate_id);

        $type = isset($args['type']) ? $args['type'] : 'show';
        return ('hide' === $type) ? !$certificate_available : $certificate_available;
    }

    public static function course_not_purchased(array $args, ?\WP_Post $post): bool {
        if (!$post) {
            return false;
        }

        $user_id = get_current_user_id();

        $course_id = $post->ID;

        if ('sfwd-courses' != get_post_type($course_id)) {
            return false;
        }

        $has_access = sfwd_lms_has_access($course_id, $user_id);

        $type = isset($args['type']) ? $args['type'] : 'show';
        return ('hide' === $type) ? $has_access : !$has_access;
    }

    public static function course_part_of_group(array $args, ?\WP_Post $post): bool {
        if (!$post) {
            return false;
        }

        $course_id = $post->ID;

        if ('sfwd-courses' !== get_post_type($course_id)) {
            return false;
        }

        $course_groups = learndash_get_course_groups($course_id);

        return !empty($course_groups);
    }

    public static function get_learndash_groups() {
        $groups = get_posts([
            'post_type'      => 'groups',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        ]);

        $options = [];
        foreach ($groups as $group) {
            $options[$group->ID] = $group->post_title;
        }

        return $options;
    }

    public static function course_part_of_specific_groups(array $args, ?\WP_Post $post): bool {
        if (!$post) {
            return false;
        }

        $course_id = $post->ID;

        if ('sfwd-courses' !== get_post_type($course_id)) {
            return false;
        }

        $course_groups = learndash_get_course_groups($course_id);

        $selected_groups = isset($args['condition_settings']['selected_groups']) ? $args['condition_settings']['selected_groups'] : [];

        $course_name_contain = isset($args['condition_settings']['course_name_contain']) ? $args['condition_settings']['course_name_contain'] : '';

        $is_in_group = !empty(array_intersect($course_groups, $selected_groups));
        if (!$is_in_group && '' !== $course_name_contain) {
            foreach ($course_groups as $group_id) {
                $group = get_post($group_id);
                if ($group && 'publish' === $group->post_status && stripos($group->post_title, $course_name_contain) !== false) {
                    $is_in_group = true;
                    break;
                }
            }
        }

        $type = isset($args['type']) ? $args['type'] : 'show';

        return $type === 'hide' ? !$is_in_group : $is_in_group;
    }

    public static function ld_current_user_purchased_current_course(array $args, ?\WP_Post $post): bool {
        if (!$post) {
            return false;
        }

        $user_id = get_current_user_id();

        if (!$user_id) {
            return false;
        }

        $course_id = $post->ID;

        if ('sfwd-courses' != get_post_type($course_id)) {
            return false;
        }

        $user_courses = ld_get_mycourses($user_id);
        $has_purchased = in_array($course_id, $user_courses);

        $type = isset($args['type']) ? $args['type'] : 'show';
        return ('hide' === $type) ? !$has_purchased : $has_purchased;
    }

    public static function ld_not_have_enough_points(array $args, ?\WP_Post $post): bool {
        if (!$post) {
            return false;
        }

        $user_id = get_current_user_id();

        if (!$user_id) {
            return false;
        }

        $course_id = $post->ID;

        if ('sfwd-courses' !== get_post_type($course_id)) {
            return false;
        }

        if (sfwd_lms_has_access($course_id, $user_id)) {
            return false;
        }

        $user_points = learndash_get_user_course_points($user_id);
        $course_access_points = learndash_get_setting($course_id, 'course_points_access');

        return (!empty($course_access_points) && ($user_points < $course_access_points));
    }

    private static function is_lesson_post_type( $lesson_id ) {
        $lesson_slug = self::get_lesson_post_type();
        return $lesson_slug === get_post_type( $lesson_id );
    }

    private static function is_lesson_completed_by_user( $lesson_id, $user_id ) {
        $completed = learndash_is_lesson_complete( $user_id, $lesson_id );

        if ( $completed ) {
            return true;
        }

        $course_id = self::resolve_course_id( $lesson_id );
        if ( $course_id ) {
            $completed = learndash_is_lesson_complete( $user_id, $lesson_id, $course_id );
        }

        return (bool) $completed;
    }

    public static function get_lesson_post_type() {
        return function_exists( 'learndash_get_post_type_slug' )
            ? learndash_get_post_type_slug( 'lesson' )
            : 'sfwd-lessons';
    }

    private static function resolve_course_id( $step_id ) {
        $course_id = (int) learndash_get_course_id( $step_id );

        if ( ! $course_id && function_exists( 'learndash_get_step_course_id' ) ) {
            $course_id = (int) learndash_get_step_course_id( $step_id );
        }

        return $course_id;
    }

    public static function ld_selected_lessons_completed(array $args): bool {
        if ( ! function_exists( 'learndash_is_lesson_complete' ) || ! function_exists( 'learndash_get_course_id' ) ) {
            return false;
        }

        $user_id = get_current_user_id();
        if ( ! $user_id ) {
            return false;
        }

        $selected = isset( $args['condition_settings']['selected_lessons'] ) ? (array) $args['condition_settings']['selected_lessons'] : [];
        $selected = array_filter( array_map( 'absint', $selected ) );

        if ( empty( $selected ) ) {
            return false;
        }

        $has_completed = false;

        foreach ( $selected as $lesson_id ) {
            if ( ! $lesson_id ) {
                continue;
            }

            if ( ! self::is_lesson_post_type( $lesson_id ) ) {
                continue;
            }

            if ( self::is_lesson_completed_by_user( $lesson_id, $user_id ) ) {
                $has_completed = true;
                break;
            }
        }

        $type = isset( $args['type'] ) ? $args['type'] : 'show';

        return ( 'hide' === $type ) ? ! $has_completed : $has_completed;
    }

    public static function get_quiz_post_type() {
        return function_exists( 'learndash_get_post_type_slug' )
            ? learndash_get_post_type_slug( 'quiz' )
            : 'sfwd-quiz';
    }

    private static function is_quiz_completed_by_user( $quiz_id, $user_id ) {
        $course_id = (int) learndash_get_course_id( $quiz_id );
        $lesson_id = (int) get_post_meta( $quiz_id, 'lesson', true );

        if ( $lesson_id && 'sfwd-lessons' !== get_post_type( $lesson_id ) && function_exists( 'learndash_get_post_type_slug' ) ) {
            $lesson_slug = learndash_get_post_type_slug( 'lesson' );
            if ( $lesson_slug !== get_post_type( $lesson_id ) ) {
                $lesson_id = 0;
            }
        }

        if ( $course_id && ! $lesson_id && function_exists( 'learndash_get_course_lessons_list' ) ) {
            $lessons = learndash_get_course_lessons_list( $course_id, $user_id );
            foreach ( $lessons as $lesson ) {
                $quiz_list = learndash_get_lesson_quiz_list( $lesson['post']->ID );
                foreach ( $quiz_list as $quiz ) {
                    if ( (int) $quiz['post']->ID === $quiz_id ) {
                        $lesson_id = (int) $lesson['post']->ID;
                        break 2;
                    }
                }
            }
        }

        $completed = learndash_is_quiz_complete( $user_id, $quiz_id, $course_id, $lesson_id );

        if ( ! $completed ) {
            $completed = learndash_is_quiz_complete( $user_id, $quiz_id );
        }

        if ( ! $completed && function_exists( 'learndash_user_quiz_check' ) ) {
            $completed = learndash_user_quiz_check( $user_id, $quiz_id );
        }

        return (bool) $completed;
    }

    public static function ld_selected_quizzes_completed(array $args): bool {
        if ( ! function_exists( 'learndash_is_quiz_complete' ) || ! function_exists( 'learndash_get_post_type_slug' ) ) {
            return false;
        }

        $user_id = get_current_user_id();
        if ( ! $user_id ) {
            return false;
        }

        $selected = isset( $args['condition_settings']['selected_quizzes'] ) ? (array) $args['condition_settings']['selected_quizzes'] : [];
        $selected = array_filter( array_map( 'absint', $selected ) );

        if ( empty( $selected ) ) {
            return false;
        }

        $quiz_post_type = self::get_quiz_post_type();
        $has_completed  = false;

        foreach ( $selected as $quiz_id ) {
            if ( ! $quiz_id || $quiz_post_type !== get_post_type( $quiz_id ) ) {
                continue;
            }

            if ( self::is_quiz_completed_by_user( $quiz_id, $user_id ) ) {
                $has_completed = true;
                break;
            }
        }

        $type = isset( $args['type'] ) ? $args['type'] : 'show';

        return ( 'hide' === $type ) ? ! $has_completed : $has_completed;
    }

    private static function get_seat_limit($course_id) {
        $course_meta = get_post_meta($course_id, '_sfwd-courses', true);
        return isset($course_meta['sfwd-courses_course_seats_limit']) && is_numeric($course_meta['sfwd-courses_course_seats_limit'])
            ? (int)$course_meta['sfwd-courses_course_seats_limit']
            : '';
    }

    private static function get_enrolled_users_count($course_id) {
        $user_query = new \WP_User_Query([
            'fields' => 'ID',
            'number' => 1,
            'count_total' => true,
            'meta_query' => [
                [
                    'key'     => 'course_' . $course_id . '_access_from',
                    'compare' => 'EXISTS',
                ],
            ],
        ]);
        return $user_query->get_total();
    }

    public static function ld_student_limit_reached(array $args, ?\WP_Post $post): bool {
        if (!$post) {
            return false;
        }

        if ('sfwd-courses' !== get_post_type($post)) {
            return false;
        }

        $course_id = $post->ID;

        $seat_limit = self::get_seat_limit($course_id);
        if ('' === $seat_limit) {
            return false;
        }

        $enrolled_users_count = self::get_enrolled_users_count($course_id);
        $limit_reached = ($enrolled_users_count >= $seat_limit);

        $type = isset($args['type']) ? $args['type'] : 'show';
        return ('hide' === $type) ? !$limit_reached : $limit_reached;
    }

    public static function ld_user_completed_current_course(array $args, ?\WP_Post $post): bool {
        if (!$post) {
            return false;
        }

        $user_id = get_current_user_id();

        if ( !$user_id ) {
            return false;
        }

        $course_id = isset($post->ID) ? $post->ID : 0;

        if ( 'sfwd-courses' !== get_post_type( $course_id ) ) {
            return false;
        }

        $completed = learndash_course_completed( $user_id, $course_id );

        $type = isset( $args['type'] ) ? $args['type'] : 'show';
        return ('hide' === $type) ? !$completed : $completed;
    }

    public static function ld_user_current_course_not_started(array $args, ?\WP_Post $post): bool {
        if (!$post) {
            return false;
        }

        $user_id = get_current_user_id();
        if ( ! $user_id ) {
            return false;
        }

        $course_id = isset( $post->ID ) ? $post->ID : 0;

        if ( 'sfwd-courses' !== get_post_type( $course_id ) ) {
            return false;
        }

        if ( ! sfwd_lms_has_access( $course_id, $user_id ) ) {
            return false;
        }

        $progress = learndash_course_progress( [
            'user_id'   => $user_id,
            'course_id' => $course_id,
            'array'     => true,
        ] );

        $not_started = false;
        if ( isset( $progress['completed'] ) ) {
            $not_started = ( 0 === (int) $progress['completed'] );
        }

        $type = isset( $args['type'] ) ? $args['type'] : 'show';

        return ( 'hide' === $type )
            ? ! $not_started
            : $not_started;
    }
}
