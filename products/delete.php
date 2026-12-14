<?php
require_once __DIR__ . '/../config/auth.php';
require_role(['admin']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed.'); }
verify_csrf();
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) exit('Invalid product.');
$stmt = $conn->prepare('SELECT product_code, product_name FROM products WHERE id=?');
$stmt->bind_param('i',$id); $stmt->execute(); $product=$stmt->get_result()->fetch_assoc();
if (!$product) { flash('error','Product not found.'); header('Location: search.php'); exit; }
$stmt = $conn->prepare('DELETE FROM products WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute();
audit($conn,(int)$_SESSION['user_id'],'DELETE','products',$id,"Deleted {$product['product_code']} - {$product['product_name']}");
flash('success','Product deleted successfully.');
header('Location: search.php'); exit;
