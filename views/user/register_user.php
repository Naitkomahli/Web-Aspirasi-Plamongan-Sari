<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="form-box" id="login-form">
            <h2>Register</h2>
            <form method="POST" action="../../controllers/proses_register_user.php" class="input-group">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Register</button>
            </form>
            <p>Sudah punya akun? <a href="../../views/auth/login.php">Login</a></p>
        </div>
    </div>
</body>
</html>