<?php

use Timpla\Services\Auth;

$isOwner = Auth::owner();
$isAuthenticated = Auth::authenticated();
$private = $private ?? false;
$title = $title ?? 'Timpla';
$description = $description ?? 'Recipes worth sharing. A personal cookbook for everyday favorites.';
$pageUrl = $canonical ?? url(ltrim(substr(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), strlen(base_path())), '/'));
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($description) ?>">

    <?php if ($private): ?>
        <meta name="robots" content="noindex,nofollow">
    <?php else: ?>
        <link rel="canonical" href="<?= e($pageUrl) ?>">
        <meta property="og:title" content="<?= e($title) ?>">
        <meta property="og:description" content="<?= e($description) ?>">
        <meta property="og:type" content="<?= isset($recipe) ? 'article' : 'website' ?>">
        <meta property="og:url" content="<?= e($pageUrl) ?>">

        <?php if (!empty($og_image)): ?>
            <meta property="og:image" content="<?= e($og_image) ?>">
    <?php endif;
    endif; ?>

    <link rel="icon" href="<?= e(url('assets/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(url('assets/app.css')) ?>">
    <script src="<?= e(url('assets/theme.js')) ?>"></script>
    <script defer src="<?= e(url('assets/core.js')) ?>"></script>
    <script defer src="<?= e(url('assets/app.js')) ?>"></script>

    <?php if ($name === 'editor'): ?>
        <script defer src="<?= e(url('assets/editor.js')) ?>"></script>
    <?php endif; ?>
</head>

<body data-base="<?= e(url()) ?>" data-page="<?= e($name) ?>">
    <a class="skip" href="#main">Skip to content</a>

    <header class="site-header">
        <a class="wordmark" href="<?= e(url()) ?>">
            timpla<span class="brand-dot">.</span>
        </a>

        <button
            class="icon-button menu-toggle"
            aria-label="Open navigation"
            aria-expanded="false"
            aria-controls="navigation">
            <?= icon('menu') ?>
        </button>

        <nav id="navigation" aria-label="Main navigation">
            <?php foreach (['' => 'Home', 'recipes' => 'Recipes', 'favorites' => 'Favorites', 'shopping-list' => 'Shopping List', 'about' => 'About'] as $route => $label): ?>
                <a href="<?= e(url($route)) ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="header-tools">
            <label class="sr-only" for="theme">Color theme</label>

            <select id="theme" aria-label="Color theme">
                <option value="system">System</option>
                <option value="light">Light</option>
                <option value="dark">Dark</option>
            </select>

            <?php if ($isAuthenticated): ?>
                <a class="owner-link" href="<?= e(url('owner')) ?>">My kitchen</a>
            <?php else: ?>
                <a class="owner-link" href="<?= e(url('login')) ?>">Sign in</a>
            <?php endif; ?>
        </div>
    </header>

    <?php if (!empty($_SESSION['guest'])): ?>
        <div class="guest-strip">
            Guest cookbook
            <span>Saved items stay in this browser.</span>
        </div>
    <?php endif; ?>

    <div id="storage-warning" class="notice hidden" role="status">
        Browser storage is unavailable. You can keep browsing; saved items last only for this page visit.
    </div>

    <div id="toast" class="toast hidden" role="status" aria-live="polite"></div>

    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="notice container" role="status"><?= e($_SESSION['flash']) ?></div>
    <?php unset($_SESSION['flash']);
    endif; ?>

    <main id="main">
        <?php require ROOT . '/app/Views/' . $name . '.php'; ?>
    </main>

    <footer class="site-footer">
        <div>
            <a class="wordmark" href="<?= e(url()) ?>">
                timpla<span class="brand-dot">.</span>
            </a>
            <p>Recipes Worth Sharing</p>
        </div>

        <div>
            <p>Created by <a href="https://webportfolio.franklinoliveros2003.workers.dev/" target="_blank" rel="noopener noreferrer" aria-label="Creator">Franklin Oliveros</a></p>
            <p class="muted small">Favorites and cooking progress stay in this browser and do not sync.</p>
            <button type="button" class="text-button" id="clear-local">Clear My Saved Data</button>
        </div>

        <?php if ($isAuthenticated): ?>
            <form method="post" action="<?= e(url('logout')) ?>">
                <?= csrf_field() ?>
                <button class="button secondary">Sign out</button>
            </form>
        <?php endif; ?>
    </footer>
</body>

</html>