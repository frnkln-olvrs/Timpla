<?php
$r = $recipe;
?>

<section class="container section editor-page">
    <?php require ROOT . '/app/Views/owner-nav.php'; ?>

    <div class="section-heading">
        <div>
            <p class="eyebrow">RECIPE BUILDER</p>
            <h1><?= $r['id'] ? 'Make it your own.' : 'A fresh page.' ?></h1>
        </div>

        <span class="pill"><?= e($r['status']) ?></span>
    </div>

    <?php if ($errors): ?>
        <div class="notice error" role="alert">
            <h2>Check your recipe</h2>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <noscript>
        <div class="notice error">The recipe builder needs JavaScript for ordered ingredient and step editing.</div>
    </noscript>

    <form id="recipe-editor" method="post" enctype="multipart/form-data" class="stack">
        <?= csrf_field() ?>

        <input type="hidden" name="version" value="<?= (int)$r['version'] ?>">
        <input
            id="recipe-data-input"
            type="hidden"
            name="recipe_data"
            value="<?= e($_POST['recipe_data'] ?? json_data(['groups' => $r['groups'], 'steps' => $r['steps']])) ?>">

        <section class="panel">
            <p class="eyebrow">01 / THE BASICS</p>
            <h2>Give your recipe a name.</h2>

            <div class="form-grid">
                <?php
                field('Recipe title', 'title', $r['title'], 'text', 'maxlength="180"');
                field('URL slug', 'slug', $r['slug'], 'text', 'maxlength="190" pattern="[a-z0-9]+(-[a-z0-9]+)*"');
                ?>
            </div>

            <p class="small muted">Leave a new slug blank to generate it. Changing a published slug changes its public link; changing the title alone keeps the current link.</p>

            <?php
            textarea('Short description', 'description', $r['description']);
            textarea('Recipe story / introduction', 'story', $r['story'], 5);
            ?>

            <div class="form-grid">
                <label class="field">
                    <span>Category</span>
                    <select name="category_id">
                        <option value="">Uncategorized</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $r['category_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label class="field">
                    <span>Difficulty</span>
                    <select name="difficulty">
                        <?php foreach (['Easy', 'Medium', 'Advanced'] as $v): ?>
                            <option <?= $r['difficulty'] === $v ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>

            <fieldset>
                <legend>Tags</legend>

                <div class="tags">
                    <?php foreach ($tags as $t): ?>
                        <label class="check-label">
                            <input
                                name="tags[]"
                                type="checkbox"
                                value="<?= $t['id'] ?>"
                                <?= in_array($t['id'], $r['tags']) ? 'checked' : '' ?>>
                            <?= e($t['name']) ?>
                        </label>
                    <?php endforeach; ?>

                    <?php if (!$tags): ?>
                        <p class="muted small">Add tags in Categories & tags.</p>
                    <?php endif; ?>
                </div>
            </fieldset>

            <div class="form-grid times">
                <?php
                field('Prep (minutes)', 'prep_minutes', $r['prep_minutes'], 'number', 'min="0" max="100000"');
                field('Cook (minutes)', 'cook_minutes', $r['cook_minutes'], 'number', 'min="0" max="100000"');
                field('Rest / chill (minutes)', 'rest_minutes', $r['rest_minutes'], 'number', 'min="0" max="100000"');
                ?>
            </div>

            <p>
                Total time: <output id="total-time"><?= total_time($r) ?></output> minutes
            </p>

            <div class="form-grid">
                <?php
                field('Default servings', 'servings', $r['servings'], 'number', 'min="0" max="9999999" step="any"');
                field('Serving label', 'serving_label', $r['serving_label'], 'text', 'maxlength="60" placeholder="people, bowls, pieces…"');
                ?>
            </div>
        </section>

        <section class="panel">
            <p class="eyebrow">02 / FOOD PHOTOGRAPHY</p>
            <h2>The first bite is with the eyes.</h2>

            <?php if ($r['cover_image_id']): ?>
                <img
                    class="editor-cover"
                    src="<?= e(image_url((int)$r['cover_image_id'], 480)) ?>"
                    alt="Current cover">

                <label class="check-label">
                    <input type="checkbox" name="remove_cover">
                    Remove current cover
                </label>
            <?php endif; ?>

            <label class="field">
                <span>Cover photograph (JPEG, PNG, WebP)</span>
                <input type="file" name="cover" accept="image/jpeg,image/png,image/webp">
            </label>

            <p class="small muted">Up to <?= e(round(config('upload_max_bytes') / 1048576, 1)) ?> MB and <?= e(config('upload_max_dimension')) ?> pixels per side. New photographs replace the current image when you save.</p>

            <?php field('Cover alt text', 'cover_alt', $r['cover_alt'], 'text', 'maxlength="250"'); ?>

            <div class="form-grid">
                <?php
                field('Horizontal focal point (0–100%)', 'focal_x', $r['focal_x'], 'number', 'min="0" max="100"');
                field('Vertical focal point (0–100%)', 'focal_y', $r['focal_y'], 'number', 'min="0" max="100"');
                ?>
            </div>
        </section>

        <section class="panel">
            <p class="eyebrow">03 / INGREDIENTS</p>
            <h2>Everything you need.</h2>

            <p class="muted small">Use quantities like 1.5, 1/2, or 1 1/2. For “to taste,” leave quantity empty and use Text amount.</p>

            <div id="ingredient-editor"></div>

            <button id="add-group" type="button" class="button secondary">Add ingredient group</button>
        </section>

        <section class="panel">
            <p class="eyebrow">04 / METHOD</p>
            <h2>One step at a time.</h2>

            <div id="step-editor"></div>

            <button id="add-step" type="button" class="button secondary">Add instruction step</button>
        </section>

        <section class="panel">
            <p class="eyebrow">05 / THE LITTLE DETAILS</p>
            <h2>Notes from the kitchen.</h2>

            <?php
            textarea('Cooking tips', 'tips', $r['tips']);
            textarea('Substitutions', 'substitutions', $r['substitutions']);
            textarea('Storage & reheating notes', 'storage_notes', $r['storage_notes']);
            ?>

            <div class="form-grid">
                <?php
                field('Source / inspiration credit', 'source_name', $r['source_name'], 'text', 'maxlength="250"');
                field('Source URL', 'source_url', $r['source_url'], 'url', 'maxlength="2048" placeholder="https://…"');
                ?>
            </div>

            <?php if (\Timpla\Services\Auth::owner()): ?>
                <label class="check-label">
                    <input type="checkbox" name="featured" <?= $r['featured'] ? 'checked' : '' ?>>
                    Feature on the homepage when published
                </label>
                <label class="check-label">
                    <input type="checkbox" name="is_sample" <?= $r['is_sample'] ? 'checked' : '' ?>>
                    Label as sample content pending owner review
                </label>
            <?php endif; ?>
        </section>

        <div class="editor-save">
            <span class="small">Drafts can be incomplete. Publishing requires the essentials.</span>

            <div class="button-row">
                <button name="intent" value="draft" class="button secondary">Save Draft<?= $r['status'] === 'published' ? ' & Unpublish' : '' ?></button>
                <?php if (\Timpla\Services\Auth::owner()): ?>
                    <button name="intent" value="preview" class="button secondary">Save & Preview</button>
                    <button name="intent" value="publish" class="button">Publish</button>
                <?php else: ?>
                    <span class="small muted">Your draft will be reviewed by the owner before publishing.</span>
                <?php endif; ?>
            </div>
        </div>
    </form>
</section>