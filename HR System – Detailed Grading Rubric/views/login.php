<!DOCTYPE html>
<html>
<head>
     <title>Login</title>
    <style>
        body { font-family: Arial; background: #f4f6f8; display: flex; height: 100vh; justify-content: center; align-items: center; }
        .login-box { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 3px 6px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; }
        button { padding: 10px; width: 100%; background: #3498db; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #2980b9; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="login-box">
<h2>Login</h2>
<form action="../controllers/login.php" method="POST">
    <label>Username:</label>
    <input type="text" name="username" required>
    <br>
    <label>Password:</label>
    <input type="password" name="password" required>
    <br>
    <button type="submit">Login</button>
</form>
</div>
</body>
</html>




