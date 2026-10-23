<article class="container section recipe-detail" data-recipe-id="1">
    <div class="notice">
        Owner preview • This draft is not publicly accessible.
        <a href="owner/recipes/1/edit">Return to editor</a>
    </div>

    <a class="breadcrumb no-print" href="recipes">The cookbook / All recipes</a>

    <div class="recipe-heading">
        <div>
            <p class="eyebrow">FROM THE KITCHEN</p>
            <h1>Recipe Title</h1>
            <p class="lead">Recipe description goes here.</p>
            <p class="sample-label">Sample recipe • pending owner review. This is not a tested original recipe by Franklin.</p>
            <div class="tags">
                <span class="pill">Recipe tag</span>
            </div>
        </div>

        <div class="recipe-actions no-print">
            <a class="button" href="#recipe-body">Jump to Recipe</a>
            <button class="button secondary" data-favorite="1" aria-pressed="false">Save to Favorites</button>
            <button class="button secondary" id="share-recipe">Share Recipe</button>
            <button class="button secondary" data-print>Print Recipe</button>
        </div>
    </div>

    <img class="detail-cover" src="assets/images/recipe-placeholder.jpg" alt="Recipe cover image" style="object-position:50% 50%">

    <div class="time-grid">
        <div><span>Prep</span><strong>0 min</strong></div>
        <div><span>Cook</span><strong>0 min</strong></div>
        <div><span>Rest</span><strong>0 min</strong></div>
        <div><span>Total time</span><strong>0 min</strong></div>
        <div><span>Difficulty</span><strong>Easy</strong></div>
    </div>

    <div class="recipe-story prose">
        <p>Recipe story goes here.</p>
    </div>

    <div id="recipe-body" class="recipe-body">
        <aside class="ingredients-panel">
            <div class="section-heading">
                <h2>Ingredients</h2>
            </div>

            <div class="serving-control">
                <label for="servings">
                    Servings
                    <span class="muted">servings</span>
                </label>
                <input type="number" id="servings" min="0.001" max="9999999" step="any" value="1">
                <button class="text-button no-print" id="reset-servings">Use original servings</button>
            </div>

            <p class="print-servings">For <strong id="servings-label">1</strong> servings</p>

            <h3 class="ingredient-group-title">Ingredient Group</h3>
            <ul class="ingredient-list">
                <li>
                    <label>
                        <input type="checkbox" data-ingredient-check="0-0">
                        <span>
                            <strong data-quantity="1">1</strong> unit Ingredient name
                            <small>Ingredient note</small>
                        </span>
                    </label>
                </li>
            </ul>

            <p class="small muted">Quantities scale exactly, including whole items such as eggs; adjust practically as needed. Cooking times stay unchanged. Larger batches may need different timing.</p>
            <button class="button full no-print" id="add-shopping">Add to Shopping List</button>
        </aside>

        <section class="instructions-panel">
            <div class="section-heading">
                <h2>Let’s make it.</h2>
                <button id="start-cooking" class="button no-print">Start Cooking</button>
            </div>

            <ol class="steps">
                <li>
                    <span class="step-number">1</span>
                    <div>
                        <h3>Step title</h3>
                        <p>Step instructions go here.</p>
                        <img class="step-photo" src="assets/images/step-placeholder.jpg" alt="Cooking step image" loading="lazy">
                        <p class="small muted">Suggested timer: 0 min</p>
                    </div>
                </li>
            </ol>

            <div class="recipe-note">
                <h3>Cook’s notes</h3>
                <p>Cooking tips go here.</p>
            </div>
            <div class="recipe-note">
                <h3>Make it your own</h3>
                <p>Substitutions go here.</p>
            </div>
            <div class="recipe-note">
                <h3>Storage &amp; reheating</h3>
                <p>Storage notes go here.</p>
            </div>
            <p class="small">Source / inspiration: <a href="#" rel="noopener noreferrer">Source name</a></p>
        </section>
    </div>

    <p class="print-only">Recipe URL: recipes/recipe-slug<br>Created by Franklin Oliveros</p>
</article>

<section class="container section no-print">
    <p class="eyebrow">KEEP COOKING</p>
    <h2>You might also like</h2>
    <div class="recipe-grid">
        <!-- Related recipe cards go here. -->
    </div>
</section>

<dialog id="cooking-dialog" aria-labelledby="cooking-title">
    <div class="cooking-top">
        <h2 id="cooking-title">Recipe Title</h2>
        <button id="close-cooking" class="icon-button" aria-label="Close cooking mode">Close</button>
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