<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
    <style>
        body { background:#fff; color:#111; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; }
        .app { max-width:900px; margin:0 auto; padding:18px; background:#fff; }
        .top { margin-bottom:20px; padding:12px; background:#d32f2f; color:#fff; border:1px solid #b71c1c; border-radius:8px; }
        .top a { color:#fff; margin-left:10px; text-decoration:none; }
        h1 { margin:0 0 14px; color:#b71c1c; }
        .item { background:#fff; border:1px solid #eee; border-radius:10px; padding:12px; margin:12px 0; display:grid; grid-template-columns:120px 1fr auto; gap:12px; align-items:center; }
        .item img { width:120px; height:90px; object-fit:cover; border-radius:8px; border:1px solid #ddd; }
        .item-info { color:#111; }
        .item h3 { margin:0 0 5px; font-size:1rem; }
        .item p { margin:3px 0; color:#333; }
        .actions { color:#d32f2f; text-decoration:none; font-weight:600; }
        .buy-btn{ margin-top:16px; border:none; border-radius:8px; background:#d32f2f; color:#fff; font-weight:700; padding:10px 16px; cursor:pointer; }
        .buy-btn:hover{ background:#e53935; }
        .header { margin-bottom:12px; padding:14px; border-radius:10px; background:#fbe9e7; border:1px solid #ffcdd2; color:#b71c1c; }
    </style>
</head>
<body>
    <div class="app">
        <div class="header">
            <?php if (!empty($_SESSION['user'])): ?>
                <strong style="color:#ffd79d;">Hi, <?= htmlspecialchars($_SESSION['user']['name']) ?></strong> | <a href="/logout">Logout</a> | <a href="/">Products</a>
            <?php else: ?>
                <a href="/login">Login</a> | <a href="/register">Register</a> | <a href="/">Products</a>
            <?php endif; ?>
        </div>
        <h1>Your Cart</h1>
        <?php if (!empty($cart_items)): ?>
        <?php $total = 0; ?>
        <?php foreach ($cart_items as $id => $qty):
            $id = (int)$id;
            $qty = (int)$qty;
            $product = $GLOBALS['conn']->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
            if (!$product) continue;
            $subtotal = $product['price'] * $qty;
            $total += $subtotal;
        ?>
            <div class="item">
                <img src="/assets/images/<?= htmlspecialchars($product['image'] ?: 'default.svg') ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
                <div class="item-info">
                    <h3><?= htmlspecialchars($product['name']) ?></h3>
                    <p>₱<?= number_format($product['price'], 2) ?> x <?= $qty ?></p>
                    <p>Subtotal: ₱<?= number_format($subtotal, 2) ?></p>
                </div>
                <div>
                    <a class="actions" href="/cart/remove?product_id=<?= $id ?>">Remove</a>
                </div>
            </div>
        <?php endforeach; ?>
        <h2>Total: ₱<?= number_format($total, 2) ?></h2>
        <form action="/checkout/process" method="POST">
            <button class="buy-btn" type="submit">Checkout with PayMongo</button>
        </form>
    <?php else: ?>
        <p>Your cart is empty.</p>
    <?php endif; ?>
</body>
</html>
