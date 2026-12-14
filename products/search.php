<?php
require_once __DIR__ . '/../config/auth.php';
require_login();
$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$low = isset($_GET['low']) && $_GET['low'] === '1';
$sql = 'SELECT * FROM products WHERE 1=1';
$params=[]; $types='';
if ($q !== '') { $sql .= ' AND (product_code LIKE ? OR product_name LIKE ?)'; $like="%{$q}%"; $params=[$like,$like]; $types='ss'; }
if ($category !== '') { $sql .= ' AND category = ?'; $params[]=$category; $types.='s'; }
if ($low) { $sql .= ' AND quantity <= low_stock_threshold'; }
$sql .= ' ORDER BY product_name ASC';
$stmt=$conn->prepare($sql); if ($types) $stmt->bind_param($types,...$params); $stmt->execute(); $results=$stmt->get_result();
$cats=$conn->query("SELECT DISTINCT category FROM products WHERE category <> '' ORDER BY category");
$flash=get_flash();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Products | Inventory Manager</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<?php include __DIR__ . '/../config/nav.php'; ?><main class="container"><div class="page-head"><div><p class="eyebrow">Catalog</p><h1>Products</h1></div><?php if (in_array($_SESSION['role'] ?? '', ['admin','manager'], true)): ?><a class="btn primary" href="create.php">+ Add product</a><?php endif; ?></div>
<?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<section class="card"><form method="get" class="search-bar"><input name="q" value="<?= e($q) ?>" placeholder="Search by code or product name"><select name="category"><option value="">All categories</option><?php while($c=$cats->fetch_assoc()): ?><option <?= $category===$c['category']?'selected':'' ?>><?= e($c['category']) ?></option><?php endwhile; ?></select><label class="check"><input type="checkbox" name="low" value="1" <?= $low?'checked':'' ?>> Low stock only</label><button class="btn primary" type="submit">Search</button><a class="btn secondary" href="search.php">Reset</a></form></section>
<section class="card"><div class="section-head"><h2>Inventory</h2><span class="muted"><?= $results->num_rows ?> result(s)</span></div><div class="table-wrap"><table><thead><tr><th>Code</th><th>Product</th><th>Category</th><th>Qty</th><th>Unit price</th><th>Stock value</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php while($row=$results->fetch_assoc()): $isLow=(int)$row['quantity'] <= (int)$row['low_stock_threshold']; ?><tr><td><?= e($row['product_code']) ?></td><td><?= e($row['product_name']) ?></td><td><?= e($row['category']) ?></td><td><?= number_format((int)$row['quantity']) ?></td><td>RWF <?= number_format((float)$row['unit_price'],2) ?></td><td>RWF <?= number_format((int)$row['quantity']*(float)$row['unit_price'],2) ?></td><td><?= $isLow?'<span class="badge warning">Low stock</span>':'<span class="badge success">Healthy</span>' ?></td><td class="actions"><?php if(in_array($_SESSION['role']??'', ['admin','manager'],true)): ?><a href="edit.php?id=<?= (int)$row['id'] ?>">Edit</a><?php endif; ?><?php if(($_SESSION['role']??'')==='admin'): ?><form method="post" action="delete.php" onsubmit="return confirm('Delete this product?');"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button class="danger-link" type="submit">Delete</button></form><?php endif; ?></td></tr><?php endwhile; ?></tbody></table></div></section></main></body></html>
