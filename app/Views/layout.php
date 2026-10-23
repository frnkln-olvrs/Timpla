
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Timpla</title>
    <meta name="description" content="Recipes worth sharing. A personal cookbook for everyday favorites.">

    <meta property="og:title" content="Timpla">
    <meta property="og:description" content="Recipes worth sharing. A personal cookbook for everyday favorites.">
    <meta property="og:type" content="website">

    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/app.css">

    <script src="assets/theme.js"></script>
    <script defer src="assets/core.js"></script>
    <script defer src="assets/app.js"></script>
</head>

<body data-base="/" data-page="home">
    <a class="skip" href="#main">Skip to content</a>

    <header class="site-header">
        <a class="wordmark" href="index.html">
            timpla<span class="brand-dot">.</span>
        </a>

        <button
            class="icon-button menu-toggle"
            aria-label="Open navigation"
            aria-expanded="false"
            aria-controls="navigation"
        >
            <span aria-hidden="true">☰</span>
        </button>

        <nav id="navigation" aria-label="Main navigation">
            <a href="index.html">Home</a>
            <a href="recipes.html">Recipes</a>
            <a href="favorites.html">Favorites</a>
            <a href="shopping-list.html">Shopping List</a>
            <a href="about.html">About</a>
        </nav>

        <div class="header-tools">
            <label class="sr-only" for="theme">Color theme</label>

            <select id="theme" aria-label="Color theme">
                <option value="system">System</option>
                <option value="light">Light</option>
                <option value="dark">Dark</option>
            </select>

            <a class="owner-link" href="login.html">Owner Login</a>
        </div>
    </header>

    <div id="storage-warning" class="notice hidden" role="status">
        Browser storage is unavailable. You can keep browsing; saved items last only for this page visit.
    </div>

    <div id="toast" class="toast hidden" role="status" aria-live="polite"></div>

    <main id="main">
        <!-- Page content goes here -->
    </main>

    <footer class="site-footer">
        <div>
            <a class="wordmark" href="index.html">
                timpla<span class="brand-dot">.</span>
            </a>

            <p>Recipes Worth Sharing</p>
        </div>

        <div>
            <p>Created by Franklin Oliveros</p>

            <p class="muted small">
                Favorites and cooking progress stay in this browser and do not sync.
            </p>

            <button type="button" class="text-button" id="clear-local">
                Clear My Saved Data
            </button>
        </div>
    </footer>
</body>
</html>
