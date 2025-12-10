<?php
// Panggil file koneksi dari folder parent
include('../config/koneksi.php');

if (isset($_POST['submit_testimoni'])) {
    // Ambil dan bersihkan data input
    $nama_pengirim = $koneksi->real_escape_string($_POST['nama_pengirim']);
    $isi_testimoni = $koneksi->real_escape_string($_POST['isi_testimoni']);
    $foto_pengirim = 'default.png'; // Default jika tidak ada upload

    // === Logika Upload Foto ===
    if (isset($_FILES['foto_pengirim']) && $_FILES['foto_pengirim']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['foto_pengirim']['tmp_name'];
        $file_name = $_FILES['foto_pengirim']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($file_ext, $allowed_ext)) {
            // Beri nama unik untuk file
            $new_file_name = time() . '_' . uniqid() . '.' . $file_ext;
            $upload_dir = '../images/'; 
            $upload_path = $upload_dir . $new_file_name;

            if (move_uploaded_file($file_tmp, $upload_path)) {
                $foto_pengirim = $new_file_name;
            } 
        } 
    }


    // === Prepared Statement untuk INSERT ===
    $query = "INSERT INTO testimoni (nama_pengirim, isi_testimoni, foto_pengirim, tanggal_kirim) VALUES (?, ?, ?, NOW())";
    
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("sss", $nama_pengirim, $isi_testimoni, $foto_pengirim);

    if ($stmt->execute()) {
        // Berhasil, redirect ke halaman utama dengan notifikasi sukses
        $status = "success_tambah";
    } else {
        // Gagal
        $status = "error_tambah";
    }

    $stmt->close();
    $koneksi->close();

    // Redirect ke halaman utama (index.php) ke bagian testimoni
    header("Location: ../index.php#testimoni-section?status=" . $status);
    exit;

} else {
    // Jika diakses tanpa POST, redirect
    header("Location: ../index.php");
    exit;
}
?>