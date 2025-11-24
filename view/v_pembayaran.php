<?php
// FILE: view/v_pembayaran.php
// Variabel: $data_pemesanan, $metode_pembayaran (disediakan controller)

// --- INISIALISASI VARIABEL AMAN UNTUK MENCEGAH WARNINGS ---
// Data pemesanan diambil dari SESSION dan dikirim sebagai $data_pemesanan (array) oleh Controller.

// Ambil data detail dari $data_pemesanan yang dikirim dari Controller
$data_pemesanan = $data_pemesanan ?? [];
$detail_hotel = $data_pemesanan['detail_hotel'] ?? [];
$detail_kamar = $data_pemesanan['detail_kamar'] ?? [];
$check_in = $data_pemesanan['tanggal_check_in'] ?? '';
$check_out = $data_pemesanan['tanggal_check_out'] ?? '';

// Untuk data numerik (pastikan selalu angka)
$total_harga = (int) ($data_pemesanan['total_harga'] ?? 0);
$lama_menginap = (int) ($data_pemesanan['lama_menginap'] ?? 0);
$id_hotel = (int) ($data_pemesanan['id_hotel'] ?? 0);
$id_kamar = (int) ($data_pemesanan['id_tipe_kamar'] ?? 0);

// Untuk metode pembayaran
$metode_pembayaran = $metode_pembayaran ?? [];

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
    <!-- Menggunakan ?? '-' untuk memastikan kunci array tidak diakses jika array kosong -->
    <title>Pembayaran - <?php echo htmlspecialchars($detail_hotel['nama_hotel'] ?? 'Hotel Tidak Diketahui'); ?></title> 
    <style>
        :root {
            --color-primary: #3b82f6;
            --color-secondary: #10b981;
            --color-bg: #f3f4f6;
            --color-text-dark: #1f2937;
            --color-danger: #ef4444; /* Menambahkan warna danger untuk total harga */
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--color-bg);
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .payment-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        @media (max-width: 768px) {
            .payment-layout {
                grid-template-columns: 1fr;
            }
        }

        .main-content, .sidebar {
            background-color: white;
            padding: 2rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .main-content h2 {
            color: var(--color-primary);
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .payment-option {
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        /* Styling radio button yang terpilih */
        .payment-option input[type="radio"]:checked + span {
            font-weight: 700;
            color: var(--color-primary);
        }

        .payment-option:hover {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        .payment-option input[type="radio"] {
            margin-right: 1rem;
            transform: scale(1.5);
            accent-color: var(--color-primary);
        }

        .payment-option img {
            width: 40px;
            height: 40px;
            border-radius: 0.25rem;
            margin-left: auto;
            object-fit: contain; /* Memastikan logo terlihat baik */
        }
        
        .sidebar h3 {
            color: var(--color-text-dark);
            border-bottom: 1px dashed #e5e7eb;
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
            color: var(--color-danger);
            margin-top: 1rem;
            border-top: 2px solid #ef4444; /* Menggunakan warna danger */
            padding-top: 1rem;
            display: flex;
            justify-content: space-between;
        }
        
        .btn-finalize {
            width: 100%;
            padding: 1rem;
            background-color: var(--color-secondary);
            color: white;
            border: none;
            border-radius: 0.5rem;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 1rem;
        }

        .btn-finalize:disabled {
            background-color: #9ca3af;
            cursor: not-allowed;
        }

        .btn-finalize:hover:not(:disabled) {
            background-color: #059669;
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
            /* border-bottom: 1px dashed #d1d5db; // Dihapus karena sudah ada total-card */ 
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
        <h1 style="color: var(--color-text-dark);">Pilih Metode Pembayaran</h1>

        <div class="payment-layout">
            <div class="main-content">
                <!-- PENTING: Aksi diubah ke konfirmasi_pesanan -->
                <form id="paymentForm" action="c_hotel.php?aksi=konfirmasi_pesanan" method="post">
                    <h2>Metode Pembayaran</h2>

                    <?php 
                    // Perulangan ini aman karena $metode_pembayaran sudah diinisialisasi sebagai []
                    foreach ($metode_pembayaran as $method): 
                        // Menggunakan slugified nama sebagai value yang aman
                        $method_value = str_replace([' ', '(', ')'], ['_', '', ''], strtolower($method['nama'] ?? ''));
                    ?>
                        <label class="payment-option">
                            <!-- Input radio menggunakan nama metode sebagai value -->
                            <input type="radio" name="metode_pembayaran" value="<?php echo htmlspecialchars($method['nama'] ?? ''); ?>" required>
                            <span><?php echo htmlspecialchars($method['nama'] ?? 'Metode Tidak Dikenal'); ?></span>
                            <!-- Gunakan placeholder jika logo_url tidak ada -->
                            <img src="<?php echo htmlspecialchars($method['logo_url'] ?? 'https://placehold.co/40x40/cccccc/ffffff?text=Logo'); ?>" 
                                alt="<?php echo htmlspecialchars($method['nama'] ?? 'Logo'); ?> Logo"
                                onerror="this.onerror=null; this.src='https://placehold.co/40x40/cccccc/ffffff?text=Logo';">
                        </label>
                    <?php endforeach; ?>
                    
                    <!-- Tombol di-disable secara default, diaktifkan via JS -->
                    <button type="submit" id="btnFinalize" class="btn-finalize" disabled>
                        Konfirmasi Pembayaran <?= formatRupiah($total_harga); ?>
                    </button>
                </form>
            </div>

            <div class="sidebar">

    <h2 class="sidebar-title">Ringkasan Pesanan</h2>

    <div class="summary-wrapper">

        <div class="summary-row">
            <span class="summary-label">Hotel</span>
            <span class="summary-value">
                <?php echo htmlspecialchars($detail_hotel['nama_hotel'] ?? '-'); ?>
            </span>
        </div>

        <div class="summary-row">
            <span class="summary-label">Tipe Kamar</span>
            <span class="summary-value">
                <?php echo htmlspecialchars($detail_kamar['nama'] ?? '-'); ?>
                (<?php echo $detail_kamar['kapasitas'] ?? 0; ?> orang)
            </span>
        </div>

        <div class="summary-row">
            <span class="summary-label">Check-in</span>
            <span><?= $check_in ? date('d F Y', strtotime($check_in)) : '-'; ?></span>
        </div>

        <div class="summary-row">
            <span class="summary-label">Check-out</span>
            <span><?= $check_out ? date('d F Y', strtotime($check_out)) : '-'; ?></span>
        </div>

        <div class="summary-row">
            <span class="summary-label">Lama Menginap</span>
            <span><?= $lama_menginap; ?> Malam</span>
        </div>

        <div class="price-section">
            <!-- Asumsi harga per malam ada di $detail_kamar['harga'] -->
            <span class="summary-label">Harga Kamar (×<?= $lama_menginap; ?> malam)</span>
            <span class="summary-value">
                <?= formatRupiah($detail_kamar['harga'] ?? 0); ?>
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('paymentForm');
            const finalizeButton = document.getElementById('btnFinalize');
            const radioButtons = form.querySelectorAll('input[name="metode_pembayaran"]');

            // Fungsi untuk memeriksa apakah ada radio button yang dipilih
            function checkSelection() {
                let isChecked = false;
                radioButtons.forEach(radio => {
                    if (radio.checked) {
                        isChecked = true;
                    }
                });
                // Aktifkan tombol jika salah satu dipilih
                finalizeButton.disabled = !isChecked;
            }

            // Tambahkan event listener ke setiap radio button
            radioButtons.forEach(radio => {
                radio.addEventListener('change', checkSelection);
                // Tambahkan event listener juga pada label untuk klik yang lebih besar
                radio.closest('.payment-option').addEventListener('click', () => {
                    radio.checked = true;
                    checkSelection();
                });
            });

            // Panggil sekali saat load untuk menangani kasus refresh browser
            checkSelection();
        });
    </script>
</body>
</html>