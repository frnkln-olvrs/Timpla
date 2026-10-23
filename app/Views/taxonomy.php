<section class="container section">
    <p class="eyebrow">KEEP IT ORGANIZED</p>

    <div class="form-grid">

        <section class="panel">
            <h2>Categories</h2>

            <form method="post" class="button-row">
                <input type="hidden" name="kind" value="category">

                <label class="field">
                    <span>New category</span>
                    <input type="text" name="name" required maxlength="100">
                </label>

                <button class="button">Add</button>
            </form>

            <div class="stack">
                <div class="taxonomy-row">
                    <form class="button-row" method="post">
                        <input type="hidden" name="kind" value="category">
                        <input type="hidden" name="id" value="1">

                        <label class="field">
                            <span>Name</span>
                            <input type="text" name="name" value="Category Name" required maxlength="100">
                        </label>

                        <button class="button secondary">Rename</button>
                    </form>

                    <form method="post" data-confirm="Remove this category? Recipes will be kept.">
                        <input type="hidden" name="kind" value="category">
                        <input type="hidden" name="id" value="1">

                        <button class="text-button danger" name="action" value="delete">Delete</button>
                    </form>
                </div>

            </div>
        </section>

        <section class="panel">
            <h2>Tags</h2>

            <form method="post" class="button-row">
                <input type="hidden" name="kind" value="tag">

                <label class="field">
                    <span>New tag</span>
                    <input type="text" name="name" required maxlength="100">
                </label>

                <button class="button">Add</button>
            </form>

            <div class="stack">

                <div class="taxonomy-row">
                    <form class="button-row" method="post">
                        <input type="hidden" name="kind" value="tag">
                        <input type="hidden" name="id" value="1">

                        <label class="field">
                            <span>Name</span>
                            <input type="text" name="name" value="Tag Name" required maxlength="100">
                        </label>

                        <button class="button secondary">Rename</button>
                    </form>
                </div>

            </div>
        </section>

    </div>
</section>
