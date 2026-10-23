<section class="container section narrow">
    <p class="eyebrow">MAKE IT PERSONAL</p>
    <h1>Your cookbook’s story.</h1>

    <form class="panel stack" method="post" enctype="multipart/form-data">

        <label class="field">
            <span>Homepage introduction</span>
            <textarea name="introduction" rows="4"></textarea>
        </label>

        <label class="field">
            <span>Short About the Cook</span>
            <textarea name="about_short" rows="4"></textarea>
        </label>

        <label class="field">
            <span>Full About content</span>
            <textarea name="about" rows="8"></textarea>
        </label>

        <label class="field">
            <span>Homepage hero photograph</span>
            <input type="file" name="hero" accept="image/jpeg,image/png,image/webp">
        </label>

        <img class="editor-cover" src="assets/hero.jpg" alt="Current homepage photograph">

        <label class="check-label">
            <input type="checkbox" name="remove_hero">
            Remove hero photograph
        </label>

        <p class="small muted">
            All text is displayed as plain text. Until replaced, the starter introduction and About text remain editable examples.
        </p>

        <button class="button">Save content</button>
    </form>
</section>
