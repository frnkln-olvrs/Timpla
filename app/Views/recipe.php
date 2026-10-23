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
                <h3>Storage &amp; reheating</h3>
                <p>Storage notes go here.</p>
            </div>
            <p class="small">Source / inspiration: <a href="#" rel="noopener noreferrer">Source name</a></p>
        </section>
    </div>

    <p class="print-only">Recipe URL: recipes/recipe-slug<br>Created by Franklin Oliveros</p>
</article>