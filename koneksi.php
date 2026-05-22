<?php
// Informasi koneksi database
$servername = "localhost";
$username = "root"; // Ganti dengan username database Anda
$password = "root"; // Ganti dengan password database Anda
$database = "perpustakaan"; // Ganti dengan nama database Anda
$port = 3307;

// Membuat koneksi ke database
$conn = mysqli_connect($servername, $username, $password, $database, $port);

// Memeriksa koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
