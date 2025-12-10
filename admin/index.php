<?php
// Panggil file koneksi, letaknya satu tingkat di atas folder admin/
// Pastikan path: '../config/koneksi.php' sudah benar
include('../config/koneksi.php');

// =========================================================
// 1. Logika untuk Mengambil (READ) semua data testimoni
// =========================================================
$query = "SELECT * FROM testimoni ORDER BY tanggal_kirim DESC";
// Menambahkan pengecekan koneksi sebelum menjalankan query
if ($koneksi) {
    $result = $koneksi->query($query);
} else {
    $result = false;
}

// Inisialisasi array untuk menampung data
$testimonies = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $testimonies[] = $row;
    }
}
// PENTING: Pengecekan $result untuk menghindari error jika koneksi/query gagal.

// Periksa apakah koneksi masih terbuka sebelum ditutup
if ($koneksi) {
    $koneksi->close();
}

// =========================================================
// 2. Logika untuk Menangani Pesan Status dari CRUD lainnya
// =========================================================
$message = null;
if (isset($_GET['status'])) {
    $status = $_GET['status'];
    // Definisi pesan yang sudah ada
    if ($status == 'success_update') {
        $message = ['type' => 'success', 'text' => 'Data testimoni berhasil diperbarui!'];
    } elseif ($status == 'success_delete') {
        $message = ['type' => 'success', 'text' => 'Data testimoni berhasil dihapus!'];
    } elseif ($status == 'error_delete' || $status == 'error_update' || $status == 'error_delete_db' || $status == 'error_delete_prepare') {
        // Menambahkan penanganan error spesifik dari delete.php
        $message = ['type' => 'danger', 'text' => 'Terjadi kesalahan saat operasi data. Silakan coba lagi.'];
    } elseif ($status == 'not_found') {
        $message = ['type' => 'warning', 'text' => 'Data yang diminta tidak ditemukan.'];
    } elseif ($status == 'success_tambah') {
        $message = ['type' => 'success', 'text' => 'Testimoni baru berhasil ditambahkan!'];
    }
}
// Daftar nama bulan untuk format tanggal Indonesia
$bulan = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

// Fungsi untuk format tanggal Indonesia
function format_tanggal_indo($timestamp) {
    global $bulan;
    if (!$timestamp) return 'Tanggal Tidak Ada';
    $tanggal = date('d', strtotime($timestamp));
    $bulan_angka = date('m', strtotime($timestamp));
    $tahun = date('Y', strtotime($timestamp));
    $jam = date('H:i', strtotime($timestamp));
    
    return $tanggal . ' ' . ($bulan[$bulan_angka] ?? '') . ' ' . $tahun . ' ' . $jam;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Testimoni</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Gaya tambahan untuk gambar kecil */
        .img-profile {
            width: 50px; 
            height: 50px; 
            object-fit: cover; 
            border-radius: 50%;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Manajemen Testimoni</h3>
            <a href="../index.php" class="btn btn-light btn-sm">
                <i class="fas fa-home"></i> Kembali ke Halaman Utama
            </a>
        </div>
        <div class="card-body">
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo htmlspecialchars($message['type']); ?> alert-dismissible fade show" role="alert">
                    <strong>Informasi:</strong> <?php echo htmlspecialchars($message['text']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-end mb-3">
                <a href="tambah.php" class="btn btn-success">
                    <i class="fas fa-plus"></i> Tambah Testimoni
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th style="width: 5%;">ID</th>
                            <th style="width: 10%;">Foto</th>
                            <th style="width: 15%;">Nama Pengirim</th>
                            <th style="width: 40%;">Isi Testimoni</th>
                            <th style="width: 15%;">Tanggal Kirim</th>
                            <th style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($testimonies) > 0): ?>
                            <?php foreach ($testimonies as $row): ?>
                            <tr>
                                <td class="text-center"><?php echo htmlspecialchars($row['id'] ?? 'N/A'); ?></td> 
                                <td class="text-center">
                                    <img src="../images/<?php echo htmlspecialchars($row['foto_pengirim'] ?? 'default.png'); ?>" 
                                         alt="Foto Pengirim" class="img-profile">
                                </td>
                                <td><?php echo htmlspecialchars($row['nama_pengirim'] ?? 'Nama Tidak Ada'); ?></td>
                                <td>
                                    <?php 
                                        // Mengambil isi testimoni, memotongnya jika terlalu panjang, dan menambahkan baris baru (<br>)
                                        $isi_testimoni = $row['isi_testimoni'] ?? '';
                                        $max_panjang = 150; 
                                        $tampilan_isi = htmlspecialchars(substr($isi_testimoni, 0, $max_panjang));
                                        
                                        if (strlen($isi_testimoni) > $max_panjang) {
                                            $tampilan_isi .= '...';
                                        }
                                        echo nl2br($tampilan_isi);
                                    ?>
                                </td>
                                <td class="text-center">
                                    <?php 
                                        echo format_tanggal_indo($row['tanggal_kirim'] ?? date('Y-m-d H:i:s'));
                                    ?>
                                </td>
                                <td class="text-center">
                                    <a href="edit.php?edit_id=<?php echo htmlspecialchars($row['id'] ?? ''); ?>" class="btn btn-warning btn-sm me-2" title="Edit Data">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    
                                    <a href="delete.php?delete_id=<?php echo htmlspecialchars($row['id'] ?? ''); ?>" 
                                        class="btn btn-danger btn-sm" 
                                        onclick="return confirm('❗ PERINGATAN! Apakah Anda yakin ingin menghapus testimoni dari <?php echo htmlspecialchars($row['nama_pengirim'] ?? 'Pengirim Ini'); ?>? Tindakan ini tidak dapat dibatalkan.');"
                                        title="Hapus Data">
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle"></i> Belum ada data testimoni yang tersimpan. Silakan tambahkan yang baru!
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>