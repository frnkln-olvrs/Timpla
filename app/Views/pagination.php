<?php if ($result['pages'] > 1): ?>
    <nav class="pagination" aria-label="Recipe pages">
        <?php for ($p = max(1, $result['page'] - 2); $p <= min($result['pages'], $result['page'] + 2); $p++): ?>
            <a
                class="button <?= $p === $result['page'] ? '' : 'secondary' ?>"
                <?= $p === $result['page'] ? 'aria-current="page"' : '' ?>
                href="?<?= e(http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
        <?php endfor; ?>
    </nav>
<?php endif; ?>