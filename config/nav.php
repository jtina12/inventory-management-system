<header class="navbar">
    <div class="nav-inner">
        <a class="logo" href="../dashboard/index.php">Inventory<span>Manager</span></a>
        <nav>
            <a href="../dashboard/index.php">Dashboard</a>
            <a href="../products/search.php">Products</a>
            <?php if (in_array($_SESSION['role'] ?? '', ['admin','manager'], true)): ?><a href="../products/create.php">Add product</a><?php endif; ?>
            <a href="../reports/index.php">Reports</a>
            <a href="../reports/history.php">Stock history</a>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?><a href="../reports/audit.php">Audit log</a><?php endif; ?>
        </nav>
        <div class="nav-user"><span><?= e($_SESSION['username'] ?? 'User') ?> · <?= e(ucfirst($_SESSION['role'] ?? '')) ?></span><form method="post" action="../auth/logout.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="link-btn" type="submit">Logout</button></form></div>
    </div>
</header>
