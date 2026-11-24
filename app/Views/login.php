<section class="container section login-layout">
    <div>
        <p class="eyebrow">WELCOME TO THE KITCHEN</p>
        <h1>A recipe for<br><em>something good.</em></h1>
        <p class="lead">Browse the cookbook, save your favorites, and cook at your own pace.</p>
        <form method="post" action="<?= e(url('guest')) ?>"><?= csrf_field() ?>
            <button class="button">Continue as Guest</button>
        </form>
        <p class="small muted">No account needed. Saved recipes stay in your browser.</p>
    </div>

    <div class="panel">
        <h2>Account sign in</h2>
        <p class="muted">Sign in to manage your recipes and cookbook.</p>
        <?php if ($error): ?><p class="notice error" role="alert">
                <?= e($error) ?></p><?php endif; ?>
        <form method="post" class="stack">
            <?= csrf_field() ?>
            <?php field('Email address', 'email', $_POST['email'] ?? '', 'email', 'required autocomplete="username" maxlength="190"');
            field('Password', 'password', '', 'password', 'required autocomplete="current-password" maxlength="1024"'); ?>
            <button class="button">Sign in</button>
        </form>
    </div>
</section>