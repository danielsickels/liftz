<?php
/**
 * Template part for Brogram workout detail view
 * Shows warmup + workout tables with weight inputs for the user to track their progress, Save & Complete buttons.
 *
 * @package Liftz
 */

global $workoutProgram, $exerciseDescriptions;

$workout_index = (int) get_query_var('workout_index');
$workout = $workoutProgram[$workout_index] ?? null;

if (!$workout) {
    return;
}

$type = ($workout_index % 3 === 0) ? 'Push' : (($workout_index % 3 === 1) ? 'Pull' : 'Legs');
$day_num = sprintf('%02d', $workout_index + 1);
$icon_class = ($workout_index % 3 === 0) ? 'fa-dumbbell' : (($workout_index % 3 === 1) ? 'fa-weight-hanging' : 'fa-bolt');

$brogram_data = brogram_get_data();
$saved_weights = $brogram_data[$workout_index]['weights'] ?? [];

$warmup = $workout['warmup'] ?? [];
$workout_exercises = $workout['workout'] ?? [];
$grid_url = get_permalink();
?>

<div class="brogram-workout">
    <div class="brogram-workout__header">
        <a href="<?php echo esc_url($grid_url); ?>" class="brogram-workout__back">&larr; Back to grid</a>
        <div class="brogram-workout__title">
            <span class="brogram-workout__day">Day <?php echo esc_html($day_num); ?></span>
            <i class="fa-solid <?php echo esc_attr($icon_class); ?>" aria-hidden="true"></i>
        </div>
        <h2 class="brogram-workout__type"><?php echo esc_html($type); ?> Workout</h2>
    </div>

    <form method="post" action="" class="brogram-workout__form">
        <?php wp_nonce_field('brogram_save_' . $workout_index, 'brogram_nonce'); ?>

        <div class="brogram-workout__table">
            <div class="brogram-workout__row brogram-workout__row--header">
                <div class="brogram-workout__cell brogram-workout__cell--name"><strong>Warmup</strong></div>
                <div class="brogram-workout__cell"><strong>Sets</strong></div>
                <div class="brogram-workout__cell"><strong>Reps</strong></div>
                <div class="brogram-workout__cell brogram-workout__cell--weight"><strong>Max Weight</strong></div>
            </div>
            <?php foreach ($warmup as $i => $ex) : ?>
                <div class="brogram-workout__row">
                    <div class="brogram-workout__cell brogram-workout__cell--name">
                        <span><?php echo esc_html(($i + 1) . '. ' . $ex['name']); ?></span>
                        <?php $desc = $exerciseDescriptions[$ex['name']] ?? ''; ?>
                        <?php if ($desc) : ?>
                            <button type="button" class="brogram-workout__help" data-exercise-name="<?php echo esc_attr($ex['name']); ?>" data-exercise-desc="<?php echo esc_attr($desc); ?>" aria-label="View description for <?php echo esc_attr($ex['name']); ?>"><i class="fa-regular fa-circle-question" aria-hidden="true"></i></button>
                        <?php endif; ?>
                    </div>
                    <div class="brogram-workout__cell"><?php echo esc_html($ex['sets']); ?></div>
                    <div class="brogram-workout__cell"><?php echo esc_html($ex['reps']); ?></div>
                    <div class="brogram-workout__cell brogram-workout__cell--weight"><input type="text" disabled placeholder="N/A" aria-label="Warmup weight"></div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="brogram-workout__table">
            <div class="brogram-workout__row brogram-workout__row--header">
                <div class="brogram-workout__cell brogram-workout__cell--name"><strong>Workout</strong></div>
                <div class="brogram-workout__cell"><strong>Sets</strong></div>
                <div class="brogram-workout__cell"><strong>Reps</strong></div>
                <div class="brogram-workout__cell brogram-workout__cell--weight"><strong>Max Weight</strong></div>
            </div>
            <?php foreach ($workout_exercises as $i => $ex) : ?>
                <div class="brogram-workout__row">
                    <div class="brogram-workout__cell brogram-workout__cell--name">
                        <span><?php echo esc_html(($i + 1) . '. ' . $ex['name']); ?></span>
                        <?php $desc = $exerciseDescriptions[$ex['name']] ?? ''; ?>
                        <?php if ($desc) : ?>
                            <button type="button" class="brogram-workout__help" data-exercise-name="<?php echo esc_attr($ex['name']); ?>" data-exercise-desc="<?php echo esc_attr($desc); ?>" aria-label="View description for <?php echo esc_attr($ex['name']); ?>"><i class="fa-regular fa-circle-question" aria-hidden="true"></i></button>
                        <?php endif; ?>
                    </div>
                    <div class="brogram-workout__cell"><?php echo esc_html($ex['sets']); ?></div>
                    <div class="brogram-workout__cell"><?php echo esc_html($ex['reps']); ?></div>
                    <div class="brogram-workout__cell brogram-workout__cell--weight">
                        <input type="text" name="weights[<?php echo esc_attr($ex['name']); ?>]" value="<?php echo esc_attr($saved_weights[$ex['name']] ?? ''); ?>" placeholder="14" aria-label="Weight for <?php echo esc_attr($ex['name']); ?>">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="brogram-workout__actions">
            <button type="submit" name="brogram_action" value="save" class="brogram-workout__btn">Save &amp; Exit</button>
            <button type="submit" name="brogram_action" value="complete" class="brogram-workout__btn brogram-workout__btn--primary">Complete</button>
        </div>
    </form>
</div>
