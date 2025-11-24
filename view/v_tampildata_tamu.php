<?php
include_once '../controller/c_tamu.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tamu</title>
    <style>
          body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f2f5;
        }
        .container {
            width: 90%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #ccc;
            margin-bottom: 20px;
        }
        .header-menu a {
            text-decoration: none;
            color: #333;
            margin-right: 15px;
            font-weight: bold;
        }
        .search-bar {
            display: flex;
            align-items: center;
        }
        .search-bar input {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .search-bar button {
            padding: 8px 12px;
            margin-left: 5px;
            background-color: black;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .card {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .form-group .radio-group {
            display: flex;
            gap: 20px;
        }
        .form-group .radio-group input {
            margin-right: 5px;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        .table-container {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        thead {
            background-color: #f2f2f2;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        th {
            font-weight: bold;
        }
        tbody tr:hover {
            background-color: #f5f5f5;
        }
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        .action-buttons button {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }
        .action-buttons .btn-update {
            background-color: #4682b4;
            text-decoration: none;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
        }
        .action-buttons .btn-delete {
            background-color: #dc3545;
            text-decoration: none;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
        }
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div class="header-menu">
            <a href="?page=daftar_user">CRUD</a>
            <a href="../view/v_tambah_data.php">Tambah User</a>
            <a href="?page=daftar_user">Daftar User</a>
        </div>
        <div class="search-bar">
            <input type="text" placeholder="Cari Siswa">
            <button>Cari</button>
        </div>
    </div>
        <div class="">
            <h2>Daftar User</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Id Tamu</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No hp</th>
                            <th>aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach($tamuu as $data): ?>
                       <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $data->nama?></td>
                        <td><?= $data->email?></td>
                        <td><?= $data->no_telepon?></td>
                        <td class="action-buttons">
                        <a href="../controller/c_tamu.php?id=<?= $data->id_tamu ?>&aksi=edit" class="btn-update" style="text-decoration: none;">Update</a>
                        <a href="../controller/c_tamu.php?id=<?= $data->id_tamu ?>&aksi=hapus" onclick="return confirm('Anda yakin ingin menghapus data ini?')" class="btn-delete">Hapus</a>
                        </td>
                       </tr>
                       <?php endforeach?>                             
                    </tbody>
                </table>
            </div>
        </div>
</div>

</body>
</html>