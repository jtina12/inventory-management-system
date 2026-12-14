<?php
require_once __DIR__ . '/../config/auth.php';
require_login();
$result = $conn->query(
    'SELECT t.created_at, p.product_code, p.product_name, u.username, t.transaction_type, t.quantity, t.notes
     FROM inventory_transactions t
     JOIN products p ON p.id = t.product_id
     JOIN users u ON u.id = t.user_id
     ORDER BY t.created_at DESC, t.id DESC
     LIMIT 200'
);
$labels = ['STOCK_IN' => ['Stock in', 'success'], 'STOCK_OUT' => ['Stock out', 'warning'], 'STOCK_ADJUSTMENT' => ['Adjustment', 'warning']];
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Stock history | Inventory Manager</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<?php include __DIR__ . '/../config/nav.php'; ?><main class="container"><div class="page-head"><div><p class="eyebrow">Reporting</p><h1>Stock history</h1><p class="muted">The 200 most recent stock movements.</p></div></div>
<section class="card"><div class="table-wrap"><table><thead><tr><th>Date</th><th>Product</th><th>Type</th><th>Quantity</th><th>By</th><th>Notes</th></tr></thead><tbody>
<?php while ($r = $result->fetch_assoc()): [$label, $class] = $labels[$r['transaction_type']] ?? [$r['transaction_type'], '']; ?>
<tr><td><?= e($r['created_at']) ?></td><td><?= e($r['product_code']) ?> &middot; <?= e($r['product_name']) ?></td><td><span class="badge <?= e($class) ?>"><?= e($label) ?></span></td><td><?= number_format((int)$r['quantity']) ?></td><td><?= e($r['username']) ?></td><td><?= e($r['notes']) ?></td></tr>
<?php endwhile; ?>
</tbody></table></div></section></main></body></html>
