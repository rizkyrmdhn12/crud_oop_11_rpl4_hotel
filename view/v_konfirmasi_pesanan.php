<?php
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
    <title>Konfirmasi Pesanan - <?php echo htmlspecialchars($detail_hotel['nama_hotel']); ?></title>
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
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .booking-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        .main-content, .sidebar {
            background-color: white;
            padding: 2rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .sidebar h2 {
            color: var(--color-primary);
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 0.5rem;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
        }
        
        .total-price {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--color-secondary);
            margin-top: 1rem;
            border-top: 1px dashed #d1d5db;
            padding-top: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--color-text-dark);
        }

        .form-group input, .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            box-sizing: border-box;
        }

        .btn-lanjut {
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

        .btn-lanjut:hover {
            background-color: #2563eb;
        } 
        .sidebar {
            background: #ffffff;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
        }

        .sidebar-title {
            color: var(--color-primary);
            margin-bottom: 1rem;
            font-size: 1.3rem;
            font-weight: 700;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 0.7rem;
        }

        .summary-wrapper {
            display: flex;
            flex-direction: column;
            gap: 0.9rem;
            font-size: 0.95rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
        }

        .summary-label {
            color: #6b7280;
        }

        .summary-value {
            font-weight: 700;
            text-align: right;
            color: #111;
        }

        .price-section {
            margin: 1rem 0;
            padding: 1rem 0;
            border-top: 1px dashed #d1d5db;
            border-bottom: 1px dashed #d1d5db;
            display: flex;
            justify-content: space-between;
        }

        .total-card {
            margin-top: 1rem;
            padding: 1.2rem;
            background: #ecfdf5;
            border-left: 4px solid var(--color-secondary);
            border-radius: 0.75rem;
        }

        .total-title {
            font-size: 1rem;
            color: #047857;
            font-weight: 600;
        }

        .total-price {
            font-size: 1.9rem;
            font-weight: 800;
            color: var(--color-secondary);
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
        <h1 style="color: var(--color-text-dark);">Konfirmasi & Isi Data Tamu</h1>

        <div class="booking-layout">
            <div class="main-content">
                <form action="c_hotel.php" method="post">
    <h2>Data Kontak Pemesan</h2>
    <p style="color: #6b7280;">Pastikan data ini benar untuk komunikasi terkait pemesanan.</p>

    <div class="form-group">
        <label for="pemesan_nama">Nama Lengkap</label>
        <input type="text" id="pemesan_nama" name="pemesan_nama" required value="<?php echo htmlspecialchars($_SESSION['nama'] ?? ''); ?>">
    </div>

    <div class="form-group">
        <label for="pemesan_email">Email</label>
        <input type="email" id="pemesan_email" name="pemesan_email" required value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>">
    </div>

    <div class="form-group">
        <label for="pemesan_hp">Nomor Handphone</label>
        <input type="tel" id="pemesan_hp" name="pemesan_hp" required>
    </div>

    <h2>Permintaan Khusus</h2>
    <div class="form-group">
        <textarea id="permintaan_khusus" name="permintaan_khusus" rows="3"></textarea>
    </div>

    <!-- Data booking -->
    <input type="hidden" name="aksi" value="pembayaran">
    <input type="hidden" name="id_hotel" value="<?php echo $detail_hotel['id_hotel']; ?>">
    <input type="hidden" name="id_kamar" value="<?php echo $detail_kamar['id']; ?>">
    <input type="hidden" name="check_in" value="<?php echo $check_in; ?>">
    <input type="hidden" name="check_out" value="<?php echo $check_out; ?>">
    <input type="hidden" name="harga_per_malam" value="<?php echo $detail_kamar['harga']; ?>">
    <input type="hidden" name="total_harga" value="<?php echo $total_harga; ?>">

    <button type="submit" class="btn-lanjut">Lanjut ke Pembayaran</button>
</form>

            </div>

            <div class="sidebar">

    <h2 class="sidebar-title">Ringkasan Pesanan</h2>

    <div class="summary-wrapper">

        <div class="summary-row">
            <span class="summary-label">Hotel</span>
            <span class="summary-value">
                <?php echo htmlspecialchars($detail_hotel['nama_hotel']); ?>
            </span>
        </div>

        <div class="summary-row">
            <span class="summary-label">Tipe Kamar</span>
            <span class="summary-value">
                <?php echo htmlspecialchars($detail_kamar['nama']); ?>
                (<?php echo $detail_kamar['kapasitas']; ?> orang)
            </span>
        </div>

        <div class="summary-row">
            <span class="summary-label">Check-in</span>
            <span><?= date('d F Y', strtotime($check_in)); ?></span>
        </div>

        <div class="summary-row">
            <span class="summary-label">Check-out</span>
            <span><?= date('d F Y', strtotime($check_out)); ?></span>
        </div>

        <div class="summary-row">
            <span class="summary-label">Lama Menginap</span>
            <span><?= $lama_menginap; ?> Malam</span>
        </div>

        <div class="price-section">
            <span class="summary-label">Harga Kamar (×<?= $lama_menginap; ?> malam)</span>
            <span class="summary-value">
                <?= formatRupiah($total_harga); ?>
            </span>
        </div>

        <div class="total-card">
            <div class="total-title">Total yang Harus Dibayar</div>
            <div class="total-price">
                <?= formatRupiah($total_harga); ?>
            </div>
        </div>

    </div>
</div>
            </div>
        </div>
    </div>
</body>
</html>