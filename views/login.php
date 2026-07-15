<!DOCTYPE html>
<html>
<head>
    <title>Login - Perpustakaan</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .password-wrapper {
            position: relative;
        }
        .password-wrapper input {
            width: 100%;
            padding-right: 40px;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 18px;
            user-select: none;
            background: none;
            border: none;
        }
        .toggle-password:hover {
            opacity: 0.7;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1>📚 Perpustakaan</h1>
            <h2>Login</h2>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="index.php?action=login">
                <div class="form-group">
                    <label>Username / NIM</label>
                    <input type="text" name="username" required placeholder="admin atau NIM">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="loginPassword" required placeholder="Password">
                        <button type="button" class="toggle-password" onclick="togglePassword('loginPassword', this)">👁️</button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
            
            <div style="margin-top:15px; text-align:center;">
                <a href="index.php?action=register" style="color:#667eea; font-weight:600;">📝 Belum punya akun? Daftar</a>
            </div>
            <div class="info">
                <p>🔐 Demo: admin / admin123</p>
                <p>🔐 Mahasiswa: NIM / admin123 (jika sudah diverifikasi)</p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                button.textContent = '🙈';
            } else {
                input.type = 'password';
                button.textContent = '👁️';
            }
        }
    </script>
</body>
</html>