<section class="container section editor-page">

    <div class="section-heading">
        <div>
            <p class="eyebrow">RECIPE BUIDKER</p>
            <h1>A fresh page</h1>
        </div>

        <span class="pill">draft</span>
    </div>


    <form id="recipe-editor" method="post" enctype="multipart/form-data" class="stack">

        <input type="hidden" name="version" value="1">

        <input id="recipe-data-input" type="hidden" name="recipe_data" value='{"groups":[],"steps":[]}'>

        <section class="panel">
            <p class="eyebrow">THE BASICS</p>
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
                    <span>Prep</span>
                    <input type="number" name="prep_minutes" min="0" max="100000" value="0">
                </label>

                <label class="field">
                    <span>Cook</span>
                    <input type="number" name="cook_minutes" min="0" max="100000" value="0">
                </label>

                <label class="field">
                    <span>Rest / chill</span>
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
            <p class="eyebrow">FOOD PHOTOGRAPHY</p>
            <h2>The first bite is with the eyes.</h2>

            <label class="check-label">
                <input type="checkbox" name="remove_cover">
                Remove current cover
            </label>

            <label class="field">
                <span>Cover photograph (JPEG, PNG, WebP)</span>
             type name= accept="image/jpeg,image/png,imag>
            </label>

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
            <p class="eyebrow">INGREDIENTS</p>
            <h2>Everything you need.</h2>

            <p class="muted small">
                Use quantities like 1.5, 1/2, or 1 1/2. For “to taste,” leave quantity empty and use Text amount.
            </p>

            <div id="ingredient-editor"></div>

            <button id="add-group" type="button" class="button secondary">Add ingredient group</button>
        </section>

        <section class="panel">
            <p class="eyebrow">METHOD</p>
            <h2>One step at a time.</h2>

            <div id="step-editor"></div>

            <button id="add-step" type="button" class="button secondary">Add instruction step</button>
        </section>

        <section class="panel">
            <p class="eyebrow">THE LITTLE DETAILS</p>
            <h2>Notes from the kitchen.</h2>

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
                    <span>Source</span>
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
    </form>
</section>