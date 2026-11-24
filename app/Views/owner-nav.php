<nav class="owner-nav" aria-label="Dashboard navigation">
    <a href="<?= e(url('owner')) ?>">Recipes</a>
    <a href="<?= e(url('owner/recipes/new')) ?>">New recipe</a>
    <?php if (\Timpla\Services\Auth::owner()): ?>
        <a href="<?= e(url('owner/categories')) ?>">Categories & tags</a>
        <a href="<?= e(url('owner/settings')) ?>">Cookbook content</a>
        <a href="<?= e(url('owner/users')) ?>">User management</a>
    <?php endif; ?>
</nav>
