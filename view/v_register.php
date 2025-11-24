<?php
// FILE: view/v_register.php
// Variabel: $error_message (jika ada error registrasi)
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun Baru</title>
    <style>
        :root {
            --color-primary: #3b82f6;
            --color-danger: #ef4444;
            --color-bg: #f3f4f6;
            --color-text-dark: #1f2937;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--color-bg);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .register-card {
            background-color: white;
            padding: 3rem;
            border-radius: 0.75rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            width: 100%;
            max-width: 450px;
            text-align: center;
        }

        .register-card h1 {
            color: var(--color-primary);
            margin-top: 0;
            margin-bottom: 1.5rem;
        }
        
        .alert-error {
            background-color: #fee2e2;
            color: var(--color-danger);
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
            text-align: left;
        }

        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #4b5563;
        }

        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            box-sizing: border-box;
        }

        .btn-submit {
            width: 100%;
            padding: 1rem;
            background-color: var(--color-primary);
            color: white;
            border: none;
            border-radius: 0.5rem;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-submit:hover {
            background-color: #2563eb;
        }
        
        .login-link {
            margin-top: 1.5rem;
            font-size: 0.9rem;
        }

        .login-link a {
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="register-card">
        <h1>Buat Akun Baru</h1>

        <?php if (isset($error_message)): ?>
            <div class="alert-error">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <form action="../controller/c_hotel.php?aksi=register_attempt" method="post">
            <div class="form-group">
                <label for="nama_tamu">Nama Lengkap</label>
                <input type="text" id="nama_tamu" name="nama_tamu" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="no_hp">Nomor Handphone</label>
                <input type="tel" id="no_hp" name="no_hp" required>
            </div>
            
            <button type="submit" class="btn-submit">Daftar</button>
        </form>

        <p class="login-link">Sudah punya akun? <a href="v_login.php">Masuk di sini</a></p>
        <p class="login-link"><a href="../controller/c_hotel.php?aksi=home">&larr; Kembali ke Beranda</a></p>
    </div>

</body>
</html>