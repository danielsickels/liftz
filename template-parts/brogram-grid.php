<?php
/**
 * Template part for Brogram workout grid
 * Renders all workout cards for users to select and track their progress(Push/Pull/Legs rotation).
 *
 * @package Liftz
 */

global $workoutProgram;

if (empty($workoutProgram)) {
    return;
}

$brogram_data = brogram_get_data();
$completed_workouts = [];
foreach ($brogram_data as $idx => $data) {
    if (!empty($data['isComplete'])) {
        $completed_workouts[] = $idx;
    }
}
?>

<?php if (!is_user_logged_in()) : ?>
    <p class="brogram-guest-notice">
        <a href="<?php echo esc_url(wp_login_url(get_permalink())); ?>">Log in</a>
        <?php if (get_option('users_can_register')) : ?>
            or <a href="<?php echo esc_url(wp_registration_url()); ?>">register</a>
        <?php endif; ?>
        to save your progress permanently.
    </p>
<?php endif; ?>

<div class="brogram-grid">
    <?php foreach ($workoutProgram as $workout_index => $workout) : ?>
        <?php
        $is_locked = ($workout_index > 0) && !in_array($workout_index - 1, $completed_workouts);
        $type = ($workout_index % 3 === 0) ? 'Push' : (($workout_index % 3 === 1) ? 'Pull' : 'Legs');
        $day_num = sprintf('%02d', $workout_index + 1);

        $icon_class = ($workout_index % 3 === 0) ? 'fa-dumbbell' : (($workout_index % 3 === 1) ? 'fa-weight-hanging' : 'fa-bolt');
        $workout_url = add_query_arg('workout', $workout_index, get_permalink());
        ?>
        <?php if ($is_locked) : ?>
            <div class="brogram-card brogram-card--locked" aria-disabled="true" aria-label="Day <?php echo esc_attr($day_num); ?> <?php echo esc_attr($type); ?> – locked until previous workout is completed">
                <div class="brogram-card__header">
                    <span class="brogram-card__day">Day <?php echo esc_html($day_num); ?></span>
                    <i class="fa-solid fa-lock" aria-hidden="true"></i>
                </div>
                <div class="brogram-card__header">
                    <h4 class="brogram-card__type"><?php echo esc_html($type); ?></h4>
                </div>
            </div>
        <?php else : ?>
            <a href="<?php echo esc_url($workout_url); ?>" class="brogram-card brogram-card--unlocked" aria-label="Day <?php echo esc_attr($day_num); ?> <?php echo esc_attr($type); ?> workout">
                <div class="brogram-card__header">
                    <span class="brogram-card__day">Day <?php echo esc_html($day_num); ?></span>
                    <i class="fa-solid <?php echo esc_attr($icon_class); ?>" aria-hidden="true"></i>
                </div>
                <div class="brogram-card__header">
                    <h4 class="brogram-card__type"><?php echo esc_html($type); ?></h4>
                </div>
            </a>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
