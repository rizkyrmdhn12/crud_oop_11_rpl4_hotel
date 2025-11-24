<?php
$nama_tamu = $user_data['nama'] ?? '';
$email = $user_data['email'] ?? '';
$no_hp = $user_data['no_telepon'] ?? '';
$user_role = $user_data['role'] ?? 'Tamu';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Akun Saya - <?php echo htmlspecialchars($nama_tamu); ?></title>
<style>
:root { --color-primary:#3b82f6; --color-success:#10b981; --color-danger:#ef4444; --color-bg:#f3f4f6; --color-text-dark:#1f2937; }
body { font-family: 'Inter', sans-serif; background-color: var(--color-bg); margin:0; padding:0; }
.container { max-width:600px; margin:3rem auto; padding:0 1rem; }
.profile-card { background-color:white; padding:2.5rem; border-radius:0.75rem; box-shadow:0 20px 25px -5px rgba(0,0,0,0.1),0 10px 10px -5px rgba(0,0,0,0.04); text-align:center; }
.avatar { width:100px; height:100px; background-color: var(--color-primary); color:white; border-radius:50%; display:inline-flex; justify-content:center; align-items:center; font-size:2.5rem; font-weight:700; margin-bottom:1.5rem; }
.section-title { font-size:1.5rem; font-weight:700; color:var(--color-text-dark); margin-bottom:0.5rem; }
.role-tag { background-color:#d1d5db; color:var(--color-text-dark); padding:0.25rem 0.75rem; border-radius:9999px; font-size:0.875rem; font-weight:600; display:inline-block; margin-bottom:1.5rem; }
.form-group { margin-bottom:1rem; text-align:left; }
.form-group label { display:block; margin-bottom:0.5rem; font-weight:600; color:#4b5563; }
.form-group input { width:100%; padding:0.75rem; border:1px solid #d1d5db; border-radius:0.5rem; box-sizing:border-box; transition:border-color 0.2s; }
.form-group input:focus { outline:none; border-color:var(--color-primary); box-shadow:0 0 0 3px rgba(59,130,246,0.5); }
.btn-submit { width:100%; padding:1rem; background-color:var(--color-success); color:white; border:none; border-radius:0.5rem; font-size:1rem; font-weight:700; cursor:pointer; transition: background-color 0.2s; margin-top:1.5rem; }
.btn-submit:hover { background-color:#059669; }
.alert { padding:1rem; border-radius:0.5rem; margin-bottom:1.5rem; font-weight:600; text-align:left; }
.alert.success { background-color:#d1fae5; color:var(--color-success); }
.alert.error { background-color:#fee2e2; color:var(--color-danger); }
</style>
</head>
<body>
<div class="container">
    <div class="profile-card">
        <div class="avatar"><?php echo strtoupper(substr($nama_tamu,0,1)); ?></div>
        <h1 class="section-title">Akun Saya</h1>
        <span class="role-tag">Status: <?php echo htmlspecialchars(ucfirst($user_role)); ?></span>

        <?php if(isset($message)): ?>
            <div class="alert <?php echo htmlspecialchars($message['type']); ?>">
                <?php echo htmlspecialchars($message['text']); ?>
            </div>
        <?php endif; ?>

        <form action="c_hotel.php?aksi=update_profile_attempt" method="post">
            <div class="form-group">
                <label for="nama_tamu">Nama Lengkap</label>
                <input type="text" id="nama_tamu" name="nama_tamu" value="<?php echo htmlspecialchars($nama_tamu); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            <div class="form-group">
                <label for="no_hp">Nomor Handphone</label>
                <input type="tel" id="no_hp" name="no_hp" value="<?php echo htmlspecialchars($no_hp); ?>" required>
            </div>
            <button type="submit" class="btn-submit">Update Profil</button>
        </form>

        <div style="margin-top:2rem;">
            <a href="c_hotel.php?aksi=home" style="color: var(--color-primary); text-decoration:none; font-weight:600;">&larr; Kembali ke Beranda</a>
        </div>
    </div>
</div>
</body>
</html>
