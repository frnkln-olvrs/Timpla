<section class="container section editor-page">

    <div class="section-heading">
        <div>
            <p class="eyebrow">RECIPE BUILDER</p>
            <h1>A fresh page.</h1>
        </div>

        <span class="pill">draft</span>
    </div>

    <noscript>
        <div class="notice error">
            The owner recipe builder needs JavaScript for ordered ingredient and step editing.
        </div>
    </noscript>

    <form id="recipe-editor" method="post" enctype="multipart/form-data" class="stack">

        <input type="hidden" name="version" value="1">

        <input id="recipe-data-input" type="hidden" name="recipe_data" value='{"groups":[],"steps":[]}'>

        <section class="panel">
            <p class="eyebrow">01 / THE BASICS</p>
            <h2>Give your recipe a name.</h2>

            <div class="form-grid">
                <label class="field">
                    <span>Recipe title</span>
                    <input type="text" name="title" maxlength="180">
                </label>

                <label class="field">
                    <span>URL slug</span>
                    <input type="text" name="slug" maxlength="190" pattern="[a-z0-9]+(-[a-z0-9]+)*">
                </label>
            </div>

            <p class="small muted">
                Leave a new slug blank to generate it. Changing a published slug changes its public link; changing the title alone keeps the current link.
            </p>

            <label class="field">
                <span>Short description</span>
                <textarea name="description" rows="4"></textarea>
            </label>

            <label class="field">
                <span>Recipe story / introduction</span>
                <textarea name="story" rows="5"></textarea>
            </label>

            <div class="form-grid">
                <label class="field">
                    <span>Category</span>
                    <select name="category_id">
                        <option value="">Uncategorized</option>
                    </select>
                </label>

                <label class="field">
                    <span>Difficulty</span>
                    <select name="difficulty">
                        <option>Easy</option>
                        <option>Medium</option>
                        <option>Advanced</option>
                    </select>
                </label>
            </div>

            <fieldset>
                <legend>Tags</legend>

                <div class="tags">
                    <p class="muted small">
                        Add tags in Categories &amp; tags.
                    </p>
                </div>
            </fieldset>

            <div class="form-grid times">
                <label class="field">
                    <span>Prep (minutes)</span>
                    <input type="number" name="prep_minutes" min="0" max="100000" value="0">
                </label>

                <label class="field">
                    <span>Cook (minutes)</span>
                    <input type="number" name="cook_minutes" min="0" max="100000" value="0">
                </label>

                <label class="field">
                    <span>Rest / chill (minutes)</span>
                    <input type="number" name="rest_minutes" min="0" max="100000" value="0">
                </label>
            </div>

            <p>
                Total time: <output id="total-time">0</output> minutes
            </p>

            <div class="form-grid">
                <label class="field">
                    <span>Default servings</span>
                    <input type="number" name="servings" min="0" max="9999999" step="any" value="1">
                </label>

                <label class="field">
                    <span>Serving label</span>
                    <input type="text" name="serving_label" maxlength="60" placeholder="people, bowls, pieces…">
                </label>
            </div>
        </section>

        <section class="panel">
            <p class="eyebrow">02 / FOOD PHOTOGRAPHY</p>
            <h2>The first bite is with the eyes.</h2>

            <label class="check-label">
                <input type="checkbox" name="remove_cover">
                Remove current cover
            </label>

            <label class="field">
                <span>Cover photograph (JPEG, PNG, WebP)</span>
             type name= accept="image/jpeg,image/png,imag>
            </label>

            <p class="small muted">
                New photographs replace the current image when you save.
            </p>

            <label class="field">
                <span>Cover alt text</span>
                <input type="text" name="cover_alt" maxlength="250">
            </label>

            <div class="form-grid">
                <label class="field">
                    <span>Horizontal focal point (0–100%)</span>
                    <input type="number" name="focal_x" min="0" max="100" value="50">
                </label>

                <label class="field">
                    <span>Vertical focal point (0–100%)</span>
                    <input type="number" name="focal_y" min="0" max="100" value="50">
                </label>
            </div>
        </section>

        <section class="panel">
            <p class="eyebrow">03 / INGREDIENTS</p>
            <h2>Everything you need.</h2>

            <p class="muted small">
                Use quantities like 1.5, 1/2, or 1 1/2. For “to taste,” leave quantity empty and use Text amount.
            </p>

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

            <label class="field">
                <span>Cooking tips</span>
                <textarea name="tips" rows="4"></textarea>
            </label>

            <label class="field">
                <span>Substitutions</span>
                <textarea name="substitutions" rows="4"></textarea>
            </label>

            <label class="field">
                <span>Storage &amp; reheating notes</span>
                <textarea name="storage_notes" rows="4"></textarea>
            </label>

            <div class="form-grid">
                <label class="field">
                    <span>Source / inspiration credit</span>
                    <input type="text" name="source_name" maxlength="250">
                </label>

                <label class="field">
                    <span>Source URL</span>
                    <input type="url" name="source_url" maxlength="2048" placeholder="https://…">
                </label>
            </div>

            <label class="check-label">
                <input type="checkbox" name="featured">
                Feature on the homepage when published
            </label>

            <label class="check-label">
                <input type="checkbox" name="is_sample">
                Label as sample content pending owner review
            </label>
        </section>

        <div class="editor-save">
            <span class="small">
                Drafts can be incomplete. Publishing requires the essentials.
            </span>

            <div class="button-row">
                <button name="intent" value="draft" class="button secondary">Save Draft</button>
                <button name="intent" value="preview" class="button secondary">Save &amp; Preview</button>
                <button name="intent" value="publish" class="button">Publish</button>
            </div>
        </div>
    </form>
</section>