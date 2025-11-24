<?php
// FILE: view/v_login.php
// Tampilan untuk form login pengguna.
$error_message = $error_message ?? ''; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Travelku Hotel</title>
    <style>
        /* (CSS tetap sama seperti sebelumnya) */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #e9ecef; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .login-card { background-color: #ffffff; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); width: 100%; max-width: 400px; }
        h1 { color: #007bff; text-align: center; margin-bottom: 25px; font-weight: 700; }
        label { display: block; margin-bottom: 8px; color: #495057; font-weight: 600; }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            box-sizing: border-box;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        input[type="email"]:focus, input[type="password"]:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
            outline: none;
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.1s;
            font-weight: 600;
        }
        .btn-login:hover { background-color: #0056b3; }
        .btn-login:active { transform: scale(0.99); }
        .link-register { text-align: center; margin-top: 20px; font-size: 0.9rem; }
        .link-register a { color: #28a745; text-decoration: none; font-weight: 600; }
        .link-register a:hover { text-decoration: underline; }
        .error-message { color: #dc3545; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center; font-weight: 500; }
        
        .info-simulasi { margin-top: 25px; padding: 15px; background-color: #eaf3ff; border: 1px solid #cce5ff; border-radius: 8px; font-size: 0.9rem; }
        .info-simulasi p { margin: 5px 0; }
        .info-simulasi strong { color: #004085; }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>Masuk Akun Travelku</h1>
        
        <?php if ($error_message): ?>
            <p class="error-message"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>

        <form action="../controller/c_hotel.php?aksi=login_attempt" method="post">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required placeholder="Masukkan email Anda">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required placeholder="Masukkan password Anda">

            <button type="submit" class="btn-login">Masuk</button>
        </form>

        <p class="link-register">
            Belum punya akun? <a href="v_register.php">Daftar di sini</a>
        </p>
        
    </div>
</body>
</html>