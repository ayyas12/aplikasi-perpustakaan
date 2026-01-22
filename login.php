<?php 
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="asset/css/custom.css">
</head>

<body class="d-flex justify-content-center align-items-center" style="min-height:100vh; background:#f5f5f5;">

<div class="container" style="max-width: 420px;">
    <div class="card shadow p-4">

        <!-- LOGO DI DALAM KOTAK -->
        <div class="text-center mb-3">
            <img src="images/logo-unpam.png" alt="logo-unpam" style="width:100px;">
        </div>

        <h3 class="text-center mb-4">Login</h3>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="login_process.php" method="post" id="loginForm">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100" id="loginBtn">Login</button>
        </form>
        
        <div class="mt-3 text-center">
            <small class="text-muted">
                <a href="reset_password.php" class="text-decoration-none">Reset Password</a>
            </small>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');

    if (!this.checkValidity()) return;

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
});
</script>
<script src="asset/js/custom.js"></script>

</body>
</html>
