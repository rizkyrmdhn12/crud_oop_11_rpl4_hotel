<?php

include_once 'm_koneksi.php';

class HotelModel {
    private $hotels;
    private $room_types;
    private $users;
    private $bookings;
    private $payment_methods;

    public function __construct() {
        $this->users = [
            1 => [
                'id_tamu' => 1, 
                'nama' => 'Rizky Ramadhan', 
                'email' => 'ikyy@hotelapp.com', 
                'password' => 'password123', 
                'no_telepon' => '081234567001', 
                'role' => 'admin'
            ],
            2 => [
                'id_tamu' => 2, 
                'nama' => 'Budi Santoso', 
                'email' => 'budi.s@mail.com', 
                'password' => 'password123', 
                'no_telepon' => '081234567002', 
                'role' => 'tamu'
            ],
            3 => [
                'id_tamu' => 3, 
                'nama' => 'Citra Dewi', 
                'email' => 'citra.d@mail.com', 
                'password' => 'password123', 
                'no_telepon' => '081234567003', 
                'role' => 'tamu'
            ],
            4 => [
                'id_tamu' => 4, 
                'nama' => 'Dian Permata', 
                'email' => 'dian.p@mail.com', 
                'password' => 'password123', 
                'no_telepon' => '081234567004', 
                'role' => 'tamu'
            ],
            5 => [
                'id_tamu' => 5, 
                'nama' => 'Eko Prasetyo', 
                'email' => 'eko.p@mail.com', 
                'password' => 'password123', 
                'no_telepon' => '081234567005', 
                'role' => 'tamu'
            ],
            6 => [
                'id_tamu' => 6, 
                'nama' => 'Fani Aulia', 
                'email' => 'fani.a@mail.com', 
                'password' => 'password123', 
                'no_telepon' => '081234567006', 
                'role' => 'tamu'
            ],
            7 => [
                'id_tamu' => 7, 
                'nama' => 'Gatot Subroto', 
                'email' => 'gatot.s@mail.com', 
                'password' => 'password123', 
                'no_telepon' => '081234567007', 
                'role' => 'tamu'
            ],
            8 => [
                'id_tamu' => 8, 
                'nama' => 'Hera Lestari', 
                'email' => 'hera.l@mail.com', 
                'password' => 'password123', 
                'no_telepon' => '081234567008', 
                'role' => 'tamu'
            ],
            9 => [
                'id_tamu' => 9, 
                'nama' => 'Irfan Hakim', 
                'email' => 'irfan.h@mail.com', 
                'password' => 'password123', 
                'no_telepon' => '081234567009', 
                'role' => 'tamu'
            ],
            10 => [
                'id_tamu' => 10, 
                'nama' => 'Joko Susilo', 
                'email' => 'joko.s@mail.com', 
                'password' => 'password123', 
                'no_telepon' => '081234567010', 
                'role' => 'tamu'
            ]
        ];

        $this->hotels = [
            1 => ['id_hotel' => 1, 'nama_hotel' => 'Grand Hyatt Jakarta', 'alamat' => 'Jl. M.H. Thamrin Kav. 28-30', 'kota' => 'Jakarta', 'bintang' => 5, 'deskripsi' => 'Hotel mewah di pusat kota dengan pemandangan Bundaran HI.'],
            2 => ['id_hotel' => 2, 'nama_hotel' => 'The Trans Luxury Hotel', 'alamat' => 'Jl. Gatot Subroto No. 289', 'kota' => 'Bandung', 'bintang' => 5, 'deskripsi' => 'Hotel terintegrasi dengan Trans Studio Bandung dan mall.'],
            3 => ['id_hotel' => 3, 'nama_hotel' => 'Ayana Midplaza Jakarta', 'alamat' => 'Jl. Jenderal Sudirman Kav. 10-11', 'kota' => 'Jakarta', 'bintang' => 5, 'deskripsi' => 'Hotel bisnis dan liburan dengan fasilitas premium.'],
            4 => ['id_hotel' => 4, 'nama_hotel' => 'Harris Hotel & Conventions', 'alamat' => 'Jl. Raya Kuta No. 10', 'kota' => 'Denpasar', 'bintang' => 4, 'deskripsi' => 'Hotel keluarga yang nyaman dekat pusat perbelanjaan.'],
            5 => ['id_hotel' => 5, 'nama_hotel' => 'Artotel Yogyakarta', 'alamat' => 'Jl. Kaliurang Km. 5.6 No. 14', 'kota' => 'Yogyakarta', 'bintang' => 3, 'deskripsi' => 'Hotel butik dengan desain artistik dan modern.'],
            6 => ['id_hotel' => 6, 'nama_hotel' => 'Novotel Surabaya', 'alamat' => 'Jl. Ngagel No. 173-175', 'kota' => 'Surabaya', 'bintang' => 4, 'deskripsi' => 'Hotel dengan lokasi strategis untuk bisnis di Surabaya.'],
            7 => ['id_hotel' => 7, 'nama_hotel' => 'Four Points by Sheraton', 'alamat' => 'Jl. Raya Seminyak', 'kota' => 'Denpasar', 'bintang' => 4, 'deskripsi' => 'Akses mudah ke pantai dan pusat Seminyak.'],
            8 => ['id_hotel' => 8, 'nama_hotel' => 'Hotel Santika Premiere Bintaro', 'alamat' => 'Jl. Bintaro Raya Utama Sektor 7', 'kota' => 'Tangerang Selatan', 'bintang' => 4, 'deskripsi' => 'Pilihan populer untuk akomodasi di area Bintaro.'],
            9 => ['id_hotel' => 9, 'nama_hotel' => 'Aston Bogor Hotel & Resort', 'alamat' => 'Jl. Dreded Pahlawan', 'kota' => 'Bogor', 'bintang' => 4, 'deskripsi' => 'Resort dengan suasana sejuk dan fasilitas kolam renang besar.'],
            10 => ['id_hotel' => 10, 'nama_hotel' => 'Mandarin Oriental, Jakarta', 'alamat' => 'Jl. M.H. Thamrin', 'kota' => 'Jakarta', 'bintang' => 5, 'deskripsi' => 'Pelayanan kelas dunia dan kuliner mewah.'],
            11 => ['id_hotel' => 11, 'nama_hotel' => 'The Plaza Hotel Jakarta', 'alamat' => 'Jl. Jenderal Sudirman Kav. 1-2', 'kota' => 'Jakarta', 'bintang' => 5, 'deskripsi' => 'Hotel ikonik dengan layanan kelas dunia di jantung kawasan bisnis.'],
            12 => ['id_hotel' => 12, 'nama_hotel' => 'Ritz-Carlton Jakarta, Mega Kuningan', 'alamat' => 'Jl. DR. Ide Anak Agung Gde Agung No.E.4.3 No.1', 'kota' => 'Jakarta', 'bintang' => 5, 'deskripsi' => 'Kemewahan dan ketenangan di kawasan Kuningan, dekat pusat perbelanjaan.'],
            13 => ['id_hotel' => 13, 'nama_hotel' => 'Fairmont Jakarta', 'alamat' => 'Jl. Asia Afrika No.8', 'kota' => 'Jakarta', 'bintang' => 5, 'deskripsi' => 'Pemandangan kota yang menakjubkan dan akses langsung ke pusat perbelanjaan.'],
            14 => ['id_hotel' => 14, 'nama_hotel' => 'Pullman Jakarta Central Park', 'alamat' => 'Jl. Letjen S. Parman Kav. 28', 'kota' => 'Jakarta', 'bintang' => 4, 'deskripsi' => 'Desain modern, cocok untuk bisnis dan liburan, terhubung dengan mal.'],
            15 => ['id_hotel' => 15, 'nama_hotel' => 'Novotel Jakarta Mangga Dua Square', 'alamat' => 'Jl. Gunung Sahari Raya No.1', 'kota' => 'Jakarta', 'bintang' => 4, 'deskripsi' => 'Pilihan yang solid dengan akses mudah ke area hiburan dan perdagangan.'],
            16 => ['id_hotel' => 16, 'nama_hotel' => 'Hotel Mulia Senayan, Jakarta', 'alamat' => 'Jl. Asia Afrika Senayan', 'kota' => 'Jakarta', 'bintang' => 5, 'deskripsi' => 'Hotel mewah dengan berbagai restoran gourmet dan fasilitas olahraga lengkap.'],
            17 => ['id_hotel' => 17, 'nama_hotel' => 'Aryaduta Menteng', 'alamat' => 'Jl. Prajurit KKO Usman Dan Harun No.44-48', 'kota' => 'Jakarta', 'bintang' => 4, 'deskripsi' => 'Pelayanan terbaik dengan nuansa klasik dan kolam renang besar.'],
            18 => ['id_hotel' => 18, 'nama_hotel' => 'Swiss-Belhotel Airport Jakarta', 'alamat' => 'Jl. Husein Sastranegara No.9', 'kota' => 'Jakarta', 'bintang' => 3, 'deskripsi' => 'Hotel nyaman dekat bandara, cocok untuk transit atau penerbangan pagi.'],
            19 => ['id_hotel' => 19, 'nama_hotel' => 'The Alana Hotel & Conference Center Sentul', 'alamat' => 'Jl. Ir. H. Juanda No. 76', 'kota' => 'Bogor', 'bintang' => 4, 'deskripsi' => 'Hotel konferensi modern di area Sentul, udara segar dan pemandangan pegunungan.'],
            20 => ['id_hotel' => 20, 'nama_hotel' => 'Aston Bogor Hotel & Resort', 'alamat' => 'Jl. Dreded Pahlawan No. 123', 'kota' => 'Bogor', 'bintang' => 4, 'deskripsi' => 'Resor keluarga dengan fasilitas rekreasi air dan taman bermain.'],
            21 => ['id_hotel' => 21, 'nama_hotel' => 'Padma Hotel Bandung', 'alamat' => 'Jl. Ranca Bentang 59-61 Ciumbuleuit', 'kota' => 'Bandung', 'bintang' => 5, 'deskripsi' => 'Resor bintang lima di perbukitan Bandung dengan pemandangan indah.'],
            22 => ['id_hotel' => 22, 'nama_hotel' => 'GH Universal Hotel Bandung', 'alamat' => 'Jl. Setiabudhi No. 376', 'kota' => 'Bandung', 'bintang' => 4, 'deskripsi' => 'Hotel bertema kastil Eropa, unik dan populer untuk spot foto.'],
            23 => ['id_hotel' => 23, 'nama_hotel' => 'HARRIS Hotel & Conventions Festival Citylink', 'alamat' => 'Jl. Peta No. 241', 'kota' => 'Bandung', 'bintang' => 4, 'deskripsi' => 'Hotel cerah dan modern, terhubung langsung dengan mall Festival Citylink.'],
            24 => ['id_hotel' => 24, 'nama_hotel' => 'Grand Royal Panghegar', 'alamat' => 'Jl. Merdeka No. 2', 'kota' => 'Bandung', 'bintang' => 3, 'deskripsi' => 'Hotel bersejarah di pusat kota Bandung, dekat alun-alun.'],
            25 => ['id_hotel' => 25, 'nama_hotel' => 'Crowne Plaza Bandung', 'alamat' => 'Jl. Lembong No.19', 'kota' => 'Bandung', 'bintang' => 5, 'deskripsi' => 'Kemewahan di tengah kota, dekat Braga dan kawasan wisata belanja.'],
            26 => ['id_hotel' => 26, 'nama_hotel' => 'The Trans Luxury Hotel Bandung', 'alamat' => 'Jl. Gatot Subroto No. 289', 'kota' => 'Bandung', 'bintang' => 5, 'deskripsi' => 'Hotel paling mewah di Bandung, terhubung dengan Trans Studio Mall dan Theme Park.'],
            27 => ['id_hotel' => 27, 'nama_hotel' => 'InterContinental Bandung Dago Pakar', 'alamat' => 'Jl. Resor Dago Pakar Raya 2B', 'kota' => 'Bandung', 'bintang' => 5, 'deskripsi' => 'Pemandangan spektakuler dari ketinggian Dago, pelayanan prima.'],
            28 => ['id_hotel' => 28, 'nama_hotel' => 'Best Western Premier La Grande', 'alamat' => 'Jl. Merdeka No.25-29', 'kota' => 'Bandung', 'bintang' => 4, 'deskripsi' => 'Lokasi strategis di pusat keramaian, modern dan nyaman.'],
            29 => ['id_hotel' => 29, 'nama_hotel' => 'Hotel Santika Premiere Bintaro', 'alamat' => 'Jl. Prof. Dr. Satrio No. C-4', 'kota' => 'Tangerang', 'bintang' => 4, 'deskripsi' => 'Pilihan populer di area Bintaro dengan fasilitas rapat lengkap.'],
            30 => ['id_hotel' => 30, 'nama_hotel' => 'Atria Hotel Gading Serpong', 'alamat' => 'Jl. Boulevard Raya Gading Serpong', 'kota' => 'Tangerang', 'bintang' => 4, 'deskripsi' => 'Hotel bisnis di pusat Gading Serpong, dekat pusat kuliner.']
        ];

        $this->room_types = [
            // --- Hotel ID 1 (Grand Hyatt Jakarta, 5 Bintang) ---
            1 => ['id_tipe_kamar' => 1, 'id_hotel' => 1, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2500000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Grand Hyatt Jakarta'],
            2 => ['id_tipe_kamar' => 2, 'id_hotel' => 1, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '5000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Grand Hyatt Jakarta'],
            3 => ['id_tipe_kamar' => 3, 'id_hotel' => 1, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '7500000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Grand Hyatt Jakarta'],
            4 => ['id_tipe_kamar' => 4, 'id_hotel' => 1, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '10000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Grand Hyatt Jakarta'],
            5 => ['id_tipe_kamar' => 5, 'id_hotel' => 1, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '12500000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Grand Hyatt Jakarta'],
        
            // --- Hotel ID 2 (The Trans Luxury Hotel, 5 Bintang) ---
            6 => ['id_tipe_kamar' => 6, 'id_hotel' => 2, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2500000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di The Trans Luxury Hotel'],
            7 => ['id_tipe_kamar' => 7, 'id_hotel' => 2, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '5000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di The Trans Luxury Hotel'],
            8 => ['id_tipe_kamar' => 8, 'id_hotel' => 2, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '7500000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di The Trans Luxury Hotel'],
            9 => ['id_tipe_kamar' => 9, 'id_hotel' => 2, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '10000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di The Trans Luxury Hotel'],
            10 => ['id_tipe_kamar' => 10, 'id_hotel' => 2, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '12500000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di The Trans Luxury Hotel'],
        
            // --- Hotel ID 3 (Ayana Midplaza Jakarta, 5 Bintang) ---
            11 => ['id_tipe_kamar' => 11, 'id_hotel' => 3, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2500000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Ayana Midplaza Jakarta'],
            12 => ['id_tipe_kamar' => 12, 'id_hotel' => 3, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '5000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Ayana Midplaza Jakarta'],
            13 => ['id_tipe_kamar' => 13, 'id_hotel' => 3, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '7500000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Ayana Midplaza Jakarta'],
            14 => ['id_tipe_kamar' => 14, 'id_hotel' => 3, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '10000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Ayana Midplaza Jakarta'],
            15 => ['id_tipe_kamar' => 15, 'id_hotel' => 3, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '12500000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Ayana Midplaza Jakarta'],
        
            // --- Hotel ID 4 (Harris Hotel & Conventions, 4 Bintang) ---
            16 => ['id_tipe_kamar' => 16, 'id_hotel' => 4, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Harris Hotel & Conventions'],
            17 => ['id_tipe_kamar' => 17, 'id_hotel' => 4, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '4000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Harris Hotel & Conventions'],
            18 => ['id_tipe_kamar' => 18, 'id_hotel' => 4, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '6000000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Harris Hotel & Conventions'],
            19 => ['id_tipe_kamar' => 19, 'id_hotel' => 4, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '8000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Harris Hotel & Conventions'],
            20 => ['id_tipe_kamar' => 20, 'id_hotel' => 4, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '10000000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Harris Hotel & Conventions'],
        
            // --- Hotel ID 5 (Artotel Yogyakarta, 3 Bintang) ---
            21 => ['id_tipe_kamar' => 21, 'id_hotel' => 5, 'nama_tipe' => 'Standard', 'harga_per_malam' => '1500000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Artotel Yogyakarta'],
            22 => ['id_tipe_kamar' => 22, 'id_hotel' => 5, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '3000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Artotel Yogyakarta'],
            23 => ['id_tipe_kamar' => 23, 'id_hotel' => 5, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '4500000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Artotel Yogyakarta'],
            24 => ['id_tipe_kamar' => 24, 'id_hotel' => 5, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '6000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Artotel Yogyakarta'],
            25 => ['id_tipe_kamar' => 25, 'id_hotel' => 5, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '7500000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Artotel Yogyakarta'],
        
            // --- Hotel ID 6 (Novotel Surabaya, 4 Bintang) ---
            26 => ['id_tipe_kamar' => 26, 'id_hotel' => 6, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Novotel Surabaya'],
            27 => ['id_tipe_kamar' => 27, 'id_hotel' => 6, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '4000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Novotel Surabaya'],
            28 => ['id_tipe_kamar' => 28, 'id_hotel' => 6, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '6000000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Novotel Surabaya'],
            29 => ['id_tipe_kamar' => 29, 'id_hotel' => 6, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '8000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Novotel Surabaya'],
            30 => ['id_tipe_kamar' => 30, 'id_hotel' => 6, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '10000000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Novotel Surabaya'],
        
            // --- Hotel ID 7 (Four Points by Sheraton, 4 Bintang) ---
            31 => ['id_tipe_kamar' => 31, 'id_hotel' => 7, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Four Points by Sheraton'],
            32 => ['id_tipe_kamar' => 32, 'id_hotel' => 7, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '4000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Four Points by Sheraton'],
            33 => ['id_tipe_kamar' => 33, 'id_hotel' => 7, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '6000000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Four Points by Sheraton'],
            34 => ['id_tipe_kamar' => 34, 'id_hotel' => 7, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '8000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Four Points by Sheraton'],
            35 => ['id_tipe_kamar' => 35, 'id_hotel' => 7, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '10000000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Four Points by Sheraton'],
        
            // --- Hotel ID 8 (Hotel Santika Premiere Bintaro, 4 Bintang) ---
            36 => ['id_tipe_kamar' => 36, 'id_hotel' => 8, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Hotel Santika Premiere Bintaro'],
            37 => ['id_tipe_kamar' => 37, 'id_hotel' => 8, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '4000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Hotel Santika Premiere Bintaro'],
            38 => ['id_tipe_kamar' => 38, 'id_hotel' => 8, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '6000000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Hotel Santika Premiere Bintaro'],
            39 => ['id_tipe_kamar' => 39, 'id_hotel' => 8, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '8000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Hotel Santika Premiere Bintaro'],
            40 => ['id_tipe_kamar' => 40, 'id_hotel' => 8, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '10000000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Hotel Santika Premiere Bintaro'],
        
            // --- Hotel ID 9 (Aston Bogor Hotel & Resort, 4 Bintang) ---
            41 => ['id_tipe_kamar' => 41, 'id_hotel' => 9, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Aston Bogor Hotel & Resort'],
            42 => ['id_tipe_kamar' => 42, 'id_hotel' => 9, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '4000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Aston Bogor Hotel & Resort'],
            43 => ['id_tipe_kamar' => 43, 'id_hotel' => 9, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '6000000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Aston Bogor Hotel & Resort'],
            44 => ['id_tipe_kamar' => 44, 'id_hotel' => 9, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '8000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Aston Bogor Hotel & Resort'],
            45 => ['id_tipe_kamar' => 45, 'id_hotel' => 9, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '10000000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Aston Bogor Hotel & Resort'],
        
            // --- Hotel ID 10 (Mandarin Oriental, Jakarta, 5 Bintang) ---
            46 => ['id_tipe_kamar' => 46, 'id_hotel' => 10, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2500000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Mandarin Oriental, Jakarta'],
            47 => ['id_tipe_kamar' => 47, 'id_hotel' => 10, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '5000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Mandarin Oriental, Jakarta'],
            48 => ['id_tipe_kamar' => 48, 'id_hotel' => 10, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '7500000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Mandarin Oriental, Jakarta'],
            49 => ['id_tipe_kamar' => 49, 'id_hotel' => 10, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '10000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Mandarin Oriental, Jakarta'],
            50 => ['id_tipe_kamar' => 50, 'id_hotel' => 10, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '12500000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Mandarin Oriental, Jakarta'],
        
            // --- Hotel ID 11 (The Plaza Hotel Jakarta, 5 Bintang) ---
            51 => ['id_tipe_kamar' => 51, 'id_hotel' => 11, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2500000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di The Plaza Hotel Jakarta'],
            52 => ['id_tipe_kamar' => 52, 'id_hotel' => 11, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '5000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di The Plaza Hotel Jakarta'],
            53 => ['id_tipe_kamar' => 53, 'id_hotel' => 11, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '7500000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di The Plaza Hotel Jakarta'],
            54 => ['id_tipe_kamar' => 54, 'id_hotel' => 11, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '10000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di The Plaza Hotel Jakarta'],
            55 => ['id_tipe_kamar' => 55, 'id_hotel' => 11, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '12500000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di The Plaza Hotel Jakarta'],
        
            // --- Hotel ID 12 (Ritz-Carlton Jakarta, Mega Kuningan, 5 Bintang) ---
            56 => ['id_tipe_kamar' => 56, 'id_hotel' => 12, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2500000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Ritz-Carlton Jakarta, Mega Kuningan'],
            57 => ['id_tipe_kamar' => 57, 'id_hotel' => 12, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '5000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Ritz-Carlton Jakarta, Mega Kuningan'],
            58 => ['id_tipe_kamar' => 58, 'id_hotel' => 12, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '7500000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Ritz-Carlton Jakarta, Mega Kuningan'],
            59 => ['id_tipe_kamar' => 59, 'id_hotel' => 12, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '10000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Ritz-Carlton Jakarta, Mega Kuningan'],
            60 => ['id_tipe_kamar' => 60, 'id_hotel' => 12, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '12500000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Ritz-Carlton Jakarta, Mega Kuningan'],
        
            // --- Hotel ID 13 (Fairmont Jakarta, 5 Bintang) ---
            61 => ['id_tipe_kamar' => 61, 'id_hotel' => 13, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2500000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Fairmont Jakarta'],
            62 => ['id_tipe_kamar' => 62, 'id_hotel' => 13, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '5000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Fairmont Jakarta'],
            63 => ['id_tipe_kamar' => 63, 'id_hotel' => 13, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '7500000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Fairmont Jakarta'],
            64 => ['id_tipe_kamar' => 64, 'id_hotel' => 13, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '10000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Fairmont Jakarta'],
            65 => ['id_tipe_kamar' => 65, 'id_hotel' => 13, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '12500000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Fairmont Jakarta'],
        
            // --- Hotel ID 14 (Pullman Jakarta Central Park, 4 Bintang) ---
            66 => ['id_tipe_kamar' => 66, 'id_hotel' => 14, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Pullman Jakarta Central Park'],
            67 => ['id_tipe_kamar' => 67, 'id_hotel' => 14, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '4000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Pullman Jakarta Central Park'],
            68 => ['id_tipe_kamar' => 68, 'id_hotel' => 14, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '6000000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Pullman Jakarta Central Park'],
            69 => ['id_tipe_kamar' => 69, 'id_hotel' => 14, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '8000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Pullman Jakarta Central Park'],
            70 => ['id_tipe_kamar' => 70, 'id_hotel' => 14, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '10000000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Pullman Jakarta Central Park'],
        
            // --- Hotel ID 15 (Novotel Jakarta Mangga Dua Square, 4 Bintang) ---
            71 => ['id_tipe_kamar' => 71, 'id_hotel' => 15, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Novotel Jakarta Mangga Dua Square'],
            72 => ['id_tipe_kamar' => 72, 'id_hotel' => 15, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '4000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Novotel Jakarta Mangga Dua Square'],
            73 => ['id_tipe_kamar' => 73, 'id_hotel' => 15, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '6000000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Novotel Jakarta Mangga Dua Square'],
            74 => ['id_tipe_kamar' => 74, 'id_hotel' => 15, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '8000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Novotel Jakarta Mangga Dua Square'],
            75 => ['id_tipe_kamar' => 75, 'id_hotel' => 15, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '10000000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Novotel Jakarta Mangga Dua Square'],
        
            // --- Hotel ID 16 (Hotel Mulia Senayan, Jakarta, 5 Bintang) ---
            76 => ['id_tipe_kamar' => 76, 'id_hotel' => 16, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2500000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Hotel Mulia Senayan, Jakarta'],
            77 => ['id_tipe_kamar' => 77, 'id_hotel' => 16, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '5000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Hotel Mulia Senayan, Jakarta'],
            78 => ['id_tipe_kamar' => 78, 'id_hotel' => 16, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '7500000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Hotel Mulia Senayan, Jakarta'],
            79 => ['id_tipe_kamar' => 79, 'id_hotel' => 16, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '10000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Hotel Mulia Senayan, Jakarta'],
            80 => ['id_tipe_kamar' => 80, 'id_hotel' => 16, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '12500000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Hotel Mulia Senayan, Jakarta'],
        
            // --- Hotel ID 17 (Aryaduta Menteng, 4 Bintang) ---
            81 => ['id_tipe_kamar' => 81, 'id_hotel' => 17, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Aryaduta Menteng'],
            82 => ['id_tipe_kamar' => 82, 'id_hotel' => 17, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '4000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Aryaduta Menteng'],
            83 => ['id_tipe_kamar' => 83, 'id_hotel' => 17, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '6000000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Aryaduta Menteng'],
            84 => ['id_tipe_kamar' => 84, 'id_hotel' => 17, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '8000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Aryaduta Menteng'],
            85 => ['id_tipe_kamar' => 85, 'id_hotel' => 17, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '10000000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Aryaduta Menteng'],
        
            // --- Hotel ID 18 (Swiss-Belhotel Airport Jakarta, 3 Bintang) ---
            86 => ['id_tipe_kamar' => 86, 'id_hotel' => 18, 'nama_tipe' => 'Standard', 'harga_per_malam' => '1500000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Swiss-Belhotel Airport Jakarta'],
            87 => ['id_tipe_kamar' => 87, 'id_hotel' => 18, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '3000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Swiss-Belhotel Airport Jakarta'],
            88 => ['id_tipe_kamar' => 88, 'id_hotel' => 18, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '4500000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Swiss-Belhotel Airport Jakarta'],
            89 => ['id_tipe_kamar' => 89, 'id_hotel' => 18, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '6000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Swiss-Belhotel Airport Jakarta'],
            90 => ['id_tipe_kamar' => 90, 'id_hotel' => 18, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '7500000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Swiss-Belhotel Airport Jakarta'],
        
            // --- Hotel ID 19 (The Alana Hotel & Conference Center Sentul, 4 Bintang) ---
            91 => ['id_tipe_kamar' => 91, 'id_hotel' => 19, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di The Alana Hotel & Conference Center Sentul'],
            92 => ['id_tipe_kamar' => 92, 'id_hotel' => 19, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '4000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di The Alana Hotel & Conference Center Sentul'],
            93 => ['id_tipe_kamar' => 93, 'id_hotel' => 19, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '6000000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di The Alana Hotel & Conference Center Sentul'],
            94 => ['id_tipe_kamar' => 94, 'id_hotel' => 19, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '8000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di The Alana Hotel & Conference Center Sentul'],
            95 => ['id_tipe_kamar' => 95, 'id_hotel' => 19, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '10000000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di The Alana Hotel & Conference Center Sentul'],
        
            // --- Hotel ID 20 (Aston Bogor Hotel & Resort, 4 Bintang) ---
            96 => ['id_tipe_kamar' => 96, 'id_hotel' => 20, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Aston Bogor Hotel & Resort'],
            97 => ['id_tipe_kamar' => 97, 'id_hotel' => 20, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '4000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Aston Bogor Hotel & Resort'],
            98 => ['id_tipe_kamar' => 98, 'id_hotel' => 20, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '6000000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Aston Bogor Hotel & Resort'],
            99 => ['id_tipe_kamar' => 99, 'id_hotel' => 20, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '8000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Aston Bogor Hotel & Resort'],
            100 => ['id_tipe_kamar' => 100, 'id_hotel' => 20, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '10000000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Aston Bogor Hotel & Resort'],
        
            // --- Hotel ID 21 (Padma Hotel Bandung, 5 Bintang) ---
            101 => ['id_tipe_kamar' => 101, 'id_hotel' => 21, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2500000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Padma Hotel Bandung'],
            102 => ['id_tipe_kamar' => 102, 'id_hotel' => 21, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '5000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Padma Hotel Bandung'],
            103 => ['id_tipe_kamar' => 103, 'id_hotel' => 21, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '7500000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Padma Hotel Bandung'],
            104 => ['id_tipe_kamar' => 104, 'id_hotel' => 21, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '10000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Padma Hotel Bandung'],
            105 => ['id_tipe_kamar' => 105, 'id_hotel' => 21, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '12500000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Padma Hotel Bandung'],
        
            // --- Hotel ID 22 (GH Universal Hotel Bandung, 4 Bintang) ---
            106 => ['id_tipe_kamar' => 106, 'id_hotel' => 22, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di GH Universal Hotel Bandung'],
            107 => ['id_tipe_kamar' => 107, 'id_hotel' => 22, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '4000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di GH Universal Hotel Bandung'],
            108 => ['id_tipe_kamar' => 108, 'id_hotel' => 22, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '6000000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di GH Universal Hotel Bandung'],
            109 => ['id_tipe_kamar' => 109, 'id_hotel' => 22, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '8000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di GH Universal Hotel Bandung'],
            110 => ['id_tipe_kamar' => 110, 'id_hotel' => 22, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '10000000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di GH Universal Hotel Bandung'],
        
            // --- Hotel ID 23 (HARRIS Hotel & Conventions Festival Citylink, 4 Bintang) ---
            111 => ['id_tipe_kamar' => 111, 'id_hotel' => 23, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di HARRIS Hotel & Conventions Festival Citylink'],
            112 => ['id_tipe_kamar' => 112, 'id_hotel' => 23, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '4000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di HARRIS Hotel & Conventions Festival Citylink'],
            113 => ['id_tipe_kamar' => 113, 'id_hotel' => 23, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '6000000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di HARRIS Hotel & Conventions Festival Citylink'],
            114 => ['id_tipe_kamar' => 114, 'id_hotel' => 23, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '8000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di HARRIS Hotel & Conventions Festival Citylink'],
            115 => ['id_tipe_kamar' => 115, 'id_hotel' => 23, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '10000000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di HARRIS Hotel & Conventions Festival Citylink'],
        
            // --- Hotel ID 24 (Grand Royal Panghegar, 3 Bintang) ---
            116 => ['id_tipe_kamar' => 116, 'id_hotel' => 24, 'nama_tipe' => 'Standard', 'harga_per_malam' => '1500000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Grand Royal Panghegar'],
            117 => ['id_tipe_kamar' => 117, 'id_hotel' => 24, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '3000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Grand Royal Panghegar'],
            118 => ['id_tipe_kamar' => 118, 'id_hotel' => 24, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '4500000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Grand Royal Panghegar'],
            119 => ['id_tipe_kamar' => 119, 'id_hotel' => 24, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '6000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Grand Royal Panghegar'],
            120 => ['id_tipe_kamar' => 120, 'id_hotel' => 24, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '7500000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Grand Royal Panghegar'],
        
            // --- Hotel ID 25 (Crowne Plaza Bandung, 5 Bintang) ---
            121 => ['id_tipe_kamar' => 121, 'id_hotel' => 25, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2500000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Crowne Plaza Bandung'],
            122 => ['id_tipe_kamar' => 122, 'id_hotel' => 25, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '5000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Crowne Plaza Bandung'],
            123 => ['id_tipe_kamar' => 123, 'id_hotel' => 25, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '7500000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Crowne Plaza Bandung'],
            124 => ['id_tipe_kamar' => 124, 'id_hotel' => 25, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '10000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Crowne Plaza Bandung'],
            125 => ['id_tipe_kamar' => 125, 'id_hotel' => 25, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '12500000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Crowne Plaza Bandung'],
        
            // --- Hotel ID 26 (The Trans Luxury Hotel Bandung, 5 Bintang) ---
            126 => ['id_tipe_kamar' => 126, 'id_hotel' => 26, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2500000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di The Trans Luxury Hotel Bandung'],
            127 => ['id_tipe_kamar' => 127, 'id_hotel' => 26, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '5000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di The Trans Luxury Hotel Bandung'],
            128 => ['id_tipe_kamar' => 128, 'id_hotel' => 26, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '7500000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di The Trans Luxury Hotel Bandung'],
            129 => ['id_tipe_kamar' => 129, 'id_hotel' => 26, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '10000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di The Trans Luxury Hotel Bandung'],
            130 => ['id_tipe_kamar' => 130, 'id_hotel' => 26, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '12500000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di The Trans Luxury Hotel Bandung'],
        
            // --- Hotel ID 27 (InterContinental Bandung Dago Pakar, 5 Bintang) ---
            131 => ['id_tipe_kamar' => 131, 'id_hotel' => 27, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2500000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di InterContinental Bandung Dago Pakar'],
            132 => ['id_tipe_kamar' => 132, 'id_hotel' => 27, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '5000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di InterContinental Bandung Dago Pakar'],
            133 => ['id_tipe_kamar' => 133, 'id_hotel' => 27, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '7500000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di InterContinental Bandung Dago Pakar'],
            134 => ['id_tipe_kamar' => 134, 'id_hotel' => 27, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '10000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di InterContinental Bandung Dago Pakar'],
            135 => ['id_tipe_kamar' => 135, 'id_hotel' => 27, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '12500000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di InterContinental Bandung Dago Pakar'],
        
            // --- Hotel ID 28 (Best Western Premier La Grande, 4 Bintang) ---
            136 => ['id_tipe_kamar' => 136, 'id_hotel' => 28, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Best Western Premier La Grande'],
            137 => ['id_tipe_kamar' => 137, 'id_hotel' => 28, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '4000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Best Western Premier La Grande'],
            138 => ['id_tipe_kamar' => 138, 'id_hotel' => 28, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '6000000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Best Western Premier La Grande'],
            139 => ['id_tipe_kamar' => 139, 'id_hotel' => 28, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '8000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Best Western Premier La Grande'],
            140 => ['id_tipe_kamar' => 140, 'id_hotel' => 28, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '10000000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Best Western Premier La Grande'],
        
            // --- Hotel ID 29 (Hotel Santika Premiere Bintaro, 4 Bintang) ---
            141 => ['id_tipe_kamar' => 141, 'id_hotel' => 29, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Hotel Santika Premiere Bintaro'],
            142 => ['id_tipe_kamar' => 142, 'id_hotel' => 29, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '4000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Hotel Santika Premiere Bintaro'],
            143 => ['id_tipe_kamar' => 143, 'id_hotel' => 29, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '6000000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Hotel Santika Premiere Bintaro'],
            144 => ['id_tipe_kamar' => 144, 'id_hotel' => 29, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '8000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Hotel Santika Premiere Bintaro'],
            145 => ['id_tipe_kamar' => 145, 'id_hotel' => 29, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '10000000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Hotel Santika Premiere Bintaro'],
        
            // --- Hotel ID 30 (Atria Hotel Gading Serpong, 4 Bintang) ---
            146 => ['id_tipe_kamar' => 146, 'id_hotel' => 30, 'nama_tipe' => 'Standard', 'harga_per_malam' => '2000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Standard di Atria Hotel Gading Serpong'],
            147 => ['id_tipe_kamar' => 147, 'id_hotel' => 30, 'nama_tipe' => 'Deluxe', 'harga_per_malam' => '4000000.00', 'kapasitas' => 2, 'deskripsi' => 'Kamar Deluxe di Atria Hotel Gading Serpong'],
            148 => ['id_tipe_kamar' => 148, 'id_hotel' => 30, 'nama_tipe' => 'Suite Executive', 'harga_per_malam' => '6000000.00', 'kapasitas' => 3, 'deskripsi' => 'Kamar Suite Executive di Atria Hotel Gading Serpong'],
            149 => ['id_tipe_kamar' => 149, 'id_hotel' => 30, 'nama_tipe' => 'Family Room', 'harga_per_malam' => '8000000.00', 'kapasitas' => 4, 'deskripsi' => 'Kamar Family Room di Atria Hotel Gading Serpong'],
            150 => ['id_tipe_kamar' => 150, 'id_hotel' => 30, 'nama_tipe' => 'Presidential Suite', 'harga_per_malam' => '10000000.00', 'kapasitas' => 5, 'deskripsi' => 'Kamar Presidential Suite di Atria Hotel Gading Serpong'],
        ];
        
        // --- DATA PEMESANAN SIMULASI (HOTEL (1).SQL) ---
        $this->bookings = [
            202310001 => ['id_pemesanan' => 202310001, 'id_tamu' => 2, 'id_tipe_kamar' => 101, 'tanggal_check_in' => '2025-11-11', 'tanggal_check_out' => '2025-11-13', 'jumlah_kamar' => 1, 'total_harga' => 5000000.00, 'status_pemesanan' => 'Terbayar'],
            202310002 => ['id_pemesanan' => 202310002, 'id_tamu' => 3, 'id_tipe_kamar' => 201, 'tanggal_check_in' => '2025-11-10', 'tanggal_check_out' => '2025-11-11', 'jumlah_kamar' => 2, 'total_harga' => 3600000.00, 'status_pemesanan' => 'Terbayar'],
            // ... (Pemesanan lain diabaikan untuk mempersingkat simulasi)
        ];
        
        $this->payment_methods = [
            'BCA' => 'Transfer Bank BCA',
            'GOPAY' => 'Dompet Digital GoPay',
        ];
    
    }

    // --- FUNGSI AUTENTIKASI ---
    public function verifyUser($email, $password) {
        foreach ($this->users as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                return $user;
            }
        }
        return false;
    }

    public function registerUser($nama, $email, $password, $no_hp) {
        foreach ($this->users as $user) {
            if ($user['email'] === $email) {
                return "Email sudah terdaftar. Silakan gunakan email lain.";
            }
        }
        $new_id = max(array_keys($this->users)) + 1;
        $this->users[$new_id] = [
            'id_tamu' => $new_id,
            'nama' => $nama,
            'email' => $email,
            'password' => $password,
            'no_telepon' => $no_hp,
            'role' => 'tamu'
        ];
        return true;
    }

    // --- ADMIN & LAINNYA ---
    public function getAllUsers() {
        return $this->users;
    }

    public function getAllBookings() {
        return $this->bookings;
    }

    public function getHotels($keyword = '', $filters = []) {
        return array_values($this->hotels);
    }

    public function getHotelById($id) {
        return $this->hotels[$id] ?? null;
    }

    public function getRoomTypesByHotel($hotel_id) {
        // Kembalikan array tipe kamar yang dipakai controller, jangan lupa reindex
        $filtered = array_filter($this->room_types, fn($room) => $room['id_hotel'] == $hotel_id);
        return array_values($filtered);
    }

    // *** Perbaikan: fungsi untuk mengambil kamar berdasarkan id (tanpa DB) ***
    public function getRoomById($id_kamar) {
        foreach ($this->room_types as $rt) {
            if ((int)$rt['id_tipe_kamar'] === (int)$id_kamar) {
                // Normalisasi field supaya controller/view bisa gunakan: id, nama, harga, kapasitas, deskripsi
                return [
                    'id' => $rt['id_tipe_kamar'],
                    'nama' => $rt['nama_tipe'],
                    'harga' => (float)$rt['harga_per_malam'],
                    'kapasitas' => $rt['kapasitas'],
                    'deskripsi' => $rt['deskripsi'],
                    'id_hotel' => $rt['id_hotel']
                ];
            }
        }
        return null;
    }

    public function getPaymentMethods() {
        return $this->payment_methods;
    }

    public function getUserById($id) {
        return $this->users[$id] ?? null;
    }

    public function updateUser($id, $nama, $email, $no_hp) {
        if (isset($this->users[$id])) {
             $this->users[$id]['nama'] = $nama;
             $this->users[$id]['email'] = $email;
             $this->users[$id]['no_telepon'] = $no_hp;
             // jangan lupa update session dilakukan di controller, tetapi keep this if needed:
             if (session_status() === PHP_SESSION_ACTIVE) {
                 $_SESSION['nama'] = $nama;
                 $_SESSION['email'] = $email;
             }
             return true;
        }
        return false;
    }

    public function createBooking($user_id, $details) {
        // Gunakan kunci unik berbentuk timestamp + random untuk simulation
        $transaction_id = time() . rand(100,999);
        $this->bookings[$transaction_id] = array_merge($details, [
            'id_pemesanan' => $transaction_id,
            'id_tamu' => $user_id,
            'status_pemesanan' => 'Menunggu Pembayaran',
            'tanggal_pemesanan' => date('Y-m-d H:i:s'),
        ]);
        return $transaction_id;
    }

    public function getBookingDetailsByTransactionId($id) {
        $booking_data = $this->bookings[$id] ?? null;
        if ($booking_data) {
             $booking_data['detail_hotel'] = $this->getHotelById($booking_data['id_hotel'] ?? 1);
             $booking_data['detail_kamar'] = $this->getRoomTypeById($booking_data['id_tipe_kamar']);
             $booking_data['lama_menginap'] = (new DateTime($booking_data['tanggal_check_in']))->diff(new DateTime($booking_data['tanggal_check_out']))->days;
             return $booking_data;
        }
        return $_SESSION['final_invoice_data'] ?? null;
    }

}
?>
