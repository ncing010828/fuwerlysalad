<?php
// Pastikan path ke koneksi.php sudah benar sesuai struktur folder
include('config/koneksi.php');

// =========================================================
// Ambil data testimoni terbaru untuk ditampilkan (READ)
// =========================================================
$testimonies = [];
// Pastikan variabel $koneksi sudah terdefinisi dan koneksi berhasil
if (isset($koneksi) && $koneksi) {
    // Membatasi hanya 3 testimoni terbaru
    // Menggunakan kolom 'tanggal_kirim' yang ada di tabel 'testimoni'
    $query = "SELECT nama_pengirim, isi_testimoni, foto_pengirim FROM testimoni ORDER BY tanggal_kirim DESC LIMIT 3";
    
    // Karena ini adalah SELECT sederhana, penggunaan $koneksi->query() aman
    $result = $koneksi->query($query);
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $testimonies[] = $row;
        }
    }
}


// Data dummy untuk Menu Salad (6 ITEM) (Tidak ada perubahan, tetap menggunakan data statis ini)
$menu_salad = [
    [
        'nama' => 'Durian Blastl',
        'deskripsi' => 'Kental, creamy dari buah durianya.',
        'harga' => 'Rp 20.000',
        'foto' => 'salad_ayam.jpg' 
    ],
    [
        'nama' => 'Strawberry Slush',
        'deskripsi' => 'Manis segar, rasa asam dari buah Strawberry.',
        'harga' => 'Rp 15.000',
        'foto' => 'salad_buah.jpg' 
    ],
    [
        'nama' => 'Taro Glow',
        'deskripsi' => 'Lembut, manis, rasa yang bikin tenang.',
        'harga' => 'Rp 15.000',
        'foto' => 'salad_vegan.jpg' 
    ],
    [
        'nama' => 'Avocado Crush',
        'deskripsi' => 'Rasa alpukat lembut dan creamy.',
        'harga' => 'Rp 18.000',
        'foto' => 'salad_tuna.jpg' 
    ],
    [
        'nama' => 'Original Salad',
        'deskripsi' => 'Bumbu original creamy.',
        'harga' => 'Rp 10.000',
        'foto' => 'salad_caesar.jpg' 
    ],
    [
        'nama' => 'Paket pesta',
        'deskripsi' => 'Dapat 3 varian dengan harga terjangkau.',
        'harga' => 'Rp 35.000',
        'foto' => 'salad_greek.jpg' 
    ],
];

