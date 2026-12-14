<?php
require_once __DIR__ . '/../config/auth.php';
require_login();
$result=$conn->query('SELECT product_code, product_name, category, quantity, unit_price, low_stock_threshold FROM products ORDER BY product_name ASC');
$grand=0; $count=0;
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Inventory report | Inventory Manager</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<?php include __DIR__ . '/../config/nav.php'; ?><main class="container"><div class="page-head no-print"><div><p class="eyebrow">Reporting</p><h1>Inventory report</h1><p class="muted">Generated <?= date('d M Y, H:i') ?></p></div><button class="btn primary" onclick="window.print()">Print report</button></div>
<section class="card report"><h2>Current inventory</h2><div class="table-wrap"><table><thead><tr><th>Code</th><th>Product</th><th>Category</th><th>Qty</th><th>Unit price</th><th>Stock value</th></tr></thead><tbody>
<?php while($r=$result->fetch_assoc()): $value=(int)$r['quantity']*(float)$r['unit_price']; $grand+=$value; $count++; ?><tr><td><?= e($r['product_code']) ?></td><td><?= e($r['product_name']) ?></td><td><?= e($r['category']) ?></td><td><?= number_format((int)$r['quantity']) ?></td><td>RWF <?= number_format((float)$r['unit_price'],2) ?></td><td>RWF <?= number_format($value,2) ?></td></tr><?php endwhile; ?></tbody></table></div><div class="report-total"><span><?= number_format($count) ?> products</span><strong>Total stock value: RWF <?= number_format($grand,2) ?></strong></div></section></main></body></html>
