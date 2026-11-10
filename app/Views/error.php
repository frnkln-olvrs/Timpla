<section class="container section empty">
    <p class="eyebrow"><?= e($code) ?></p>
    <h1><?= e($message) ?></h1>

    <div class="button-row">
        <a class="button" href="<?= e(url('recipes')) ?>">Explore Recipes</a>
        <a class="button secondary" href="<?= e(url('login')) ?>">Owner Login</a>
    </div>
</section>