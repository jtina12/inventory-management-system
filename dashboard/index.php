<?php
require_once __DIR__ . '/../config/auth.php';
require_login();

$totalProducts = (int)$conn->query('SELECT COUNT(*) AS n FROM products')->fetch_assoc()['n'];
$totalUnits = (int)$conn->query('SELECT COALESCE(SUM(quantity),0) AS n FROM products')->fetch_assoc()['n'];
$totalValue = (float)$conn->query('SELECT COALESCE(SUM(quantity * unit_price),0) AS n FROM products')->fetch_assoc()['n'];
$lowStock = (int)$conn->query('SELECT COUNT(*) AS n FROM products WHERE quantity <= low_stock_threshold')->fetch_assoc()['n'];
$recent = $conn->query('SELECT product_code, product_name, quantity, low_stock_threshold, unit_price FROM products ORDER BY updated_at DESC LIMIT 8');
$flash = get_flash();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard | Inventory Manager</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<?php include __DIR__ . '/../config/nav.php'; ?>
<main class="container">
    <div class="page-head"><div><p class="eyebrow">Overview</p><h1>Inventory dashboard</h1><p class="muted">Monitor stock levels, valuation and recent activity.</p></div></div>
    <?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
    <section class="stats">
        <div class="stat"><span>Total products</span><strong><?= number_format($totalProducts) ?></strong></div>
        <div class="stat"><span>Total units</span><strong><?= number_format($totalUnits) ?></strong></div>
        <div class="stat"><span>Inventory value</span><strong>RWF <?= number_format($totalValue,2) ?></strong></div>
        <div class="stat <?= $lowStock ? 'warning' : '' ?>"><span>Low stock items</span><strong><?= number_format($lowStock) ?></strong></div>
    </section>
    <section class="card"><div class="section-head"><h2>Recently updated</h2><a href="../products/search.php">View all</a></div>
    <div class="table-wrap"><table><thead><tr><th>Code</th><th>Product</th><th>Quantity</th><th>Unit price</th><th>Status</th></tr></thead><tbody>
    <?php while ($row = $recent->fetch_assoc()): ?><tr><td><?= e($row['product_code']) ?></td><td><?= e($row['product_name']) ?></td><td><?= number_format((int)$row['quantity']) ?></td><td>RWF <?= number_format((float)$row['unit_price'],2) ?></td><td><?= (int)$row['quantity'] <= (int)$row['low_stock_threshold'] ? '<span class="badge warning">Low stock</span>' : '<span class="badge success">Healthy</span>' ?></td></tr><?php endwhile; ?>
    </tbody></table></div></section>
</main>
</body></html>
