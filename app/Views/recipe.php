<?php

use Timpla\Services\Quantity;

$r = $recipe;
$tagNames = Timpla\DB::all('SELECT t.name FROM tags t JOIN recipe_tags rt ON t.id=rt.tag_id WHERE rt.recipe_id=?', [$r['id']]);
?>

<article class="container section recipe-detail" data-recipe-id="<?= (int)$r['id'] ?>">
    <?php if ($r['status'] === 'draft'): ?>
        <div class="notice">
            Owner preview • This draft is not publicly accessible.
            <a href="<?= e(url('owner/recipes/' . $r['id'] . '/edit')) ?>">Return to editor</a>
        </div>
    <?php endif; ?>

    <a class="breadcrumb no-print" href="<?= e(url('recipes')) ?>">The cookbook / <?= e($r['category'] ?: 'All recipes') ?></a>

    <div class="recipe-heading">
        <div>
            <p class="eyebrow"><?= e($r['category'] ?: 'FROM THE KITCHEN') ?></p>
            <h1><?= e($r['title'] ?: 'Untitled draft') ?></h1>
            <p class="lead"><?= e($r['description']) ?></p>

            <?php if ($r['is_sample']): ?>
                <p class="sample-label">Sample recipe • pending owner review. This is not a tested original recipe by Franklin.</p>
            <?php endif; ?>

            <div class="tags">
                <?php foreach ($tagNames as $t): ?>
                    <span class="pill"><?= e($t['name']) ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="recipe-actions no-print">
            <a class="button" href="#recipe-body">Jump to Recipe</a>

            <button class="button secondary" data-favorite="<?= (int)$r['id'] ?>" aria-pressed="false">
                <?= icon('heart') ?>Save to Favorites
            </button>

            <button class="button secondary" id="share-recipe">
                <?= icon('share') ?>Share Recipe
            </button>

            <button class="button secondary" data-print>
                <?= icon('print') ?>Print Recipe
            </button>
        </div>
    </div>

    <img
        class="detail-cover"
        src="<?= e(image_url($r['cover_image_id'] ? (int)$r['cover_image_id'] : null)) ?>"
        alt="<?= e($r['cover_alt'] ?: $r['title']) ?>"
        style="object-position:<?= (int)$r['focal_x'] ?>% <?= (int)$r['focal_y'] ?>%">

    <div class="time-grid">
        <?php foreach (['prep_minutes' => 'Prep', 'cook_minutes' => 'Cook', 'rest_minutes' => 'Rest'] as $k => $label): ?>
            <div>
                <span><?= $label ?></span>
                <strong><?= (int)$r[$k] ?> min</strong>
            </div>
        <?php endforeach; ?>

        <div>
            <span>Total time</span>
            <strong><?= total_time($r) ?> min</strong>
        </div>

        <div>
            <span>Difficulty</span>
            <strong><?= e($r['difficulty']) ?></strong>
        </div>
    </div>

    <?php if ($r['story']): ?>
        <div class="recipe-story prose">
            <p><?= nl2br(e($r['story'])) ?></p>
        </div>
    <?php endif; ?>

    <div id="recipe-body" class="recipe-body">
        <aside class="ingredients-panel">
            <div class="section-heading">
                <h2>Ingredients</h2>
                <?= icon('servings') ?>
            </div>

            <div class="serving-control">
                <label for="servings">
                    Servings
                    <span class="muted"><?= e($r['serving_label']) ?></span>
                </label>

                <input
                    type="number"
                    id="servings"
                    min="0.001"
                    max="9999999"
                    step="any"
                    value="<?= e((float)$r['servings'] > 0 ? (float)$r['servings'] : 1) ?>">

                <button class="text-button no-print" id="reset-servings">Use original servings</button>
            </div>

            <p class="print-servings">
                For <strong id="servings-label"><?= e((float)$r['servings']) ?></strong> <?= e($r['serving_label']) ?>
            </p>

            <?php foreach ($r['groups'] as $gi => $g): ?>
                <h3 class="ingredient-group-title"><?= e($g['name']) ?></h3>

                <ul class="ingredient-list">
                    <?php foreach ($g['items'] as $ii => $i): ?>
                        <li>
                            <label>
                                <input type="checkbox" data-ingredient-check="<?= $gi . '-' . $ii ?>">
                                <span>
                                    <strong data-quantity="<?= e($i['quantity'] ?? '') ?>"><?= e($i['quantity'] !== null ? Quantity::format((float)$i['quantity']) : $i['amount_text']) ?></strong> <?= e($i['unit']) ?> <?= e($i['name']) ?>
                                    <?php if ($i['note']): ?>
                                        <small><?= e($i['note']) ?></small>
                                    <?php endif; ?>
                                </span>
                            </label>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endforeach; ?>

            <p class="small muted">Quantities scale exactly, including whole items such as eggs; adjust practically as needed. Cooking times stay unchanged. Larger batches may need different timing.</p>

            <button class="button full no-print" id="add-shopping">
                <?= icon('bag') ?>Add to Shopping List
            </button>
        </aside>

        <section class="instructions-panel">
            <div class="section-heading">
                <h2>Let’s make it.</h2>
                <button id="start-cooking" class="button no-print">Start Cooking</button>
            </div>

            <ol class="steps">
                <?php foreach ($r['steps'] as $si => $step): ?>
                    <li>
                        <span class="step-number"><?= $si + 1 ?></span>

                        <div>
                            <?php if ($step['title']): ?>
                                <h3><?= e($step['title']) ?></h3>
                            <?php endif; ?>

                            <p><?= nl2br(e($step['body'])) ?></p>

                            <?php if ($step['image_id']): ?>
                                <img
                                    class="step-photo"
                                    src="<?= e(image_url((int)$step['image_id'], 480)) ?>"
                                    alt="<?= e($step['image_alt']) ?>"
                                    loading="lazy">
                            <?php endif; ?>

                            <?php if ($step['timer_seconds']): ?>
                                <p class="small muted">
                                    <?= icon('clock') ?> Suggested timer: <?= e(Quantity::format((float)$step['timer_seconds'] / 60)) ?> min
                                </p>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>

            <?php foreach (['tips' => 'Cook’s notes', 'substitutions' => 'Make it your own', 'storage_notes' => 'Storage & reheating'] as $key => $heading): if ($r[$key]): ?>
                    <div class="recipe-note">
                        <h3><?= $heading ?></h3>
                        <p><?= nl2br(e($r[$key])) ?></p>
                    </div>
            <?php endif;
            endforeach; ?>

            <?php if ($r['source_name'] || $r['source_url']): ?>
                <p class="small">
                    Source / inspiration:
                    <?php if ($r['source_url']): ?>
                        <a href="<?= e($r['source_url']) ?>" rel="noopener noreferrer"><?= e($r['source_name'] ?: $r['source_url']) ?></a>
                    <?php else: ?>
                        <?= e($r['source_name']) ?>
                    <?php endif; ?>
                </p>
            <?php endif; ?>
        </section>
    </div>

    <p class="print-only">
        Recipe URL: <?= e(url('recipes/' . $r['slug'])) ?>
        <br>
        Created by Franklin Oliveros
    </p>
