<section class="container section narrow">
    <?php require ROOT . '/app/Views/owner-nav.php'; ?>

    <p class="eyebrow">MAKE IT PERSONAL</p>
    <h1>Your cookbook’s story.</h1>

    <?php if ($error): ?>
        <p class="notice error"><?= e($error) ?></p>
    <?php endif; ?>

    <form class="panel stack" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <?php
        textarea('Homepage introduction', 'introduction', $values['introduction'] ?? '', 4);
        textarea('Short About the Cook', 'about_short', $values['about_short'] ?? '', 4);
        textarea('Full About content', 'about', $values['about'] ?? '', 8);
        ?>

        <label class="field">
            <span>Homepage hero photograph</span>
            <input type="file" name="hero" accept="image/jpeg,image/png,image/webp">
        </label>

        <?php if (!empty($values['hero_image_id'])): ?>
            <img
                class="editor-cover"
                src="<?= e(image_url((int)$values['hero_image_id'], 480)) ?>"
                alt="Current homepage photograph">

            <label class="check-label">
                <input type="checkbox" name="remove_hero">
                Remove hero photograph
            </label>
        <?php endif; ?>

        <p class="small muted">All text is displayed as plain text. Until replaced, the starter introduction and About text remain editable examples.</p>

        <button class="button">Save content</button>
    </form>
</section>