// =========================================================
// Logika Notifikasi Setelah Submit Testimoni (BARU)
// =========================================================
$notification = null;
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success_tambah') {
        $notification = ['type' => 'success', 'message' => 'Terima kasih! Testimoni Anda berhasil dikirim dan akan segera tampil.'];
    } elseif ($_GET['status'] == 'error_tambah') {
        $notification = ['type' => 'danger', 'message' => 'Gagal mengirim testimoni. Silakan coba lagi.'];
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salad Sehat | fuwerly</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet"> 
    <style>
        /* ========================================= */
        /* === STYLE UMUM DAN VARIABEL (LUXURIOUS BLACK THEME) === */
        /* ======================================================= */
        :root {
            --color-primary: #121212; /* Latar Belakang Hitam Gelap */
            --color-secondary: #FFD700; /* Aksen Emas (Gold) untuk kemewahan */
            --color-accent-green: #388E3C; /* Hijau Tua/Emerald untuk kesan alami */
            --color-text-dark: #FFFFFF; /* Teks Utama Putih/Terang */
            --color-text-light: #121212; /* Teks Kontras Gelap (Dipakai sedikit) */
            --color-card-bg: #1e1e1e; /* Kartu Abu-abu Gelap (Darker Gray) */
            --color-muted: #aaaaaa; /* Teks abu-abu untuk deskripsi */
            --font-modern: 'Georgia', serif; /* Font Serif elegan */
            --shadow-gold: 0 0 20px rgba(255, 215, 0, 0.6); /* Bayangan Emas */
            --shadow-subtle: 0 4px 15px rgba(0, 0, 0, 0.5); /* Bayangan Halus */
        }

        body {
            font-family: var(--font-modern);
            background-color: var(--color-primary);
            color: var(--color-text-dark); 
            /* Gradien Halus di Latar Belakang */
            background-image: radial-gradient(circle at top right, rgba(255, 215, 0, 0.05), transparent 50%),
                              radial-gradient(circle at bottom left, rgba(56, 142, 60, 0.05), transparent 50%);
        }
        
        h1, h2, h3, h4, h5, h6 {
            color: var(--color-secondary);
            font-weight: 700;
        }
        
        /* Styling Judul Bagian */
        .section-title {
            position: relative;
            padding-bottom: 10px;
            margin-bottom: 40px !important;
            text-transform: uppercase;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--color-secondary), transparent);
            border-radius: 2px;
        }
        
        /* ========================================= */
        /* === NAVBAR DAN BUTTONS === */
        /* ========================================= */
        .navbar {
            background-color: var(--color-card-bg) !important; 
            border-bottom: 1px solid #333; 
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }
        .navbar-logo {
            height: 55px;
            width: auto;
            margin-top: -5px; 
            margin-bottom: -5px; 
            filter: drop-shadow(0 0 5px var(--color-secondary)); /* Efek emas pada logo */
        }

        .nav-link {
            color: var(--color-text-dark) !important; /* Teks Navbar Putih */
            transition: color 0.3s, text-shadow 0.3s;
        }
        .nav-link:hover {
            color: var(--color-secondary) !important; 
            text-shadow: 0 0 8px var(--color-secondary);
        }
        /* Mengubah warna tombol outline untuk Admin */
        .btn-outline-success {
            color: var(--color-secondary);
            border-color: var(--color-secondary);
            transition: background-color 0.3s, color 0.3s, box-shadow 0.3s;
        }
        .btn-outline-success:hover {
            background-color: var(--color-secondary);
            color: var(--color-text-light); /* Teks gelap saat hover */
            box-shadow: var(--shadow-gold);
        }
        /* Mengubah warna tombol utama/success */
        .btn-success {
            background-color: var(--color-secondary) !important; 
            border-color: var(--color-secondary) !important;
            color: var(--color-text-light) !important; /* Teks gelap/hitam di atas emas */
            font-weight: bold;
            transition: background-color 0.3s, box-shadow 0.3s, transform 0.3s;
        }
        .btn-success:hover {
            background-color: #FFEA88 !important; /* Emas yang lebih muda saat hover */
            border-color: #FFEA88 !important;
            color: var(--color-text-light) !important; 
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.8);
            transform: translateY(-2px);
        }

        /* ========================================= */
        /* === HERO SECTION === */
        /* ========================================= */
        .hero-section {
            padding: 100px 0; /* Padding lebih besar */
            min-height: 90vh; /* Lebih menonjol */
            display: flex;
            align-items: center;
        }
        .hero-title {
            font-size: 4.5rem; /* Lebih besar */
            letter-spacing: 4px;
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.7);
        }
        .hero-subtitle {
            font-size: 2rem; 
            color: var(--color-text-dark); 
            font-style: italic;
        }
        .hero-content .accent-line { 
            background-color: var(--color-secondary) !important;
            width: 150px !important; /* Lebih panjang */
        }
        .hero-text {
            color: var(--color-muted) !important; /* Teks lebih redup */
        }
        .hero-image-clip {
            clip-path: polygon(10% 0, 100% 0, 100% 100%, 0% 100%); 
            height: 60vh;
            width: 100%;
            object-fit: cover;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.7);
            border: 4px solid var(--color-secondary); /* Border Emas */
            border-radius: 15px;
        }
        
        /* ========================================= */
        /* === ABOUT SECTION === */
        /* ========================================= */
        .about-image {
            max-height: 450px; 
            width: auto; 
            display: block; 
            margin: 0 auto; 
        }
        .lead {
            color: var(--color-secondary);
            font-size: 1.2rem;
            font-weight: 500;
        }
        .about-section p {
            color: var(--color-muted) !important; 
        }
        .about-section li {
            color: var(--color-text-dark) !important; 
        }
        /* Icon checks */
        .about-section .bi-check-circle-fill {
            color: var(--color-accent-green) !important; 
            text-shadow: 0 0 5px rgba(56, 142, 60, 0.5);
        }

        /* ========================================= */
        /* === MENU CARD (DIKECILKAN) === */
        /* ========================================= */
        .product-img {
            /* Perubahan utama: Tinggi gambar diperkecil dari 180px menjadi 120px */
            height: 120px; 
            object-fit: cover;
            border-radius: 10px 10px 0 0;
            border-bottom: 1px solid var(--color-secondary);
        }
        .card-product {
            background-color: var(--color-card-bg);
            border: 1px solid #333; 
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            border-radius: 15px;
            overflow: hidden;
            color: var(--color-text-dark); 
        }
        .card-product:hover {
            transform: scale(1.05); 
            box-shadow: var(--shadow-gold); 
            border-color: var(--color-secondary);
        }
        .card-product .card-title {
              color: var(--color-secondary);
            /* Perubahan: Ukuran judul menu diperkecil sedikit */
              font-size: 1.1rem; 
              text-transform: uppercase;
        }
        .card-product .card-body {
            /* Perubahan: Padding diperkecil */
            padding: 0.8rem 0.5rem !important; 
        }
        .card-product .card-text.text-muted {
            color: var(--color-muted) !important; 
            /* Perubahan: Ukuran deskripsi diperkecil */
            font-size: 0.8rem; 
        }
        .card-product .card-footer { 
            background: #282828; 
            border-top: 1px solid #333;
            /* Perubahan: Padding footer diperkecil */
            padding: 0.5rem !important;
        }
        .card-product .card-footer p { 
            color: var(--color-secondary) !important; 
            /* Perubahan: Ukuran harga diperkecil sedikit */
            font-size: 1.1rem !important;
            margin-bottom: 0.5rem !important;
        }
        .card-product .card-footer .btn {
            /* Perubahan: Tombol diperkecil */
            font-size: 0.8rem;
            padding: 0.2rem 0.5rem;
        }

        /* ========================================= */
        /* === CARA PESAN & TESTIMONI === */
        /* ========================================= */
        .cara-pesan-section {
            padding: 80px 0;
        }
        .cara-pesan-section .p-4 {
            background-color: var(--color-card-bg) !important;
            border: 1px solid var(--color-accent-green) !important;
            box-shadow: 0 0 15px rgba(56, 142, 60, 0.8);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            color: var(--color-text-dark); 
            border-radius: 15px;
        }
        .cara-pesan-section .p-4 h3 {
            color: var(--color-secondary);
        }
        .cara-pesan-section .p-4:hover {
              transform: translateY(-8px); 
              box-shadow: 0 0 25px rgba(56, 142, 60, 1);
        }

        .artikel-card {
            background-color: var(--color-card-bg);
            border: 1px solid #333;
            padding: 30px; 
            border-radius: 15px;
            text-align: center;
            height: 100%;
            transition: box-shadow 0.4s ease, transform 0.4s ease; 
            color: var(--color-text-dark); 
        }
        .artikel-card:hover {
              box-shadow: var(--shadow-gold); 
              transform: translateY(-8px); 
              border-color: var(--color-secondary);
        }
        .artikel-card .text-muted {
            color: var(--color-muted) !important;
        }
        .artikel-card .fw-bold {
            color: var(--color-secondary);
            text-transform: uppercase;
        }

        .foto-pengirim {
            width: 90px; 
            height: 90px; 
            object-fit: cover; 
            border-radius: 50%; 
            margin: 0 auto 15px; 
            border: 4px solid var(--color-secondary); 
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.6);
        }

        /* ========================================= */
        /* === FORM TESTIMONI === */
        /* ========================================= */
        #testimoni-form .card-header {
            background-color: var(--color-secondary) !important; /* Header Emas */
            border-bottom: 2px solid #FFEA88;
        }
        #testimoni-form .card-header h4 {
            color: var(--color-text-light); /* Judul Header Hitam */
        }
        #testimoni-form .card-header small {
            color: var(--color-text-light) !important; /* Teks kecil Header Hitam */
        }
        #testimoni-form .card {
            background-color: var(--color-card-bg); /* Latar belakang form abu-abu gelap */
            border: 1px solid #333 !important;
        }
        #testimoni-form .form-control {
            background-color: #282828; /* Input abu-abu lebih gelap */
            color: var(--color-text-dark); 
            border: 1px solid #555 !important;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        #testimoni-form .form-control:focus {
            background-color: #333;
            border-color: var(--color-secondary) !important;
            box-shadow: 0 0 5px rgba(255, 215, 0, 0.5);
            color: var(--color-text-dark);
        }
        #testimoni-form .form-label {
            color: var(--color-secondary) !important;
        }
        
        /* Styling HR yang memisahkan bagian */
        hr {
              border-color: #333 !important; 
              opacity: 0.5;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#home">
            <img src="images/logo.png" alt="Salad Sehat Logo" class="navbar-logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="#home">Home</a>
                <a class="nav-link" href="#tentang">Tentang</a>
                <a class="nav-link" href="#menu">Menu</a>
                <a class="nav-link" href="#testimoni-section">Ulasan</a> 
                <a class="nav-link" href="#pesan">Pesan</a>
                </div>
        </div>
    </div>
</nav>

<div class="container">
<?php if ($notification): ?>
    <div class="alert alert-<?php echo $notification['type']; ?> alert-dismissible fade show mt-3" role="alert" data-aos="zoom-in">
        <?php echo $notification['message']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
</div>
<div class="hero-section" id="home">
    <div class="container">
        <div class="row align-items-center">
            
            <div class="col-md-6 hero-content">
                <h1 class="hero-title" data-aos="fade-right" data-aos-duration="1000">
                    FUWERLY SALAD
                </h1>
                <h2 class="hero-subtitle" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1000">
                    Segar & Sehat, Pilihan Gaya Hidup Anda
                </h2>
                
                <div class="my-3 accent-line" style="height: 4px;" data-aos="zoom-in" data-aos-delay="400"></div>
                
                <p class="hero-text mt-4" data-aos="fade-up" data-aos-delay="600">
                    Setiap porsi Salad Sehat dibuat dari 100% bahan segar. Kami menyajikan nutrisi maksimal dengan dressing spesial tanpa pengawet.
                </p>
                
                <div class="mt-4" data-aos="fade-up" data-aos-delay="800">
                    <a href="#menu" class="btn btn-success btn-lg shadow-lg me-3">Lihat Menu</a>
                    <a href="https://wa.me/628123456789" class="btn btn-outline-success btn-lg" target="_blank">Pesan via WA</a>
                </div>
            </div>

            <div class="col-md-6">
                <img src="images/hero-img.png" class="hero-image-clip" alt="Fresh Salad Image" data-aos="zoom-in" data-aos-delay="500" data-aos-duration="1200">
            </div>
            
        </div>
    </div>
</div>

<hr class="mt-0"> 

<div class="container my-5" id="tentang">
    <h2 class="text-center section-title" data-aos="fade-up">About Salad</h2>
    <div class="row align-items-center">
        <div class="col-md-6 mb-4" data-aos="fade-right">
            <img src="images/about.jpg" class="img-fluid rounded shadow about-image" alt="Tentang Kami" style="box-shadow: 0 0 20px rgba(56, 142, 60, 0.8);">
        </div>
        <div class="col-md-6 mb-4 about-section" data-aos="fade-left">
            <p class="lead">Kami hadir dengan misi menyediakan pilihan makanan sehat, cepat saji, dan lezat untuk mendukung gaya hidup aktif Anda.</p>
            <p>Sejak didirikan pada tahun 2023, kami selalu berkomitmen menggunakan 100% bahan segar dari petani lokal dan dressing buatan sendiri tanpa pengawet.</p>
            <ul data-aos="fade-up" data-aos-delay="200">
                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Diproses higienis setiap hari.</li>
                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pilihan dressing yang variatif.</li>
                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Ramah untuk vegan dan vegetarian.</li>
            </ul>
        </div>
    </div>
</div>

<hr class="my-5"> 

<div class="container my-5" id="menu">
    <h2 class="text-center section-title" data-aos="fade-up">Menu Fuwerly Salad</h2>

    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-4">
        <?php $delay = 100; ?>
        <?php foreach ($menu_salad as $item): ?>
        <div class="col">
            <div class="card h-100 shadow-sm card-product" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                <img src="images/<?php echo htmlspecialchars($item['foto']); ?>" class="card-img-top product-img" alt="<?php echo htmlspecialchars($item['nama']); ?>"> 
                <div class="card-body p-2 text-center">
                    <h6 class="card-title fw-bold mb-1"><?php echo htmlspecialchars($item['nama']); ?></h6>
                    <p class="card-text text-muted"><?php echo htmlspecialchars($item['deskripsi']); ?></p>
                </div>
                <div class="card-footer border-0 p-2">
                    <p class="fw-bold mb-1"><?php echo htmlspecialchars($item['harga']); ?></p>
                    <a href="#pesan" class="btn btn-success btn-sm w-100">Pesan Sekarang</a>
                </div>
            </div>
        </div>
        <?php $delay += 100; ?>
        <?php endforeach; ?>
    </div>
    
    <p class="text-center mt-5" data-aos="fade-up"><small class="text-muted" style="color: var(--color-muted) !important;">Harga belum termasuk ongkir.</small></p>
</div>


<div class="cara-pesan-section" id="pesan">
    <div class="container">
        <h2 class="text-center section-title" data-aos="fade-up">Proses Pemesanan Cepat</h2>
        
        <div class="row text-center">
            <div class="col-md-4 mb-4" data-aos="flip-left">
                <div class="p-4 rounded shadow-lg h-100">
                    <h3>1. Pilih Menu</h3>
                    <p class="text-muted" style="color: var(--color-muted) !important;">Jelajahi pilihan salad segar kami. Klik pesan pada item yang Anda inginkan.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="flip-up" data-aos-delay="200">
                <div class="p-4 rounded shadow-lg h-100">
                    <h3>2. Konfirmasi WA</h3>
                    <p class="text-muted" style="color: var(--color-muted) !important;">Hubungi kami melalui WhatsApp untuk konfirmasi pesanan dan alamat pengiriman.</p>
                    <a href="https://wa.me/628123456789" class="btn btn-success mt-2" target="_blank">Chat via WhatsApp</a>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="flip-right" data-aos-delay="400">
                <div class="p-4 rounded shadow-lg h-100">
                    <h3>3. Kirim</h3>
                    <p class="text-muted" style="color: var(--color-muted) !important;">Lakukan pembayaran. Salad akan disiapkan dan dikirimkan secepatnya!</p>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="testimoni-section" id="testimoni-section">
    <div class="container">
        <h2 class="text-center section-title" data-aos="fade-up">Apa Kata Mereka?</h2>

        <div class="row">
            <?php $delay = 0; ?>
            <?php if (count($testimonies) > 0): ?>
                <?php foreach ($testimonies as $t): ?>
                    <div class="col-md-4 mb-4">
                        <div class="artikel-card shadow-sm h-100" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>" data-aos-offset="100"> 
                            <img src="images/<?php echo isset($t['foto_pengirim']) && $t['foto_pengirim'] ? htmlspecialchars($t['foto_pengirim']) : 'default.png'; ?>" 
                                 alt="Foto Pengirim" class="foto-pengirim">
                            
                            <div class="p-2">
                                <p class="fw-bold mb-1"><?php echo htmlspecialchars($t['nama_pengirim']); ?></p>
                                <hr class="my-2">
                                <p class="text-muted fst-italic" style="font-size: 0.9rem; color: var(--color-muted) !important;">"<?php echo htmlspecialchars($t['isi_testimoni']); ?>"</p>
                            </div>
                        </div>
                    </div>
                    <?php $delay += 150; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center text-muted" data-aos="fade-up" style="color: var(--color-muted) !important;">Belum ada testimoni. Jadilah yang pertama!</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="container my-5" id="testimoni-form">
    <hr class="my-5">
    <div class="row justify-content-center">
        <div class="col-md-8" data-aos="zoom-in">
            <div class="card shadow border-0">
                <div class="card-header text-white">
                    <h4 class="mb-0">Kirim Testimoni Anda!</h4>
                    <small style="color: var(--color-text-light) !important;">Beri tahu kami pengalaman Anda mencoba Salad Sehat.</small>
                </div>
                <div class="card-body">
                    <form method="POST" action="admin/create.php" enctype="multipart/form-data">
                        <input type="hidden" name="submit_testimoni" value="1">
                        <div class="mb-3">
                            <label for="nama_pengirim" class="form-label">Nama Anda</label>
                            <input type="text" class="form-control" id="nama_pengirim" name="nama_pengirim" required>
                        </div>
                        <div class="mb-3">
                            <label for="isi_testimoni" class="form-label">Isi Testimoni</label>
                            <textarea class="form-control" id="isi_testimoni" name="isi_testimoni" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="foto_pengirim" class="form-label">Foto Anda (Opsional)</label>
                            <input type="file" class="form-control" id="foto_pengirim" name="foto_pengirim" accept="image/*">
                            <small class="text-muted"></small>
                        </div>
                        <button type="submit" class="btn btn-success">Kirim Testimoni</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center py-4" style="background-color: var(--color-card-bg); color: var(--color-muted); border-top: 1px solid #333;">
    <div class="container">
        <p class="mb-0">&copy; <?php echo date("Y"); ?> fuwerly Salad. All Rights Reserved. | <span style="color: var(--color-secondary);">Elegantly Served.</span></p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1200, 
        easing: 'ease-out-cubic', 
        once: true, // Animasi hanya berjalan sekali saat di-scroll
        mirror: false 
    });
</script>
</body>
</html>

<?php
// =========================================================
// TUTUP KONEKSI DI AKHIR FILE (PENTING)
// =========================================================
if (isset($koneksi)) {
    $koneksi->close();
}
?>