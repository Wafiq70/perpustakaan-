<!DOCTYPE html>
<html>
<head>
    <title>Register - Perpustakaan</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .register-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }
        .register-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
        }
        .register-box h1 { text-align: center; color: #333; }
        .register-box h2 { text-align: center; color: #666; font-weight: normal; font-size: 18px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; font-size: 14px; }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .form-group input:focus, .form-group select:focus { border-color: #667eea; outline: none; }
        .btn-register {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        .btn-register:hover { background: #5a67d8; }
        .login-link { text-align: center; margin-top: 20px; color: #666; }
        .login-link a { color: #667eea; font-weight: 600; text-decoration: none; }
        .alert { padding: 12px; border-radius: 5px; margin-bottom: 20px; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .info-text { font-size: 12px; color: #666; margin-top: 4px; }
        .btn-back { display: inline-block; margin-bottom: 15px; color: #667eea; text-decoration: none; }
        .btn-back:hover { text-decoration: underline; }
        .password-requirements { font-size: 12px; color: #666; margin-top: 5px; padding-left: 5px; }
        .password-requirements li { list-style: none; }
        .password-requirements li::before { content: "• "; color: #667eea; }
        
        /* Password toggle */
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
        .toggle-password:hover { opacity: 0.7; }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-box">
            <a href="index.php?action=login" class="btn-back">← Kembali</a>
            <h1>📚 Perpustakaan</h1>
            <h2>📝 Registrasi Mahasiswa</h2>

            <?php if (isset($_SESSION['register_errors'])): ?>
                <div class="alert alert-error">
                    <strong>⚠️ Error:</strong>
                    <ul style="margin:5px 0 0 20px;">
                        <?php foreach ($_SESSION['register_errors'] as $err): ?>
                            <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php unset($_SESSION['register_errors']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['register_success'])): ?>
                <div class="alert alert-success">
                    <?= $_SESSION['register_success']; unset($_SESSION['register_success']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php?action=proses_register" id="registerForm">
                <div class="form-group">
                    <label>NIM *</label>
                    <input type="text" name="nim" required placeholder="2310001" 
                           value="<?= isset($_SESSION['old_input']['nim']) ? htmlspecialchars($_SESSION['old_input']['nim']) : '' ?>">
                    <div class="info-text">Harus angka, minimal 7 digit</div>
                </div>
                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="nama" required placeholder="Restu Wahyudi"
                           value="<?= isset($_SESSION['old_input']['nama']) ? htmlspecialchars($_SESSION['old_input']['nama']) : '' ?>">
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required placeholder="contoh@email.com"
                           value="<?= isset($_SESSION['old_input']['email']) ? htmlspecialchars($_SESSION['old_input']['email']) : '' ?>">
                </div>
                <div class="form-group">
                    <label>Program Studi *</label>
                    <select name="prodi" required>
                        <option value="">Pilih</option>
                        <?php 
                        $prodi_list = ['Informatika','Sistem Informasi','Teknik Komputer','Manajemen','Akuntansi','Hukum'];
                        foreach ($prodi_list as $p) {
                            $sel = (isset($_SESSION['old_input']['prodi']) && $_SESSION['old_input']['prodi'] == $p) ? 'selected' : '';
                            echo "<option value='$p' $sel>$p</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Password *</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="regPassword" required placeholder="Minimal 6 karakter">
                        <button type="button" class="toggle-password" onclick="togglePassword('regPassword', this)">👁️</button>
                    </div>
                    <ul class="password-requirements">
                        <li>Minimal 6 karakter</li>
                        <li>Kombinasi huruf & angka</li>
                    </ul>
                    <div id="passwordStrength" style="font-size:12px; margin-top:5px;"></div>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password *</label>
                    <div class="password-wrapper">
                        <input type="password" name="confirm_password" id="regConfirmPassword" required placeholder="Ulangi password">
                        <button type="button" class="toggle-password" onclick="togglePassword('regConfirmPassword', this)">👁️</button>
                    </div>
                    <div id="confirmMatch" style="font-size:12px; margin-top:5px;"></div>
                </div>
                <button type="submit" class="btn-register">Daftar Sekarang</button>
                <div class="login-link">
                    Sudah punya akun? <a href="index.php?action=login">Login di sini</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Toggle password visibility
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

        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const nim = document.querySelector('input[name="nim"]').value;
            if (!/^\d+$/.test(nim)) { alert('⚠️ NIM harus angka!'); e.preventDefault(); return false; }
            const pass = document.getElementById('regPassword').value;
            const confirm = document.getElementById('regConfirmPassword').value;
            if (pass.length < 6) { alert('⚠️ Password minimal 6 karakter!'); e.preventDefault(); return false; }
            if (pass !== confirm) { alert('⚠️ Konfirmasi password