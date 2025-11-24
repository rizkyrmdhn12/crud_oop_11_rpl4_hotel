<?php

include_once '../model/m_tamu.php';

$tamu = new tamu();

$data_edit = null;

try {
    if (!empty($_GET['aksi'])) {
        $aksi = $_GET['aksi'];

        // if ($aksi == 'hapus') {
            if ($aksi == 'hapus') {
                $result = $tamu->hapus_data($_GET['id']);
                
                if ($result) {
                    echo "<script>alert('Data berhasil dihapus');window.location='../view/v_tampildata_tamu.php'</script>"; 
                } else {
                    echo "<script>alert('Data gagal dihapus. Cek relasi Foreign Key di database.');window.location='../view/v_tampildata_tamu.php'</script>";
                }
                exit; 
            }
    
        //     $id = $_POST['id_tamu'] ?? null; 
        //     $nama = $_POST['nama'] ?? '';
        //     $email = $_POST['email'] ?? '';
            
        //     // Cek apakah password dikirim sebelum di-hash
        //     $pass = isset($_POST['password']) && !empty($_POST['password']) 
        //             ? password_hash($_POST['password'], PASSWORD_DEFAULT) 
        //             : null;
            
        //     $no_telepon = $_POST['no_telepon'] ?? '';
        //     $role = $_POST['role'] ?? '0'; // Default value jika kosong
        //     $dibuat_pada = $_POST['dibuat_pada'] ?? date('Y-m-d H:i:s'); // Set default waktu saat ini
        //     exit; 
        // }

        if ($aksi == 'edit') {
            $id_edit = $_GET['id'];
            $data_edit = $tamu->tampil_data_by_id($id_edit);
            
            include_once '../view/v_update_data.php'; 
            exit;
        }
        
        // Ambil data POST
        $id = $_POST['id_tamu'] ?? null;
        $nama = $_POST['nama'] ?? '';
        $email = $_POST['email'] ?? '';
        $pass_hash = isset($_POST['password']) && !empty($_POST['password']) 
                     ? password_hash($_POST['password'], PASSWORD_DEFAULT) 
                     : null; // Null jika password kosong
        $no_telepon = $_POST['no_telepon'] ?? '';
        $role = $_POST['role'] ?? '0'; // Ambil dari input role di form
        $dibuat_pada = $_POST['dibuat_pada'] ?? date('Y-m-d H:i:s'); 

        if ($aksi == 'tambah') {
            // Panggil fungsi tambah_data di Model
            $result = $tamu->tambah_data($id, $nama, $email, $pass_hash, $no_telepon, $role, $dibuat_pada);

            if ($result) {
                echo "<script>alert('Data berhasil ditambahkan');window.location='../view/v_tampildata_tamu.php'</script>";
            } else {
                echo "<script>alert('Data tidak berhasil ditambahkan. Cek error database atau kolom ID.');window.location='../view/v_tambah_data.php'</script>";
            }
            exit;
        } 
        
        // --- UPDATE DATA ---
        if ($aksi == 'update') {
            $result = $tamu->update_data($id, $nama, $email, $pass_hash, $no_telepon, $role, $dibuat_pada);

            if ($result) {
                echo "<script>alert('Data berhasil diupdate');window.location='../view/v_tampildata_tamu.php'</script>";
            } else {
                echo "<script>alert('Data gagal diupdate');window.location='../view/v_tampildata_tamu.php'</script>";
            }
            exit;
        }
        
    } else {
        // Jika tidak ada aksi, tampilkan data
        $tamuu = $tamu->tampil_data();
    }
} catch (Exception $e) {
    echo "Terjadi Kesalahan: " . $e->getMessage();
}

// Catatan: Jika tidak ada aksi, eksekusi kode akan berlanjut ke View dan $tamuu akan tersedia.
?>