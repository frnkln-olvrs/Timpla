<section class="container section shopping-page">
    <p class="eyebrow">READY FOR THE MARKET</p>
    <h1>Your shopping list.</h1>

    <p class="muted no-print">
        Add ingredients from recipes or jot down something extra. Your list stays in this browser.
    </p>

    <form id="manual-item" class="panel manual-form no-print">
        <label class="field">
            <span>Item</span>
            <input type="text" name="name" required maxlength="160" placeholder="e.g. Fresh garlic">
        </label>

        <label class="field">
            <span>Quantity</span>
            <input type="text" name="quantity" placeholder="e.g. 1 1/2">
        </label>

        <label class="field">
            <span>Unit</span>
            <input type="text" name="unit" maxlength="60" placeholder="e.g. kg">
        </label>

        <button class="button">Add item</button>
    </form>

    <div class="button-row section-heading no-print">
        <div class="button-row">
            <button id="copy-list" class="button secondary">
                Copy as text
            </button>

            <button class="button secondary" data-print>
                Print list
            </button>
        </div>

        <button id="clear-shopping" class="text-button">
            Clear list
        </button>
    </div>

    <div id="shopping-items"></div>

    <p id="shopping-empty" class="empty hidden">
        Your list is empty. Add ingredients from a recipe to get started.
    </p>

    <p class="print-only">
        Created by Franklin Oliveros
    </p>
</section>
