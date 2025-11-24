<?php
if (!isset($data_edit) || $data_edit === null) {
    // Jika data tidak ada, tampilkan error dan redirect
    echo "<script>alert('Error: Data pengguna yang akan diubah tidak ditemukan.');window.location='../view/v_tampildata_tamu.php'</script>";
    exit;
}

// Gunakan variabel singkat $d untuk kemudahan
$d = $data_edit; 

$role_value = ($d->id_tamu== 1) ? 'admin' : 'tamu';

// Format tanggal untuk input type="date"
$tanggal_dibuat = date('Y-m-d', strtotime($d->dibuat_pada));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data Tamu</title>
</head>
<style>
:root {

    --primary-color: #007bff;

    --background-light: #f4f4f4;

    --card-background: #ffffff;

    --text-dark: #333333;

    --border-light: #cccccc;

}

body {

    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

    background-color: var(--background-light);

    color: var(--text-dark);

    display: flex;

    justify-content: center;

    align-items: center;

    min-height: 100vh;

    margin: 0;

    padding: 20px;

}

.card {

    background-color: var(--card-background);

    padding: 40px;

    border-radius: 12px;

    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);

    width: 100%;

    max-width: 900px;

    box-sizing: border-box;

}

h2 {

    text-align: center;

    color: var(--text-dark);

    margin-bottom: 30px;

    font-weight: 600;

}

.form-container {

    display: flex;

    justify-content: space-between;

    gap: 40px;

}

.column {

    flex: 1;

    min-width: 0;

}

.form-container::before {

    content: '';

    width: 1px;

    background-color: var(--border-light);

    align-self: stretch;

    margin: 0 -20px;

}

.form-group {

    margin-bottom: 20px;

}

label {

    display: block;

    margin-bottom: 6px;

    font-weight: 500;

    color: var(--text-dark);

}

input[type="text"],

input[type="email"],

input[type="password"],

input[type="date"] {

    width: 100%;

    padding: 10px;

    border: 1px solid #dddddd;

    border-radius: 4px;

    box-sizing: border-box;

    background-color: #f9f9f9;

    color: var(--text-dark);

    transition: border-color 0.3s, box-shadow 0.3s;

}

input:focus {

    border-color: var(--primary-color);

    outline: none;

    box-shadow: 0 0 5px rgba(0, 123, 255, 0.2);

}

input[readonly] {

    background-color: #eeeeee;

    color: #666;

    cursor: not-allowed;

}

.btn {

    width: 100%;

    padding: 12px;

    background-color: var(--primary-color);

    color: white;

    border: none;

    border-radius: 6px;

    cursor: pointer;

    font-size: 16px;

    font-weight: 600;

    transition: background-color 0.3s, transform 0.1s;

    margin-top: 20px;

}



.btn:hover {

    background-color: #0056b3;

}

::placeholder {

    color: #999;

    opacity: 1;

}

input[type="date"]::-webkit-calendar-picker-indicator {

    filter: none;

    cursor: pointer;

}
</style>
<body>
<div class="card">
    <h2>Form Update Pengguna</h2>
    <form action="../controller/c_tamu.php?aksi=update" method="POST">
        
        <input type="text" name="id_tamu" value="<?= $d->id_tamu ?>" hidden>

        <div class="form-group">
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="<?= $d->nama ?>" placeholder="Masukkan Nama">
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= $d->email ?>" placeholder="Masukkan Email">
        </div>

        <div class="form-group">
            <label for="password">Password (Kosongkan jika tidak ingin diubah)</label>
            <input type="password" id="password" name="password" placeholder="Isi hanya jika ingin mengganti password">
        </div>

        <div class="form-group">
            <label for="no_telepon">No_Telepon</label>
            <input type="text" id="no_telepon" name="no_telepon" value="<?= $d->no_telepon ?>" placeholder="Masukkan Nomor Telepon">
        </div>

        <div class="form-group">
            <label>Role</label>
            <input type="text" name="role" value="<?= $role_value ?>" readonly> 
        </div>

        <div class="form-group">
            <label for="dibuat_pada">Tanggal pembuatan</label>
            <input type="date" id="dibuat_pada" name="dibuat_pada" class="form-control" value="<?= $tanggal_dibuat ?>">
        </div>

        <button type="submit" class="btn">Update Data</button>
    </form>
</div>
</body>
</html>