<section class="container section">
    <p class="eyebrow">THE COOKBOOK</p>
    <h1>Find your next favorite.</h1>
    <p class="muted">Everyday meals, weekend projects, and something sweet.</p>

    <form class="filter-panel" method="get">
        <label class="field search-field">
            <span>Recipe or ingredient</span>
            <input type="search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Try chicken, garlic, or cookies">
        </label>

        <label class="field">
            <span>Category</span>
            <select name="category">
                <option value="">All categories</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($_GET['category'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label class="field">
            <span>Tag</span>
            <select name="tag">
                <option value="">All tags</option>
                <?php foreach ($tags as $t): ?>
                    <option value="<?= $t['id'] ?>" <?= ($_GET['tag'] ?? '') == $t['id'] ? 'selected' : '' ?>><?= e($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <?php field('Max time (min)', 'max_time', $_GET['max_time'] ?? '', 'number', 'min="0"'); ?>

        <label class="field">
            <span>Sort by</span>
            <select name="sort">
                <?php foreach (['newest' => 'Newest first', 'title' => 'Recipe title', 'time' => 'Shortest time'] as $v => $l): ?>
                    <option value="<?= $v ?>" <?= ($_GET['sort'] ?? 'newest') === $v ? 'selected' : '' ?>><?= $l ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <div class="button-row">
            <button class="button">Find recipes</button>
            <a class="text-button" href="<?= e(url('recipes')) ?>">Clear filters</a>
        </div>
    </form>

    <p class="results-count"><?= (int)$result['count'] ?> recipes to explore</p>

    <div class="recipe-grid">
        <?php foreach ($result['items'] as $card) require ROOT . '/app/Views/card.php'; ?>
    </div>

    <?php if (!$result['items']): ?>
        <div class="empty">
            <h2>No recipes found.</h2>
            <p>Try a different ingredient or clear your filters.</p>
            <a class="button secondary" href="<?= e(url('recipes')) ?>">Explore all recipes</a>
        </div>
    <?php endif; ?>

    <?php require ROOT . '/app/Views/pagination.php'; ?>
</section>