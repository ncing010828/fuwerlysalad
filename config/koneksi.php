<?php
// Pengaturan Koneksi Database
$host = 'localhost';      // Ganti jika host Anda berbeda
$user = 'root';           // Ganti dengan username database Anda
$pass = '';               // Ganti dengan password database Anda
$db = 'ujilevel';         // Nama database yang kita buat

// Buat koneksi MySQLi
$koneksi = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($koneksi->connect_error) {
    // Hentikan eksekusi script dan tampilkan error
    die("Koneksi ke database gagal: " . $koneksi->connect_error);
}
?>