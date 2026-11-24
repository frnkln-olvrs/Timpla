<section class="container section">
    <?php require ROOT . '/app/Views/owner-nav.php'; ?>
    <div class="section-heading">
        <div>
            <p class="eyebrow"><?= \Timpla\Services\Auth::owner() ? "OWNER'S COOKBOOK" : 'CONTRIBUTOR WORKSPACE' ?></p>
            <h1><?= \Timpla\Services\Auth::owner() ? 'Your kitchen.' : 'Your recipes.' ?></h1>
        </div>
        <a class="button" href="<?= e(url('owner/recipes/new')) ?>">Create recipe</a>
    </div>

    <div class="stats-grid">
        <?php foreach (['published' => 'Published recipes', 'drafts' => 'Drafts', 'featured' => 'Featured recipes'] as $k => $l): ?>
            <div class="panel"><strong><?= (int)$counts[$k] ?></strong>
                <span><?= $l ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <form method="get" class="filter-panel">
        <?php field('Find a recipe', 'q', $_GET['q'] ?? '', 'search'); ?>
        <label class="field">
            <span>Status</span>
            <select name="status">
                <option value="">All recipes</option>
                <option value="draft" <?= ($_GET['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="published" <?= ($_GET['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
            </select>
        </label>

        <button class="button">Search</button>
        <a class="text-button" href="<?= e(url('owner')) ?>">Clear</a>
    </form>

    <h2>Recently edited</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Recipe</th>
                    <th>Status</th>
                    <th>Category</th>
                    <th>Updated (UTC)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($result['items'] as $r): ?>
                    <tr>
                        <td>
                            <div class="table-recipe">
                                <img src="<?= e(image_url($r['cover_image_id'] ? (int)$r['cover_image_id'] : null, 480)) ?>" alt="">
                                <a href="<?= e(url('owner/recipes/' . $r['id'] . '/edit')) ?>"><?= e($r['title'] ?: 'Untitled draft') ?></a>
                            </div>
                        </td>
                        <td>
                            <span class="pill"><?= e($r['status']) ?></span>
                        </td>
                        <td><?= e($r['category'] ?: '—') ?></td>
                        <td><?= e($r['updated_at']) ?></td>
                        <td>
                            <div class="table-actions">
                                <a href="<?= e(url('owner/recipes/' . $r['id'] . '/edit')) ?>">Edit</a>
                                <?php if (\Timpla\Services\Auth::owner() || $r['status'] === 'published'): ?>
                                    <a href="<?= e(url('recipes/' . $r['slug'])) ?>">Preview</a>
                                <?php endif; ?>
                                <?php
                                $actions = ['duplicate' => 'Duplicate', 'delete' => 'Delete'];
                                if (\Timpla\Services\Auth::owner()) $actions[$r['status'] === 'published' ? 'unpublish' : 'publish'] = $r['status'] === 'published' ? 'Unpublish' : 'Publish';
                                foreach ($actions as $action => $label):
                                ?>
                                    <form method="post" action="<?= e(url('owner/recipes/' . $r['id'] . '/' . $action)) ?>" <?= $action === 'delete' ? 'data-confirm="Delete this recipe permanently?"' : '' ?>><?= csrf_field() ?>
                                        <input type="hidden" name="version" value="<?= (int)$r['version'] ?>">
                                        <button class="text-button <?= $action === 'delete' ? 'danger' : '' ?>"><?= $label ?></button>
                                    </form>
                                <?php endforeach; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if (!$result['items']): ?>
        <p class="empty">Your cookbook starts here. Create your first recipe.</p>
        <?php endif; ?><?php require ROOT . '/app/Views/pagination.php'; ?>
</section>