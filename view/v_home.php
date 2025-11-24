<?php
// FILE: view/v_home.php
// Variabel: $data_hotel, $keyword, $filters, $is_logged_in, $nama_user
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Hotel - Travelku</title>
    <style>
        /* CSS umum (disimpan di sini untuk satu file) */
        :root {
            --color-primary: #3b82f6;
            --color-secondary: #10b981;
            --color-bg: #f3f4f6;
            --color-text-dark: #1f2937;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--color-bg);
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: var(--color-primary);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 1.5rem;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            transition: background-color 0.2s;
        }

        .navbar a:hover {
            background-color: #2563eb;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .search-bar {
            background-color: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .search-bar form {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .search-bar input, .search-bar button {
            padding: 0.75rem;
            border-radius: 0.5rem;
            border: 1px solid #d1d5db;
        }

        .search-bar input[type="text"] {
            flex-grow: 1;
        }
        
        .search-bar input[type="date"], .search-bar input[type="number"] {
            flex-basis: 150px;
        }
        
        .search-bar button {
            background-color: var(--color-primary);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
            flex-grow: 1;
        }
        
        .search-bar button:hover {
            background-color: #2563eb;
        }

        .hotel-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .hotel-card {
            background-color: white;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .hotel-card:hover {
            transform: translateY(-5px);
        }

        .hotel-content {
            padding: 1.5rem;
        }

        .hotel-card h3 {
            margin-top: 0;
            margin-bottom: 0.5rem;
            color: var(--color-text-dark);
        }

        .hotel-card p {
            margin: 0.25rem 0;
            color: #4b5563;
        }

        .price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--color-secondary);
            margin-top: 1rem;
        }

        .btn-detail {
            display: block;
            text-align: center;
            padding: 0.75rem;
            background-color: var(--color-primary);
            color: white;
            text-decoration: none;
            border-radius: 0.5rem;
            margin-top: 1rem;
            transition: background-color 0.2s;
        }

        .btn-detail:hover {
            background-color: #2563eb;
        }
        h1 {
            text-align: center;
        }
        .search-form-container {
        display: flex;
        justify-content: center;
        margin-bottom: 2rem;
    }

    .search-form {
        display: flex;
        gap: 0.5rem;
        width: 100%;
        max-width: 500px;
    }

    .search-form input[type="text"] {
        flex: 1;
        padding: 0.75rem 1rem;
        border-radius: 0.5rem;
        border: 1px solid #d1d5db;
        font-size: 1rem;
        transition: border-color 0.2s;
    }

    .search-form input[type="text"]:focus {
        border-color: #3b82f6;
        outline: none;
    }

    .search-form button {
        padding: 0.75rem 1.5rem;
        background-color: #3b82f6;
        color: white;
        border: none;
        border-radius: 0.5rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .search-form button:hover {
        background-color: #2563eb;
    }
    </style>
</head>
<body>
    <div class="navbar">
        <span class="logo">Travelku Hotel</span>
        <div class="nav-links">
            <a href="c_hotel.php?aksi=home">Beranda</a>
            <?php if ($id_logged_in): ?>
                <a href="c_hotel.php?aksi=profile" style="font-weight: 600;">Akun Saya (<?php echo htmlspecialchars($nama_user); ?>)</a>
                <a href="c_hotel.php?aksi=logout">Logout</a>
            <?php else: ?>
                <a href="../view/v_login.php">Login</a>
                <a href="../view/v_register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <h1>Temukan Hotel Impian Anda</h1>
        
        <div class="search-form-container">
    <form action="c_hotel.php" method="get" class="search-form">
        <input type="hidden" name="aksi" value="home">
        <input 
            type="text" 
            name="search" 
            placeholder="Cari nama hotel..." 
            value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" 
            required
        >
        <button type="submit">Cari Hotel</button>
    </form>
</div>

        <div class="hotel-list">
            <?php if (!empty($data_hotel)): ?>
                <?php foreach ($data_hotel as $hotel): ?>
                    <div class="hotel-card">
                        <img src="https://plus.unsplash.com/premium_photo-1675616563084-63d1f129623d?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8a2FtYXIlMjBob3RlbHxlbnwwfHwwfHx8MA%3D%3D" alt="Gambar Hotel" style="width: 100%; height: 250px; object-fit: cover;">
                        <div class="hotel-content">
                            <h3><?php echo htmlspecialchars($hotel['nama_hotel']); ?></h3>
                            <p><?php echo htmlspecialchars($hotel['kota']); ?> | Bintang <?php echo $hotel['bintang']; ?></p>
                            <p><?php echo htmlspecialchars($hotel['deskripsi']); ?></p>
                            <?php if ($id_logged_in): ?>
                                <a href="c_hotel.php?aksi=detail_hotel&id_hotel=<?php echo $hotel['id_hotel']; ?>" class="btn-detail">Pilih Kamar</a>
                            <?php else: ?>
                                <a href="../view/v_login.php" class="btn-detail" style="background-color: #f97316;">Login untuk Booking</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Tidak ada hotel yang ditemukan sesuai kriteria Anda.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

