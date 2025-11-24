<?php
include_once 'm_koneksi.php';

class tamu{

    function tampil_data(){
    
        $koneksi = new koneksi();
        $sql = "SELECT * FROM tamu";
        $query = mysqli_query($koneksi->koneksi, $sql);

        if (mysqli_num_rows($query) > 0 ) {
          $result = [];
          while ($data = mysqli_fetch_object($query)) {
            $result[] = $data;
          }  
          return $result;
        } else {
            return [];
        }
    }
    // return $result;
  // }
    
    function tampil_data_by_id($id) { 
      $koneksi = new koneksi();
      $conn = $koneksi->koneksi;
  
      $stmt = $conn->prepare("SELECT * FROM tamu WHERE id_tamu = ?");
      $stmt->bind_param("i", $id);
      $stmt->execute();
      $query = $stmt->get_result(); 
  
      $data = mysqli_fetch_object($query);
      $stmt->close();
      
      return $data;
  }

    function tambah_data($id, $nama, $email, $pass, $no_telepon, $role, $dibuat_pada) {
        $koneksi = new koneksi();

        $sql = "INSERT INTO tamu VALUES ('$id', '$nama', '$email', '$pass', '$no_telepon', '$role', '$dibuat_pada')";

        $query = mysqli_query($koneksi->koneksi, $sql);

        return $query;
    }

    function update_data($id, $nama, $email, $pass, $no_telepon, $role, $dibuat_pada) {
      $koneksi = new koneksi();
      $conn = $koneksi->koneksi;

      $sql = "UPDATE tamu SET nama = ?, email = ?, password = ?, id_tamu = ?, no_telepon = ?, dibuat_pada = ? WHERE id_tamu = ?";

      if (empty($pass)) {
          // Jika password kosong, jangan update kolom password
          $sql = "UPDATE tamu SET nama = ?, email = ?, id_tamu = ?, no_telepon = ?, dibuat_pada = ? WHERE id_tamu = ?";
          
          $stmt = $conn->prepare($sql);
          $stmt->bind_param("ssisis", $nama, $email, $id_tamu, $no_telepon, $dibuat_pada, $id);
      } else {
          // Jika password diisi, update semua kolom
          $stmt = $conn->prepare($sql);
          $stmt->bind_param("sssisii", $nama, $email, $pass, $id_tamu, $no_telepon, $dibuat_pada, $id);
      }
  
      $result = $stmt->execute();
      $stmt->close();
      return $result;
  }

function hapus_data($id) {
    $koneksi = new koneksi();
    
    // PENTING: Lakukan sanitasi data, pastikan $id adalah integer
    $safe_id = (int)$id; 
    
    $sql = "DELETE FROM tamu WHERE id_tamu = $safe_id";

    return mysqli_query($koneksi->koneksi, $sql);
}
}
