<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Store - Products</title>
    <style>
        body { margin:0; font-family: Inter, Arial, sans-serif; background:#ffffff; color:#111; }
        .app { max-width:1100px; margin:0 auto; padding:16px; background:#fff; }
        .top { display:flex; justify-content:space-between; align-items:center; background:#c62828; color:#fff; border:1px solid #b71c1c; padding:12px 16px; border-radius:10px; margin-bottom:14px; }
        .top a { color:#fff; text-decoration:none; margin-left:10px; font-weight:500; }
        h1 { margin:0 0 10px; color:#b71c1c; }
        .products{display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:14px;}
        .product{background:#fff; border:1px solid #ddd; border-radius:12px; padding:12px; box-shadow:0 4px 10px rgba(0,0,0,0.08);}
        .product img{width:100%; height:150px; object-fit:cover; border-radius:8px; border:1px solid #eee;}
        .product h3{margin:10px 0 4px; color:#111;}
        .product p{color:#333; font-size:.95rem; margin:3px 0;}
        .price{font-weight:700; color:#d84315; margin:8px 0;}
        form{margin-top:8px; display:flex; gap:6px; align-items:center; flex-wrap:wrap;}
        input[type=number]{width:62px; border-radius:6px; background:#fff; color:#111; border:1px solid #ccc; padding:4px 6px;}
        button{border:none; border-radius:8px; background:#d84315; color:#fff; font-weight:700; padding:8px 10px; cursor:pointer;}
        button:hover{background:#ff5722;}
        .badge{display:inline-block; margin-top:6px; background:#ffe0b2; color:#bf360c; font-size:.78rem; padding:3px 8px; border-radius:4px; font-weight:600;}
    </style>
</head>
<body>
    <div class="app">
        <div class="top">
            <div style="font-size:1.06rem; font-weight:700; color:#ffb86b;">Jensktiktok Onine Store
            </div>
            <div>
                <?php if (!empty($_SESSION['user'])): ?>
                    <span style="color:#f6f3da;">Hi, <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                    | <a href="/logout">Logout</a>
                <?php else: ?>
                    <a href="/login">Login</a> | <a href="/register">Register</a>
                <?php endif; ?>
                <a href="/cart" style="font-weight:700;">Cart</a>
            </div>
        </div>
        <h1>Products</h1>
        <div class="products">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $p): ?>
                <div class="product">
                    <img src="/assets/images/<?= htmlspecialchars($p['image'] ?: 'default.svg') ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                    <h3><?= htmlspecialchars($p['name']) ?></h3>
                    <p><?= nl2br(htmlspecialchars($p['description'])) ?></p>
                    <div class="price">₱<?= number_format($p['price'], 2) ?></div>
                    <div class="badge">In stock</div>
                    <form action="/cart/add" method="POST">
                        <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                        <input type="number" name="quantity" value="1" min="1">
                        <button type="submit">Add to cart</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No products found.</p>
        <?php endif; ?>
        </div>
    </div>
</body>
</html>