</article>

<?php if ($related): ?>
    <section class="container section no-print">
        <p class="eyebrow">KEEP COOKING</p>
        <h2>You might also like</h2>

        <div class="recipe-grid">
            <?php foreach ($related as $card) require ROOT . '/app/Views/card.php'; ?>
        </div>
    </section>
<?php endif; ?>

<dialog id="cooking-dialog" aria-labelledby="cooking-title">
    <div class="cooking-top">
        <h2 id="cooking-title"><?= e($r['title']) ?></h2>

        <button id="close-cooking" class="icon-button" aria-label="Close cooking mode">
            <?= icon('close') ?>
        </button>
    </div>

    <div id="outdated-progress" class="notice hidden">
        This recipe has changed. Start fresh to use the updated steps.
        <button id="reset-outdated" class="button secondary">Reset outdated progress</button>
        <button id="keep-progress" class="text-button">Keep my checklist</button>
    </div>

    <p id="step-position" class="eyebrow"></p>
    <h3 id="cooking-step-title"></h3>
    <p id="cooking-step-body" class="cooking-text"></p>
    <img id="cooking-step-photo" class="step-photo hidden" alt="">

    <label class="check-label">
        <input id="step-done" type="checkbox">
        Mark step complete
    </label>

    <div id="timer-panel" class="timer-panel">
        <output id="timer-display" aria-live="off">00:00</output>

        <div class="button-row">
            <button id="timer-start" class="button">Start timer</button>
            <button id="timer-pause" class="button secondary">Pause</button>
            <button id="timer-cancel" class="text-button">Cancel</button>
        </div>

        <p id="timer-status" role="status"></p>
    </div>

    <div class="button-row cooking-navigation">
        <button id="previous-step" class="button secondary">Previous</button>
        <button id="next-step" class="button">Next</button>
    </div>

    <details>
        <summary>Ingredient checklist</summary>
        <div id="cooking-ingredients"></div>
    </details>

    <div class="cooking-bottom">
        <button id="reset-progress" class="text-button">Reset Progress</button>
        <p class="small muted">Progress stays in this browser. Timer alerts may not fire while the page is closed or suspended.</p>
    </div>
</dialog>

<div id="recipe-data" hidden data-json="<?= e(json_data($r)) ?>"></div>

<?php
if (!$private):
    $ingredients = [];
    foreach ($r['groups'] as $g)
        foreach ($g['items'] as $i)
            $ingredients[] = trim(($i['quantity'] !== null ? Quantity::format((float)$i['quantity']) : $i['amount_text']) . ' ' . $i['unit'] . ' ' . $i['name'] . ($i['note'] ? ', ' . $i['note'] : ''));
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Recipe',
        'name' => $r['title'],
        'description' => $r['description'],
        'image' => image_url($r['cover_image_id'] ? (int)$r['cover_image_id'] : null),
        'recipeYield' => [(string)(float)$r['servings'] . ' ' . $r['serving_label']],
        'prepTime' => 'PT' . (int)$r['prep_minutes'] . 'M',
        'cookTime' => 'PT' . (int)$r['cook_minutes'] . 'M',
        'totalTime' => 'PT' . total_time($r) . 'M',
        'recipeCategory' => $r['category'] ?: '',
        'recipeIngredient' => $ingredients,
        'recipeInstructions' => array_map(fn($s) => [
            '@type' => 'HowToStep',
            'name' => $s['title'],
            'text' => $s['body']
        ], $r['steps'])
    ];
?>
    <script type="application/ld+json">
        <?= json_data($schema) ?>
    </script>
<?php endif; ?>