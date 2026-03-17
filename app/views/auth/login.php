<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { margin:0; background:#fff; color:#111; font-family:Arial,Helvetica,sans-serif; }
        .card { margin:60px auto; max-width:420px; background:#fff; border:1px solid #ddd; border-radius:10px; padding:20px; box-shadow:0 4px 12px rgba(0,0,0,0.08); }
        h1 { margin-top:0; color:#b71c1c; }
        label { display:block; margin:10px 0 4px; color:#333; }
        input { width:100%; padding:8px; border:1px solid #ccc; border-radius:6px; background:#fff; color:#111; }
        button { margin-top:14px; background:#d32f2f; border:none; color:#fff; border-radius:6px; padding:10px 15px; cursor:pointer; }
        button:hover { background:#e53935; }
        a { color:#d32f2f; }
        .error { color:#b00020; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Login</h1>
        <?php if (!empty($err)): ?><p class="error"><?= htmlspecialchars($err) ?></p><?php endif; ?>
        <form method="POST" action="/login">
            <label>Email</label>
            <input type="email" name="email" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="/register">Register</a></p>
    </div>
</body>
</html>
