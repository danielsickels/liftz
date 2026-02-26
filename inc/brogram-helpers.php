<?php
/**
 * Brogram data persistence helpers
 * Uses user meta for logged-in users, session for guests.
 *
 * @package Liftz
 */

if (!function_exists('brogram_get_data')) {
    /**
     * Get all Brogram progress data.
     *
     * @return array Associative array: [workout_index => ['weights' => [...], 'isComplete' => bool]]
     */
    function brogram_get_data() {
        if (is_user_logged_in()) {
            $data = get_user_meta(get_current_user_id(), 'brogram', true);
            return is_array($data) ? $data : [];
        }
        return isset($_SESSION['brogram']) && is_array($_SESSION['brogram']) ? $_SESSION['brogram'] : [];
    }
}

if (!function_exists('brogram_save_data')) {
    /**
     * Save all Brogram progress data.
     *
     * @param array $data Associative array: [workout_index => ['weights' => [...], 'isComplete' => bool]]
     */
    function brogram_save_data($data) {
        if (!is_array($data)) {
            return;
        }
        if (is_user_logged_in()) {
            update_user_meta(get_current_user_id(), 'brogram', $data);
        } else {
            if (!isset($_SESSION)) {
                return;
            }
            $_SESSION['brogram'] = $data;
        }
    }
}

if (!function_exists('brogram_save_workout')) {
    /**
     * Save a single workout's progress.
     *
     * @param int   $workout_index Workout index (0-29).
     * @param array $weights       Exercise name => weight.
     * @param bool  $is_complete   Whether the workout is marked complete.
     */
    function brogram_save_workout($workout_index, $weights, $is_complete) {
        $data = brogram_get_data();
        $data[$workout_index] = [
            'weights' => $weights,
            'isComplete' => (bool) $is_complete,
        ];
        brogram_save_data($data);
    }
}
