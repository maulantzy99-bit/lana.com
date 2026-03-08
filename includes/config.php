<?php
// includes/config.php

$host = 'localhost';
$username = 'root'; // Default Laragon
$password = '';     // Default Laragon (kosong)
$database = 'microhub_db'; // Ganti jika nama database Anda berbeda

// Membuat koneksi ke database
$conn = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
// echo "Koneksi berhasil!"; // Anda bisa hapus baris ini setelah dipastikan berhasil
?>