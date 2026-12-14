<?php
require_once __DIR__ . '/../config/auth.php';
require_role(['admin','manager']);
$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) exit('Invalid product.');
$stmt = $conn->prepare('SELECT * FROM products WHERE id = ?');
$stmt->bind_param('i', $id); $stmt->execute(); $product = $stmt->get_result()->fetch_assoc();
if (!$product) exit('Product not found.');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['product_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>0]]);
    $price = filter_var($_POST['unit_price'] ?? null, FILTER_VALIDATE_FLOAT);
    $threshold = filter_var($_POST['low_stock_threshold'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>0]]);
    if ($name === '' || $quantity === false || $price === false || $price < 0 || $threshold === false) {
        $error = 'Please provide valid product details.';
    } else {
        $oldQty = (int)$product['quantity'];
        $stmt = $conn->prepare('UPDATE products SET product_name=?, category=?, quantity=?, unit_price=?, low_stock_threshold=? WHERE id=?');
        $stmt->bind_param('ssidii', $name, $category, $quantity, $price, $threshold, $id);
        $stmt->execute();
        if ($quantity !== $oldQty) {
            $delta = $quantity - $oldQty;
            $type = $delta > 0 ? 'STOCK_IN' : 'STOCK_ADJUSTMENT';
            $abs = abs($delta);
            $tx = $conn->prepare('INSERT INTO inventory_transactions (product_id, user_id, transaction_type, quantity, notes) VALUES (?, ?, ?, ?, ?)');
            $notes = "Quantity changed from {$oldQty} to {$quantity}";
            $tx->bind_param('iisis', $id, $_SESSION['user_id'], $type, $abs, $notes); $tx->execute();
        }
        audit($conn, (int)$_SESSION['user_id'], 'UPDATE', 'products', $id, "Updated {$product['product_code']}");
        flash('success', 'Product updated successfully.');
        header('Location: search.php'); exit;
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Edit product | Inventory Manager</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<?php include __DIR__ . '/../config/nav.php'; ?><main class="container narrow"><div class="page-head"><div><p class="eyebrow">Catalog</p><h1>Edit product</h1></div></div>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<section class="card"><form method="post" class="grid-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
<label>Product code<input value="<?= e($product['product_code']) ?>" disabled></label>
<label>Product name<input name="product_name" value="<?= e($product['product_name']) ?>" required maxlength="150"></label>
<label>Category<input name="category" value="<?= e($product['category']) ?>" maxlength="100"></label>
<label>Quantity<input type="number" name="quantity" min="0" value="<?= (int)$product['quantity'] ?>" required></label>
<label>Unit price (RWF)<input type="number" name="unit_price" min="0" step="0.01" value="<?= e((string)$product['unit_price']) ?>" required></label>
<label>Low-stock threshold<input type="number" name="low_stock_threshold" min="0" value="<?= (int)$product['low_stock_threshold'] ?>" required></label>
<div class="form-actions"><a class="btn secondary" href="search.php">Cancel</a><button class="btn primary" type="submit">Save changes</button></div></form></section></main></body></html>
