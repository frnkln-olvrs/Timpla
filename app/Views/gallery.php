<section class="container section">
    <p class="eyebrow">THE COOKBOOK</p>
    <h1>Find your next favorite.</h1>
    <p class="muted">Everyday meals, weekend projects, and something sweet.</p>

    <form class="filter-panel" method="get">
        <label class="field search-field">
            <span>Recipe or ingredient</span>
            <input type="search" placeholder="Try chicken, garlic, or cookies">
        </label>

        <label class="field">
            <span>Category</span>
            <select name="category">
                <option value="">All categories</option>
                <option value="">Other</option>
            </select>
        </label>

        <label class="field">
            <span>Tag</span>
            <select name="tag">
                 <option value="">All tag</option>
                <option value="">Other</option>
            </select>
        </label>

        <label class="field">
            <span>Sort by</span>
            <select name="sort">
                <option>Name</option>
            </select>
        </label>

        <div class="button-row">
            <button class="button">Find recipes</button>
            <a class="text-button">Clear filters</a>
        </div>
    </form>

    <p class="results-count">recipes to explore</p>

    <div class="recipe-grid">
        <!-- link to recipe card -->
    </div>

    <div class="empty">
        <h2>No recipes found.</h2>
        <p>Try a different ingredient or clear your filters.</p>
        <a class="button secondary" href="">Explore all recipes</a>
    </div>

    <!-- add pagination -->
</section>
