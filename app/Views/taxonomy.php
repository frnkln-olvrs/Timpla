<section class="container section">
    <?php require ROOT . '/app/Views/owner-nav.php'; ?>

    <p class="eyebrow">KEEP IT ORGANIZED</p>
    <h1>Categories & tags.</h1>

    <?php if ($error): ?>
        <p class="notice error"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="form-grid">
        <?php foreach (['category' => $categories, 'tag' => $tags] as $kind => $items): ?>
            <section class="panel">
                <h2><?= $kind === 'tag' ? 'Tags' : 'Categories' ?></h2>

                <form method="post" class="button-row">
                    <?= csrf_field() ?>

                    <input type="hidden" name="kind" value="<?= $kind ?>">

                    <?php field('New ' . $kind, 'name', '', 'text', 'required maxlength="100"'); ?>

                    <button class="button">Add</button>
                </form>

                <div class="stack">
                    <?php foreach ($items as $item): ?>
                        <div class="taxonomy-row">
                            <form class="button-row" method="post">
                                <?= csrf_field() ?>

                                <input type="hidden" name="kind" value="<?= $kind ?>">
                                <input type="hidden" name="id" value="<?= $item['id'] ?>">

                                <?php field('Name', 'name', $item['name'], 'text', 'required maxlength="100"'); ?>

                                <button class="button secondary">Rename</button>
                            </form>

                            <form method="post" data-confirm="Remove this <?= $kind ?>? Recipes will be kept.">
                                <?= csrf_field() ?>

                                <input type="hidden" name="kind" value="<?= $kind ?>">
                                <input type="hidden" name="id" value="<?= $item['id'] ?>">

                                <button class="text-button danger" name="action" value="delete">Delete</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
</section>