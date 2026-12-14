<?php
require_once __DIR__ . '/../config/auth.php';
require_role(['admin']);
$result=$conn->query('SELECT a.created_at, u.username, u.role, a.action, a.entity, a.entity_id, a.details FROM audit_logs a JOIN users u ON u.id=a.user_id ORDER BY a.created_at DESC LIMIT 200');
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Audit log | Inventory Manager</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<?php include __DIR__ . '/../config/nav.php'; ?><main class="container"><div class="page-head"><div><p class="eyebrow">Security</p><h1>Audit log</h1><p class="muted">Administrative record of important system actions.</p></div></div><section class="card"><div class="table-wrap"><table><thead><tr><th>Date</th><th>User</th><th>Role</th><th>Action</th><th>Entity</th><th>Details</th></tr></thead><tbody><?php while($r=$result->fetch_assoc()): ?><tr><td><?= e($r['created_at']) ?></td><td><?= e($r['username']) ?></td><td><?= e($r['role']) ?></td><td><span class="badge"><?= e($r['action']) ?></span></td><td><?= e($r['entity']) ?> #<?= (int)$r['entity_id'] ?></td><td><?= e($r['details']) ?></td></tr><?php endwhile; ?></tbody></table></div></section></main></body></html>
