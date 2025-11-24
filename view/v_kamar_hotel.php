<?php
// FILE: view/v_kamar_hotel.php
// Variabel: $detail_hotel, $tipe_kamar, $is_logged_in

if (!function_exists('formatRupiah')) {
    function formatRupiah($number) {
        return 'Rp ' . number_format($number, 0, ',', '.');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kamar - <?php echo htmlspecialchars($detail_hotel['nama_hotel']); ?></title>
    <style>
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

        .container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .hotel-header {
            background-color: white;
            padding: 2rem;
            border-radius: 0.75rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .hotel-header h1 {
            margin: 0;
            color: var(--color-primary);
        }

        .hotel-header p {
            color: #4b5563;
        }

        .room-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .room-card {
            background-color: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .room-details h3 {
            margin-top: 0;
            margin-bottom: 0.5rem;
            color: var(--color-text-dark);
        }

        .room-details p {
            margin: 0;
            color: #6b7280;
            font-size: 0.9rem;
        }

        .room-price {
            text-align: right;
        }

        .room-price .price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-secondary);
            margin-bottom: 0.5rem;
        }

        .room-price .btn-select {
            padding: 0.75rem 1.5rem;
            background-color: var(--color-primary);
            color: white;
            border: none;
            border-radius: 0.5rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .room-price .btn-select:hover {
            background-color: #2563eb;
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
    </style>
</head>
<body>

<div class="navbar">
        <span class="logo">Travelku Hotel</span>
        <div class="nav-links">
            <a href="c_hotel.php?aksi=home">Beranda</a>
        </div>
    </div>

    <div class="container">
        <div class="hotel-header">
            <h1><?php echo htmlspecialchars($detail_hotel['nama_hotel']); ?></h1>
            <p><?php echo htmlspecialchars($detail_hotel['alamat']); ?>, <?php echo htmlspecialchars($detail_hotel['kota']); ?></p>
            <p>Bintang: <?php echo $detail_hotel['bintang']; ?></p>
            <a href="c_hotel.php?aksi=home" style="color: var(--color-primary); text-decoration: none;">&larr; Kembali ke Pencarian</a>
        </div>

        <h2>Pilih Tipe Kamar</h2>

        <div class="room-list">
            <?php if (!empty($tipe_kamar)): ?>
                <?php foreach ($tipe_kamar as $kamar): ?>
                    <div class="room-card">
                        <div class="room-details">
                            <h3><?php echo htmlspecialchars($kamar['nama']); ?></h3>
                            <p>Kapasitas: <?php echo $kamar['kapasitas']; ?> orang</p>
                        </div>
                        <div class="room-price">
                            <div class="price"><?php echo formatRupiah($kamar['harga']); ?> / malam</div>
                            
                            <form action="c_hotel.php?aksi=booking_detail" method="post">
                                <input type="hidden" name="id_hotel" value="<?php echo $detail_hotel['id_hotel']; ?>">
                                <input type="hidden" name="id_kamar" value="<?php echo $kamar['id']; ?>">
                                <input type="hidden" name="harga" value="<?php echo $kamar['harga']; ?>">
                                <input type="hidden" name="check_in" value="<?php echo date('Y-m-d'); ?>">
                                <input type="hidden" name="check_out" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                                
                            <form action="c_hotel.php?aksi=booking_detail" method="post">
                                <input type="hidden" name="id_hotel" value="<?php echo $detail_hotel['id_hotel']; ?>">
                                <input type="hidden" name="id_kamar" value="<?php echo $kamar['id']; ?>">
                                <input type="hidden" name="harga" value="<?php echo $kamar['harga']; ?>">
                                <input type="hidden" name="check_in" value="<?php echo date('Y-m-d'); ?>">
                                <input type="hidden" name="check_out" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                                <button type="submit" class="btn-select">Pesan Sekarang</button>
                            </form>


                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Tidak ada tipe kamar tersedia untuk hotel ini.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>