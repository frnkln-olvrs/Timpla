<section class="container section">
    <div class="section-heading">
        <div>
            <p class="eyebrow">OWNERS COOKBOOK</p>
            <h1>Your kitchen.</h1>
        </div>
        <a class="button" href="#">Create recipe</a>
    </div>

    <div class="stats-grid">
        <div class="panel"><strong>1</strong>
            <span>l</span>
        </div>
    </div>

    <form method="get" class="filter-panel">
        <label class="field">
            <span>Status</span>
            <select name="status">
                <option value="">All recipes</option>
                <option value="draft">Draft</option>
                <option value="published">Published</option>
            </select>
        </label>
        
        <button class="button">Search</button>
        <a class="text-button">Clear</a>
    </form>

    <h2>Recently edited</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Recipe</th>
                    <th>Status</th>
                    <th>Category</th>
                    <th>Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="table-recipe">
                            <img src="image.png" alt="">
                            <a href="#"></a>
                        </div>
                    </td>
                    <td>
                        <span class="pill">status</span>
                    </td>
                    <td>category</td>
                    <td>update</td>
                    <td>
                        <div class="table-actions">
                            <a href="#">Edit</a>
                            <a href="#">Preview</a>
                            <form method="post">
                                <input type="hidden" name="version">
                                <button class="text-button">label</button>
                            </form>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- IF NO RECIPE -->
    <p class="empty">Your cookbook starts here. Create your first recipe.</p>
</section>
