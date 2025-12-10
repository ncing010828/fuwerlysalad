<?php
// Panggil koneksi (satu tingkat di atas admin/)
include('../config/koneksi.php');

$redirect_location = 'index.php'; // Inisialisasi lokasi default

// Pastikan koneksi berhasil sebelum melanjutkan
if (!$koneksi) {
    // Jika koneksi gagal, langsung redirect dengan pesan error umum.
    header("Location: index.php?status=error_koneksi");
    exit;
}

// Pastikan parameter 'delete_id' ada di URL
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);

    // 1. Ambil nama file foto sebelum menghapus record
    // KOREKSI: Mengganti 'id_testimoni' menjadi 'id'
    $query_select = "SELECT foto_pengirim FROM testimoni WHERE id = ?";
    
    // Pengecekan prepared statement untuk SELECT
    if ($stmt_select = $koneksi->prepare($query_select)) {
        $stmt_select->bind_param("i", $id);
        $stmt_select->execute();
        $result_select = $stmt_select->get_result();

        if ($result_select->num_rows > 0) {
            $row = $result_select->fetch_assoc();
            $foto_lama = $row['foto_pengirim'];

            $stmt_select->close(); 

            // 2. Hapus record dari database
            // KOREKSI: Mengganti 'id_testimoni' menjadi 'id'
            $query_delete = "DELETE FROM testimoni WHERE id = ?";
            
            // Pengecekan prepared statement untuk DELETE
            if ($stmt_delete = $koneksi->prepare($query_delete)) {
                $stmt_delete->bind_param("i", $id);

                if ($stmt_delete->execute()) {
                    $stmt_delete->close(); 

                    // 3. Hapus file foto dari server
                    // Menambahkan pengecekan is_file sebelum unlink untuk keamanan
                    if ($foto_lama != 'default.png' && !empty($foto_lama)) {
                        $file_path = '../images/' . $foto_lama;
                        if (file_exists($file_path) && is_file($file_path)) {
                            unlink($file_path);
                        }
                    }
                    
                    // Set lokasi redirect sukses
                    $redirect_location = "index.php?status=success_delete";
                    
                } else {
                    $stmt_delete->close(); 
                    $redirect_location = "index.php?status=error_delete_db"; // Pesan error lebih spesifik
                }
            } else {
                 // Gagal prepare DELETE
                $redirect_location = "index.php?status=error_delete_prepare";
            }

        } else {
            // ID tidak ditemukan di database
            $stmt_select->close(); 
            $redirect_location = "index.php?status=not_found";
        }
    } else {
        // Gagal prepare SELECT
        $redirect_location = "index.php?status=error_select_prepare";
    }

} else {
    // Tidak ada parameter ID
    $redirect_location = "index.php?status=error_no_id";
}

// =========================================================
// Bagian Penutupan dan Redirect (HANYA SEKALI)
// =========================================================
// Tutup koneksi sebelum redirect
if ($koneksi) {
    $koneksi->close(); 
}

// Lakukan redirect
header("Location: " . $redirect_location);
exit;
?>