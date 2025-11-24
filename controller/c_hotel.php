<?php
include_once '../model/m_hotel.php';
include_once '../model/m_tamu.php';

// Mulai session lebih awal
session_start();

// Inisialisasi model
$model = new HotelModel();
$tamu = new tamu();
$hotelModel = new HotelModel();

// Ambil aksi dengan aman (GET atau POST)
$aksi = $_REQUEST['aksi'] ?? '';


// Informasi login
$id_logged_in = isset($_SESSION['user_id']);
$user_role = $_SESSION['role'] ?? 'guest';

// Fungsi pembantu format Rupiah
function formatRupiah($number) {
    return 'Rp ' . number_format((float)$number, 0, ',', '.');
}

// --- LOGIKA UTAMA CONTROLLER ---
if ($aksi === 'home') {
    $keyword = $_GET['search'] ?? '';

    // Ambil semua hotel
    $data_hotel = $model->getHotels();

    // Filter hotel berdasarkan keyword jika ada
    if (!empty($keyword)) {
        $data_hotel = array_filter($data_hotel, function($hotel) use ($keyword) {
            return stripos($hotel['nama_hotel'], $keyword) !== false;
        });
    }
    $nama_user = $_SESSION['nama'] ?? 'Guest';

    include_once '../view/v_home.php';
    exit;
} elseif ($aksi === 'profile') {
    if (!$id_logged_in) {
        echo "<script>alert('Anda harus masuk untuk mengakses halaman ini.');window.location='../view/v_login.php'</script>";
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $user_data = $model->getUserById($user_id);
    $message = $_SESSION['profile_message'] ?? null;
    unset($_SESSION['profile_message']);

    if (!$user_data) {
        echo "<script>alert('Data pengguna tidak ditemukan.');window.location='c_hotel.php?aksi=home'</script>";
        exit;
    }

    include_once '../view/v_profile.php';
    exit;
} elseif ($aksi === 'update_profile_attempt') {
    if (!$id_logged_in) {
        echo "<script>alert('Anda harus masuk untuk mengakses halaman ini.');window.location='c_hotel.php?aksi=home'</script>";
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $nama = $_POST['nama_tamu'] ?? '';
    $email = $_POST['email'] ?? '';
    $no_hp = $_POST['no_hp'] ?? '';

    if ($model->updateUser($user_id, $nama, $email, $no_hp)) {
        $_SESSION['profile_message'] = [
            'type' => 'success',
            'text' => 'Profil berhasil diperbarui!'
        ];
    } else {
        $_SESSION['profile_message'] = [
            'type' => 'error',
            'text' => 'Gagal memperbarui profil.'
        ];
    }

    header("Location: c_hotel.php?aksi=profile");
    exit;
} elseif ($aksi === 'login_attempt') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $user = $model->verifyUser($email, $password);

    if ($user) {
        $_SESSION['user_id'] = $user['id_tamu'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nama'] = $user['nama'] ?? 'Tamu';
        $_SESSION['email'] = $user['email'];

        if ($user['role'] == 'admin') {
            header('Location: c_hotel.php?aksi=admin_dashboard');
        } else {
            header('Location: c_hotel.php?aksi=home');
        }
        exit;
    } else {
        $error_message = "Email atau password salah.";
        include_once '../view/v_login.php';
        exit;
    }
} elseif ($aksi === 'admin_dashboard') {
    if (!$id_logged_in || $user_role !== 'admin') {
        echo "<script>alert('Akses ditolak. Hanya Admin yang dapat mengakses halaman ini.');window.location='c_hotel.php?aksi=home'</script>";
        exit;
    }

    $data_tamu = $model->getAllUsers();
    $data_pemesanan = $model->getAllBookings();
    $judul = "Data Tamu dan Pemesanan";
    $tamuu = $tamu->tampil_data();
    $admin_message = $_SESSION['admin_message'] ?? null;
    unset($_SESSION['admin_message']);

    include_once '../view/v_tampildata_tamu.php';
    exit;
} elseif ($aksi === 'update_user_by_admin') {
    if (!$id_logged_in || $user_role !== 'admin') {
        echo "<script>alert('Akses ditolak. Hanya admin yang dapat mengubah data tamu.');window.location='c_hotel.php?aksi=home'</script>";
        exit;
    }

    $user_id = $_POST['id_tamu'] ?? null;
    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';
    $no_hp = $_POST['no_hp'] ?? '';

    if ($user_id && $model->updateUser($user_id, $nama, $email, $no_hp)) {
        $_SESSION['admin_message'] = [
            'type' => 'success',
            'text' => 'Data tamu berhasil diperbarui!'
        ];
    } else {
        $_SESSION['admin_message'] = [
            'type' => 'error',
            'text' => 'Gagal memperbarui data tamu.'
        ];
    }

    header("Location: c_hotel.php?aksi=admin_dashboard");
    exit;
} elseif ($aksi === 'detail_hotel') {
    $hotel_id = $_GET['id_hotel'] ?? null;

    if (!$hotel_id) {
        echo "<script>alert('Hotel tidak ditemukan.');window.location='c_hotel.php?aksi=home'</script>";
        exit;
    }

    $detail_hotel = $model->getHotelById($hotel_id);
    if (!$detail_hotel) {
        echo "<script>alert('Data hotel tidak ditemukan.');window.location='c_hotel.php?aksi=home'</script>";
        exit;
    }

    $tipe_kamar_raw = $model->getRoomTypesByHotel($hotel_id);

    // Format data kamar sesuai v_kamar_hotel.php
    $tipe_kamar = [];
    foreach ($tipe_kamar_raw as $kamar) {
        $tipe_kamar[] = [
            'id' => $kamar['id_tipe_kamar'],
            'nama' => $kamar['nama_tipe'],
            'kapasitas' => $kamar['kapasitas'],
            'harga' => (float)$kamar['harga_per_malam'],
            'fasilitas' => $kamar['deskripsi'] ?? 'Standar',
        ];
    }

    $is_logged_in = isset($_SESSION['user_id']);

    include_once '../view/v_kamar_hotel.php';
    exit;
}

// POST handler: pesan dari halaman pemilihan kamar (form mengirim ke booking_detail)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'pesan') {
    // Ambil data dari form
    $id_hotel = $_POST['id_hotel'] ?? null;
    $id_kamar = $_POST['id_kamar'] ?? null;
    $harga = (float)($_POST['harga'] ?? 0);
    $check_in = $_POST['check_in'] ?? date('Y-m-d');
    $check_out = $_POST['check_out'] ?? date('Y-m-d', strtotime('+1 day'));

    $tanggal1 = new DateTime($check_in);
    $tanggal2 = new DateTime($check_out);
    $lama_menginap = $tanggal1->diff($tanggal2)->days;
    if ($lama_menginap < 1) $lama_menginap = 1;

    $detail_hotel = $hotelModel->getHotelById($id_hotel);
    $detail_kamar = $hotelModel->getRoomTypeById($id_kamar);

    $user_id = $_SESSION['user_id'] ?? 2; // simulasi
    $user = $hotelModel->getUserById($user_id);

    $invoice_data = [
        'transaction_id' => rand(100000, 999999),
        'status' => 'Menunggu Pembayaran',
        'detail_hotel' => $detail_hotel,
        'detail_kamar' => $detail_kamar,
        'check_in' => $check_in,
        'check_out' => $check_out,
        'lama_menginap' => $lama_menginap,
        'total_harga' => $harga * $lama_menginap,
        'metode_pembayaran' => 'Belum Dipilih',
        'pemesan_nama' => $user['nama'] ?? '',
        'pemesan_email' => $user['email'] ?? '',
        'permintaan_khusus' => '',
        'tanggal_pesan' => date('Y-m-d H:i:s'),
    ];

    // Simpan sementara di session dan tampilkan halaman invoice atau konfirmasi
    $_SESSION['final_invoice_data'] = $invoice_data;
    include '../view/v_invoice.php';
    exit;
}

// booking_detail: tampilkan halaman konfirmasi pemesanan
if ($aksi === 'booking_detail') {
    // Ambil data dari form POST
    $id_hotel   = $_POST['id_hotel'] ?? null;
    $id_kamar   = $_POST['id_kamar'] ?? null;
    $harga      = (float)($_POST['harga'] ?? 0);
    $check_in   = $_POST['check_in'] ?? date('Y-m-d');
    $check_out  = $_POST['check_out'] ?? date('Y-m-d', strtotime('+1 day'));

    if (!$id_hotel || !$id_kamar) {
        echo "Data hotel atau kamar tidak ditemukan!";
        exit;
    }

    $detail_hotel = $hotelModel->getHotelById($id_hotel);
    $detail_kamar = $hotelModel->getRoomById($id_kamar);

    if (!$detail_hotel || !$detail_kamar) {
        echo "Data hotel/kamar tidak valid!";
        exit;
    }

    $date1 = new DateTime($check_in);
    $date2 = new DateTime($check_out);
    $lama_menginap = $date2->diff($date1)->days;
    if ($lama_menginap < 1) $lama_menginap = 1;

    $total_harga = $lama_menginap * $detail_kamar['harga'];

    // Tampilkan halaman konfirmasi pemesanan
    include '../view/v_konfirmasi_pesanan.php';
    exit;
}

// Proses final booking (form di v_konfirmasi_pesanan mengarah kemari)
if ($aksi === 'process_booking') {
    // Validasi CSRF token jika ditambahkan (opsional)
    $pemesan_nama = trim($_POST['pemesan_nama'] ?? '');
    $pemesan_email = trim($_POST['pemesan_email'] ?? '');
    $pemesan_hp = trim($_POST['pemesan_hp'] ?? '');
    $permintaan_khusus = trim($_POST['permintaan_khusus'] ?? '');
    $id_hotel = $_POST['id_hotel'] ?? null;
    $id_kamar = $_POST['id_kamar'] ?? null;
    $check_in = $_POST['check_in'] ?? date('Y-m-d');
    $check_out = $_POST['check_out'] ?? date('Y-m-d', strtotime('+1 day'));
    $harga_per_malam = (float)($_POST['harga_per_malam'] ?? 0);
    $total_harga = (float)($_POST['total_harga'] ?? 0);

    // Pastikan hitung ulang harga di server (jangan percaya hidden input client)
    $detail_kamar = $hotelModel->getRoomById($id_kamar);
    $date1 = new DateTime($check_in);
    $date2 = new DateTime($check_out);
    $lama_menginap = $date2->diff($date1)->days;
    if ($lama_menginap < 1) $lama_menginap = 1;
    $recalc_total = $lama_menginap * ($detail_kamar['harga'] ?? 0);

    // Gunakan nilai recalc_total sebagai total final
    $booking_details = [
        'id_hotel' => $id_hotel,
        'id_tipe_kamar' => $id_kamar,
        'tanggal_check_in' => $check_in,
        'tanggal_check_out' => $check_out,
        'jumlah_kamar' => 1,
        'total_harga' => $recalc_total,
        'pemesan_nama' => $pemesan_nama,
        'pemesan_email' => $pemesan_email,
        'pemesan_hp' => $pemesan_hp,
        'permintaan_khusus' => $permintaan_khusus,
    ];

    $user_id = $_SESSION['user_id'] ?? 2; // fallback
    $transaction_id = $hotelModel->createBooking($user_id, $booking_details);

    // Simpan invoice di session untuk tampilan invoice
    $_SESSION['final_invoice_data'] = [
        'transaction_id' => $transaction_id,
        'detail_hotel' => $hotelModel->getHotelById($id_hotel),
        'detail_kamar' => $detail_kamar,
        'check_in' => $check_in,
        'check_out' => $check_out,
        'lama_menginap' => $lama_menginap,
        'total_harga' => $recalc_total,
        'pemesan_nama' => $pemesan_nama,
        'pemesan_email' => $pemesan_email,
        'tanggal_pesan' => date('Y-m-d H:i:s'),
    ];

    header("Location: c_hotel.php?aksi=invoice&tx=$transaction_id");
    exit;
}

// Tampilkan invoice berdasarkan tx id (opsional)
if ($aksi === 'invoice') {
    $tx = $_GET['tx'] ?? null;
    // Jika ada tx, ambil dari bookings (model simulasi)
    $invoice = $_SESSION['final_invoice_data'] ?? null;
    include_once '../view/v_invoice.php';
    exit;
}

if ($aksi == "pembayaran") {

    // 1. Pengecekan data POST yang diperlukan
    // Jika ada data yang hilang, tampilkan pesan error dan hentikan eksekusi.
    if (!isset($_POST['id_hotel']) || !isset($_POST['id_kamar']) || !isset($_POST['check_in']) || !isset($_POST['check_out']) || !isset($_POST['total_harga'])) {
        echo "Data pemesanan tidak lengkap. Mohon kembali ke langkah sebelumnya.";
        exit;
    }

    $id_hotel   = $_POST['id_hotel'] ?? null;
    $id_kamar   = $_POST['id_kamar'] ?? null;
    $harga      = (float)($_POST['harga'] ?? 0);
    $check_in   = $_POST['check_in'] ?? date('Y-m-d');
    $check_out  = $_POST['check_out'] ?? date('Y-m-d', strtotime('+1 day'));

    if (!$id_hotel || !$id_kamar) {
        echo "Data hotel atau kamar tidak ditemukan!";
        exit;
    }

    $detail_hotel = $hotelModel->getHotelById($id_hotel);
    $detail_kamar = $hotelModel->getRoomById($id_kamar);

    if (!$detail_hotel || !$detail_kamar) {
        echo "Data hotel/kamar tidak valid!";
        exit;
    }

    $date1 = new DateTime($check_in);
    $date2 = new DateTime($check_out);
    $lama_menginap = $date2->diff($date1)->days;
    if ($lama_menginap < 1) $lama_menginap = 1;

    $total_harga = $lama_menginap * $detail_kamar['harga'];

    // 5. Opsi metode pembayaran
    // Diubah menjadi Array of Arrays agar sesuai dengan bagaimana $metode_pembayaran diolah di view (ada 'nama' dan 'logo_url')
    $metode_pembayaran = [
        ['nama' => 'Transfer Bank (BCA)', 'logo_url' => 'https://placehold.co/40x40/0077b6/ffffff?text=BCA'],
        ['nama' => 'Dana Wallet', 'logo_url' => 'https://placehold.co/40x40/1DA1F2/ffffff?text=DANA'],
        ['nama' => 'OVO Wallet', 'logo_url' => 'https://placehold.co/40x40/9010E0/ffffff?text=OVO'],
        ['nama' => 'GoPay / QRIS', 'logo_url' => 'https://placehold.co/40x40/07AA3C/ffffff?text=GPY']
    ];

    // 6. Muat View Pembayaran
    include "../view/v_pembayaran.php";
    exit;
}
// Kode di bawah ini adalah tempat aksi-aksi controller lainnya
    

// Logout
if ($aksi === 'logout') {
    session_destroy();
    header('Location: c_hotel.php?aksi=home');
    exit;
}

// Default fallback
header('Location: c_hotel.php?aksi=home');
exit;
?>
