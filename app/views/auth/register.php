<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <style>
        body { margin:0; background:#081429; color:#e8f0ff; font-family:Arial,Helvetica,sans-serif; }
        .card { margin:60px auto; max-width:420px; background:#0f2c65; border:1px solid #2556a2; border-radius:10px; padding:20px; }
        h1 { margin-top:0; }
        label { display:block; margin:10px 0 4px; }
        input { width:100%; padding:8px; border:1px solid #3a72bc; border-radius:6px; background:#152f71; color:#fff; }
        button { margin-top:14px; background:#2657ab; border:none; color:#fff; border-radius:6px; padding:10px 15px; cursor:pointer; }
        a { color:#b8d4ff; }
        .error { color:#ff8b8b; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Register</h1>
        <?php if (!empty($err)): ?><p class="error"><?= htmlspecialchars($err) ?></p><?php endif; ?>
        <form method="POST" action="/register">
            <label>Name</label><input type="text" name="name" required>
            <label>Email</label><input type="email" name="email" required>
            <label>Password</label><input type="password" name="password" required>
            <label>Confirm Password</label><input type="password" name="confirm_password" required>
            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="/login">Login</a></p>
    </div>
</body>
</html>
