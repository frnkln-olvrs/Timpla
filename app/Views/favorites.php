<section class="container section">
    <p class="eyebrow">YOUR LITTLE COLLECTION</p>

    <div class="section-heading">
        <h1>Saved for later.</h1>
        <button id="clear-favorites" class="button secondary">Clear favorites</button>
    </div>

    <p class="muted">Favorites are saved in this browser only. Recipes that are no longer public are left out.</p>

    <p id="favorites-status" role="status">Loading your favorites…</p>

    <div id="favorites-grid" class="recipe-grid"></div>

    <noscript>
        <p>
            Enable JavaScript to use browser-local favorites. You can still
            <a href="<?= e(url('recipes')) ?>">browse recipes</a>.
        </p>
    </noscript>
</section>