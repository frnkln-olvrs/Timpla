<section class="container section">
    <?php require ROOT . '/app/Views/owner-nav.php'; ?>

    <div class="section-heading">
        <div>
            <p class="eyebrow">OWNER TOOLS</p>
            <h1>User management.</h1>
            <p class="lead">Create contributor accounts for people who can prepare recipes for your review.</p>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="notice error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <section class="panel stack">
        <div>
            <p class="eyebrow">NEW CONTRIBUTOR</p>
            <h2>Create an account</h2>
            <p class="muted small">There is no public registration. Only the owner can create contributor accounts.</p>
        </div>
        <form method="post" class="stack">
            <?= csrf_field() ?>
            <div class="form-grid">
                <?php
                field('Full name', 'name', $_POST['name'] ?? '', 'text', 'required maxlength="120" autocomplete="name"');
                field('Email address', 'email', $_POST['email'] ?? '', 'email', 'required maxlength="190" autocomplete="email"');
                ?>
            </div>
            <?php field('Account password', 'password', '', 'password', 'required minlength="12" maxlength="72" autocomplete="new-password"'); ?>
            <p class="small muted">Use a unique password of 12–72 bytes and share it with the contributor privately.</p>
            <div><button class="button">Create contributor account</button></div>
        </form>
    </section>

    <section class="stack">
        <div class="section-heading">
            <div>
                <p class="eyebrow">ACCOUNTS</p>
                <h2>Contributors</h2>
            </div>
            <span class="pill"><?= count($contributors) ?> accounts</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Status</th><th>Created (UTC)</th></tr></thead>
                <tbody>
                    <?php foreach ($contributors as $person): ?>
                        <tr>
                            <td><?= e($person['display_name']) ?></td>
                            <td><?= e($person['email']) ?></td>
                            <td><span class="pill"><?= $person['is_active'] ? 'Active' : 'Disabled' ?></span></td>
                            <td><?= e($person['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (!$contributors): ?><p class="empty">No contributor accounts yet.</p><?php endif; ?>
    </section>
</section>
