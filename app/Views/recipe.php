<article class="container section recipe-detail" data-recipe-id="1">
    <div class="notice">
        Owner preview • This draft is not publicly accessible.
        <a href="owner/recipes/1/edit">Return to editor</a>
    </div>

    <a class="breadcrumb no-print" href="recipes">The cookbook / All recipes</a>

    <div class="recipe-heading">

        <div class="recipe-actions no-print">
            <a class="button" href="#recipe-body">jump to recipe</a>
            <button class="button secondary" data-favorite="1" aria-pressed="false">save to favorites</button>
            <button class="button secondary" id="share-recipe">share recipe</button>
            <button class="button secondary" data-print>print recipe</button>
        </div>
    </div>

    <img class="detail-cover" src="assets/images/recipe-placeholder.jpg" alt="Recipe cover image" style="object-position:50% 50%">

    <div class="time-grid">
        <div><span>Total time</span><strong>0 min</strong></div>
        <div><span>Difficulty</span><strong>Easy</strong></div>
    </div>

    <div class="recipe-story prose">
        <p>Recipe story goes here.</p>
    </div>

    <div>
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

            <h3 class="ingredient-group-title">Ingredient Group</h3>
            <ul class="ingredient-list">
                <li>
                    <label>
                        <input type="checkbox" data-ingredient-check="0-0">
                        <span>
                            <strong>1</strong> unit Ingredient name
                            <small>Ingredient note</small>
                        </span>
                    </label>
                </li>
            </ul>

            <p class="small muted">Quantities scale exactly, including whole items such as eggs; adjust practically as needed. Cooking times stay unchanged. Larger batches may need different timing.</p>
            <button class="button full no-print" id="add-shopping">Add to Shopping List</button>
        </aside>
    </div>

    <p class="print-only">Recipe URL: recipes/recipe-slug<br>Created by Franklin Oliveros</p>
</article>