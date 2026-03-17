<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Success</title>
    <style>
        body { background:#0b121f; color:#fff; margin:0; font-family:Inter, Arial, sans-serif; }
        .app { max-width:760px; margin:32px auto; background:#14264f; border:1px solid #344f9d; border-radius:14px; padding:22px; box-shadow: 0 6px 20px rgba(0,0,0,0.4); }
        .top { margin-bottom:14px; padding:10px; background:#1e3d86; border-radius:8px; }
        .top a { color:#ffd8a1; text-decoration:none; margin-right:10px; }
        .title { color:#ffb45f; font-size:1.6rem; margin:0; }
        .badge { background:#ffa43f; color:#1f1f24; padding:5px 10px; border-radius:999px; font-weight:700; }
    </style>
</head>
<body>
    <div class="app">
        <div class="top">
            <?php if (!empty($_SESSION['user'])): ?>
                <span>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?></span> | <a href="/logout">Logout</a> | <a href="/">Products</a>
            <?php else: ?>
                <a href="/login">Login</a> | <a href="/register">Register</a> | <a href="/">Products</a>
            <?php endif; ?>
        </div>
        <h1 class="title">Payment Success <span class="badge">Done</span></h1>
    <?php if (!empty($order)): ?>
        <p>Order #<?= (int)$order['id'] ?> was successfully placed.</p>
        <p>Total: ₱<?= number_format($order['total_amount'], 2) ?></p>
        <p>Status: <?= htmlspecialchars($order['payment_status']) ?></p>
    <?php else: ?>
        <p>Order not found.</p>
    <?php endif; ?>
    <a href="/">Continue Shopping</a>
</body>
</html>
