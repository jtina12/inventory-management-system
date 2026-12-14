<?php
require_once __DIR__ . '/../config/auth.php';
require_role(['admin','manager']);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $code = strtoupper(trim($_POST['product_code'] ?? ''));
    $name = trim($_POST['product_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>0]]);
    $price = filter_var($_POST['unit_price'] ?? null, FILTER_VALIDATE_FLOAT);
    $threshold = filter_var($_POST['low_stock_threshold'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>0]]);

    if (!preg_match('/^[A-Z0-9._-]{2,30}$/', $code) || $name === '' || $quantity === false || $price === false || $price < 0 || $threshold === false) {
        $error = 'Please provide valid product details.';
    } else {
        $stmt = $conn->prepare('INSERT INTO products (product_code, product_name, category, quantity, unit_price, low_stock_threshold) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('sssidi', $code, $name, $category, $quantity, $price, $threshold);
        try {
            $stmt->execute();
            $id = $conn->insert_id;
            if ($quantity > 0) {
                $tx = $conn->prepare('INSERT INTO inventory_transactions (product_id, user_id, transaction_type, quantity, notes) VALUES (?, ?, ?, ?, ?)');
                $type = 'STOCK_IN';
                $notes = 'Initial stock';
                $tx->bind_param('iisis', $id, $_SESSION['user_id'], $type, $quantity, $notes);
                $tx->execute();
            }
            audit($conn, (int)$_SESSION['user_id'], 'CREATE', 'products', $id, "Created product {$code}");
            flash('success', 'Product added successfully.');
            header('Location: search.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $error = $e->getCode() === 1062 ? 'Product code already exists.' : 'Unable to create the product.';
        }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Add product | Inventory Manager</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<?php include __DIR__ . '/../config/nav.php'; ?><main class="container narrow"><div class="page-head"><div><p class="eyebrow">Catalog</p><h1>Add product</h1></div></div>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<section class="card"><form method="post" class="grid-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Product code<input name="product_code" required maxlength="30" placeholder="PRD-001"></label>
<label>Product name<input name="product_name" required maxlength="150"></label>
<label>Category<input name="category" maxlength="100" placeholder="Electronics"></label>
<label>Quantity<input type="number" name="quantity" min="0" required></label>
<label>Unit price (RWF)<input type="number" name="unit_price" min="0" step="0.01" required></label>
<label>Low-stock threshold<input type="number" name="low_stock_threshold" min="0" value="5" required></label>
<div class="form-actions"><a class="btn secondary" href="search.php">Cancel</a><button class="btn primary" type="submit">Add product</button></div></form></section></main></body></html>
