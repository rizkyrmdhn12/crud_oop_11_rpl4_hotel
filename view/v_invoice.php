<?php 
// FILE: view/v_invoice.php
// Variabel: $invoice_data (berisi semua detail transaksi)

// Penamaan variabel disesuaikan dengan isi $invoice_data
$data = $invoice_data; 
$lama_menginap = $data['lama_menginap'];
$total_harga = $data['total_harga'];
$hotel = $data['detail_hotel'];
$kamar = $data['detail_kamar'];

// Fungsi format Rupiah (diambil dari controller, tapi diulang di sini untuk kemudahan testing)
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
    <title>Invoice Transaksi - #<?php echo htmlspecialchars($data['transaction_id']); ?></title>
    <style>
        /* --- INTERNAL CSS --- */
        :root {
            --color-primary: #3b82f6;
            --color-success: #22c55e;
            --color-danger: #ef4444;
            --color-bg: #f3f4f6;
            --color-text-dark: #1f2937;
            --color-accent: #22c55e;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--color-bg);
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .invoice-card {
            background-color: white;
            padding: 2.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .header-invoice {
            border-bottom: 2px solid var(--color-primary);
            padding-bottom: 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .status-badge {
            background-color: #fef3c7; /* Kuning Pudar */
            color: #b45309; /* Cokelat Tua */
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-weight: 700;
            font-size: 0.875rem;
        }
        
        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-top: 2rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 0.5rem;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px dashed #e5e7eb;
            font-size: 1rem;
        }
        
        .detail-row span:first-child {
            color: #4b5563;
        }
        .detail-row span:last-child {
            font-weight: 600;
            color: var(--color-text-dark);
        }

        .total-box {
            background-color: #eff6ff;
            border: 2px solid var(--color-primary);
            padding: 1.5rem;
            border-radius: 0.5rem;
            margin-top: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .btn-home {
            background-color: var(--color-accent);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            margin-top: 2rem;
            transition: background-color 0.2s;
        }
        
        .btn-home:hover {
            background-color: #15803d;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="invoice-card">
            
            <div class="header-invoice">
                <div>
                    <h1 style="font-size: 2.25rem; font-weight: 800; color: var(--color-primary); margin: 0;">INVOICE</h1>
                    <p style="font-size: 1rem; color: #6b7280; margin-top: 0.25rem;">Nomor Transaksi: #<?php echo htmlspecialchars($data['transaction_id']); ?></p>
                </div>
                <div class="status-badge">
                    <?php echo htmlspecialchars($data['status']); ?>
                </div>
            </div>

            <h2 class="section-title">Detail Pemesanan</h2>
            
            <div class="detail-row" style="background-color: #f9fafb; font-weight: 700;">
                <span>Hotel</span>
                <span style="color: var(--color-primary);"><?php echo htmlspecialchars($hotel['nama_hotel']); ?></span>
            </div>
            <div class="detail-row">
                <span>Tipe Kamar</span>
                <span><?php echo htmlspecialchars($kamar['nama_tipe']); ?></span>
            </div>
            <div class="detail-row">
                <span>Check-in</span>
                <span><?php echo date('d F Y', strtotime($data['check_in'])); ?></span>
            </div>
            <div class="detail-row">
                <span>Check-out</span>
                <span><?php echo date('d F Y', strtotime($data['check_out'])); ?></span>
            </div>
            <div class="detail-row">
                <span>Lama Menginap</span>
                <span><?php echo $lama_menginap; ?> Malam</span>
            </div>
            <div class="detail-row">
                <span>Metode Pembayaran</span>
                <span><?php echo htmlspecialchars($data['metode_pembayaran']); ?></span>
            </div>

            <h2 class="section-title">Data Tamu</h2>
            
            <div class="detail-row">
                <span>Nama Pemesan</span>
                <span><?php echo htmlspecialchars($data['pemesan_nama']); ?></span>
            </div>
            <div class="detail-row">
                <span>Email Kontak</span>
                <span><?php echo htmlspecialchars($data['pemesan_email']); ?></span>
            </div>
            <div class="detail-row">
                <span>Permintaan Khusus</span>
                <span><?php echo htmlspecialchars($data['permintaan_khusus'] ?: '-'); ?></span>
            </div>

            <h2 class="section-title">Rincian Pembayaran</h2>

            <div class="detail-row">
                <span>Harga Kamar per Malam</span>
                <span><?php echo formatRupiah($kamar['harga_per_malam']); ?></span>
            </div>
            <div class="detail-row">
                <span>Subtotal (x<?php echo $lama_menginap; ?> Malam)</span>
                <span><?php echo formatRupiah($total_harga); ?></span>
            </div>
            
            <div class="total-box">
                <span style="font-size: 1.5rem; font-weight: 800; color: var(--color-primary);">TOTAL TAGIHAN</span>
                <span style="font-size: 2rem; font-weight: 800; color: var(--color-danger);"><?php echo formatRupiah($total_harga); ?></span>
            </div>
            
            <p style="font-size: 0.875rem; color: #6b7280; margin-top: 1.5rem; text-align: center;">
                Pemesanan dibuat pada: <?php echo date('d F Y, H:i:s', strtotime($data['tanggal_pesan'])); ?>
            </p>
            
            <div style="text-align: center;">
                <a href="c_hotel.php?aksi=home" class="btn-home">Kembali ke Beranda</a>
            </div>

        </div>
    </div>
</body>
</html>