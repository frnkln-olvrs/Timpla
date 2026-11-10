<section class="hero container">
    <div class="hero-copy">
        <p class="eyebrow">THE PERSONAL COOKBOOK</p>
        <h1>Recipes worth<br><em>sharing.</em></h1>
        <p class="hero-intro"><?= e($settings['introduction'] ?? '') ?></p>
        <form class="hero-search" action="<?= e(url('recipes')) ?>">
            <label class="sr-only" for="home-search">Search recipes or ingredients</label><?= icon('search') ?>
            <input id="home-search" name="q" placeholder="What are you craving?">
            <button type="submit" aria-label="Search recipes">Search</button>
        </form>
        <div class="button-row">
            <a class="button" href="<?= e(url('recipes')) ?>">Explore Recipes</a>
            <form method="post" action="<?= e(url('guest')) ?>"><?= csrf_field() ?>
                <button class="button secondary">Continue as Guest</button>
            </form>
        </div>
        <p class="small muted">Make something good. Save a little inspiration.</p>
    </div>
    <div class="hero-visual">
        <img src="<?= e(image_url(!empty($settings['hero_image_id']) ? (int)$settings['hero_image_id'] : (!empty($featured[0]['cover_image_id']) ? (int)$featured[0]['cover_image_id'] : null))) ?>" alt="<?= !empty($settings['hero_image_id']) ? 'A dish from the Timpla kitchen' : 'Cookbook cover — replace the labeled starter image with your food photography' ?>" fetchpriority="high">
        <div class="hero-caption">
            <span>FROM THE KITCHEN</span>
            <strong>A little care.<br>A lot of flavor.</strong>
        </div>
    </div>
</section>

<section class="container section">
    <div class="section-heading">
        <div>
            <p class="eyebrow">START WITH SOMETHING GOOD</p>
            <h2>Kitchen favorites</h2>
        </div>
        <a class="text-button" href="<?= e(url('recipes')) ?>">View all recipes</a>
    </div>
    <div class="recipe-grid">
        <?php foreach (array_slice($featured, 0, 3) as $card) require ROOT . '/app/Views/card.php'; ?>
    </div>

    <?php if (!$featured): ?>

        <div class="empty">
            <h3>The table is being set.</h3>
            <p>Featured recipes will appear here when the owner publishes them.</p>
        </div><?php endif; ?>
</section>

<?php if ($categories): ?>
    <section class="category-band">
        <div class="container">
            <p class="eyebrow">FOLLOW YOUR APPETITE</p>
            <h2>What sounds good?</h2>
            <div class="category-grid">
                <?php foreach ($categories as $c): ?>
                    <a class="category-card" href="<?= e(url('recipes?category=' . $c['id'])) ?>">
                        <h3><?= e($c['name']) ?></h3>
                        <span><?= (int)$c['recipe_count'] ?> recipes</span>
                    </a><?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<section class="container section">
    <div class="section-heading">
        <div>
            <p class="eyebrow">FRESH PAGES</p>
            <h2>Recently shared</h2>
        </div>
    </div>
    <div class="recipe-grid">
        <?php foreach ($recent as $card) require ROOT . '/app/Views/card.php'; ?>
    </div>
    <?php if (!$recent): ?>
        <p class="empty">No recipes published yet. Come back soon for something delicious.</p>
    <?php endif; ?>
</section>

<section class="container about-band">
    <div>
        <p class="eyebrow">BEHIND THE COOKBOOK</p>
        <h2>A seat at my table.</h2>
    </div>
    <div>
        <p><?= e($settings['about_short'] ?? '') ?></p>
        <a class="button secondary" href="<?= e(url('about')) ?>">About the Cook</a>
    </div>
</section>