<?php
include('../config/koneksi.php');

// Inisialisasi variabel untuk menampung data yang akan diedit
$testimoni = null;
$error_message = '';
$success_message = '';

// =========================================================
// 1. Logika untuk mengambil data (GET Request)
// =========================================================
if (isset($_GET['edit_id'])) {
    $id = intval($_GET['edit_id']);
    
    // KOREKSI UTAMA: Mengganti 'id_testimoni' dengan 'id'
    $query = "SELECT id, nama_pengirim, isi_testimoni, foto_pengirim FROM testimoni WHERE id = ?";
    
    // Baris 20 (tempat error sebelumnya)
    if ($stmt = $koneksi->prepare($query)) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $testimoni = $result->fetch_assoc();
            // PENTING: Kita ganti kunci array 'id' menjadi 'id_testimoni' di PHP agar form HTML tetap konsisten 
            // dengan variabel $testimoni['id_testimoni'] yang digunakan di bagian 2 (POST) dan HTML di bawah.
            $testimoni['id_testimoni'] = $testimoni['id']; 
            unset($testimoni['id']); // Hapus 'id' yang asli
            
        } else {
            $error_message = "Data testimoni tidak ditemukan.";
        }
        $stmt->close();
    } else {
        $error_message = "Gagal menyiapkan query SELECT: " . $koneksi->error;
    }
}


// =========================================================
// 2. Logika untuk menyimpan update (POST Request)
// =========================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_testimoni'])) {
    
    $id_update = intval($_POST['id_testimoni']);
    $nama_update = $_POST['nama_pengirim'];
    $isi_update = $_POST['isi_testimoni'];
    $foto_lama = $_POST['foto_lama'];
    $foto_baru = $foto_lama;

    $upload_error = false;

    // A. Proses Upload Foto Baru (Jika ada)
    if (isset($_FILES['foto_pengirim']) && $_FILES['foto_pengirim']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['foto_pengirim']['tmp_name'];
        $file_name = $_FILES['foto_pengirim']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($file_ext, $allowed_ext)) {
            $new_file_name = time() . '_' . bin2hex(random_bytes(8)) . '.' . $file_ext; 
            $upload_path = '../images/' . $new_file_name;

            if (move_uploaded_file($file_tmp, $upload_path)) {
                $foto_baru = $new_file_name;

                // Hapus foto lama
                if ($foto_lama != 'default.png' && !empty($foto_lama)) {
                    $file_path_lama = '../images/' . $foto_lama;
                    if (file_exists($file_path_lama) && is_file($file_path_lama)) {
                        unlink($file_path_lama);
                    }
                }
            } else {
                $upload_error = true;
                $error_message = "Gagal mengupload file baru.";
            }
        } else {
            $upload_error = true;
            $error_message = "Format file tidak didukung. Hanya boleh JPG, JPEG, PNG, GIF.";
        }
    }

    // B. Lakukan UPDATE ke Database
    if (!$upload_error) {
        // KOREKSI UTAMA: Mengganti 'id_testimoni' dengan 'id' di klausa WHERE
        $query_update = "UPDATE testimoni SET nama_pengirim = ?, isi_testimoni = ?, foto_pengirim = ? WHERE id = ?";
        
        if ($stmt_update = $koneksi->prepare($query_update)) {
            $stmt_update->bind_param("sssi", $nama_update, $isi_update, $foto_baru, $id_update);

            if ($stmt_update->execute()) {
                header("Location: index.php?status=success_update");
                exit;
            } else {
                $error_message = "Gagal menyimpan perubahan ke database: " . $stmt_update->error;
            }
            $stmt_update->close();
        } else {
            $error_message = "Gagal menyiapkan query UPDATE: " . $koneksi->error;
        }
    }

    // Jika error, kembalikan data ke form (menggunakan 'id_testimoni' untuk konsistensi form)
    $testimoni = ['id_testimoni' => $id_update, 'nama_pengirim' => $nama_update, 'isi_testimoni' => $isi_update, 'foto_pengirim' => $foto_baru];
}

// Penanganan Redirect jika akses langsung tanpa ID
if (!isset($_GET['edit_id']) && !isset($_POST['update_testimoni'])) {
    header("Location: index.php");
    exit;
}

// Pastikan data ada sebelum lanjut ke HTML jika ini GET request
if (!$testimoni && !isset($_POST['update_testimoni']) && !empty($error_message)) {
    $error_message = $error_message ?: "Data testimoni tidak ditemukan.";
}

// Tutup koneksi
if ($koneksi) {
    $koneksi->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Testimoni Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .img-profile-preview {
            width: 100px; 
            height: 100px; 
            object-fit: cover; 
            border-radius: 50%; 
            border: 2px solid #ccc;
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">📝 Edit Testimoni</h4>
                    <a href="index.php" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="card-body">

                    <?php if ($error_message): ?>
                        <div class="alert alert-danger"><strong>Error:</strong> <?php echo htmlspecialchars($error_message); ?></div>
                    <?php endif; ?>
                    
                    <?php if ($testimoni): ?>
                    <form method="POST" action="edit.php" enctype="multipart/form-data">
                        <input type="hidden" name="id_testimoni" value="<?php echo htmlspecialchars($testimoni['id_testimoni']); ?>">
                        <input type="hidden" name="foto_lama" value="<?php echo htmlspecialchars($testimoni['foto_pengirim']); ?>">
                        <input type="hidden" name="update_testimoni" value="1">
                        
                        <div class="mb-3">
                            <label for="nama_pengirim" class="form-label">Nama Pengirim</label>
                            <input type="text" class="form-control" id="nama_pengirim" name="nama_pengirim" 
                                   value="<?php echo htmlspecialchars($testimoni['nama_pengirim']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="isi_testimoni" class="form-label">Isi Testimoni</label>
                            <textarea class="form-control" id="isi_testimoni" name="isi_testimoni" rows="4" required><?php echo htmlspecialchars($testimoni['isi_testimoni']); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label d-block">Foto Saat Ini</label>
                            <img src="../images/<?php echo htmlspecialchars($testimoni['foto_pengirim']); ?>" 
                                 alt="Foto Pengirim" class="img-profile-preview">
                            <small class="text-muted d-block mt-1">Nama file: <?php echo htmlspecialchars($testimoni['foto_pengirim']); ?></small>
                        </div>

                        <div class="mb-3">
                            <label for="foto_pengirim" class="form-label">Ganti Foto (Opsional)</label>
                            <input type="file" class="form-control" id="foto_pengirim" name="foto_pengirim" accept="image/*">
                            <small class="text-info">Pilih file baru untuk mengganti foto. Kosongkan jika tidak ada perubahan.</small>
                        </div>

                        <hr>
                        <button type="submit" class="btn btn-success me-2">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-times-circle"></i> Batal
                        </a>
                    </form>
                    <?php elseif (!empty($error_message)): ?>
                        <a href="index.php" class="btn btn-primary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                        </a>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>