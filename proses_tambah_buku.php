<?php
require_once "koneksi.php";

if (!isset($_POST['kode_buku']) ) {
    echo "<p>Kode Buku tidak boleh kosong. </p>";
    exit();

}
if (!isset($_POST['judul'])) {
    echo "<p>Judul Buku tidak boleh kosong. </p>";
    exit();
}
if (!isset($_POST['pengarang'])) {
    echo "<p>Pengarang tidak boleh kosong. </p>";
    exit();
}
if (!isset($_POST['tahun_terbit'])) {
    echo "<p>Tahun Terbit tidak boleh kosong. </p>";
    exit();
}
if (!isset($_POST['jumlah_stok'])) {
    echo "<p>Stok tidak boleh kosong. </p>";
    exit();
}

$sql = "INSERT INTO buku (kode_buku, judul, pengarang, tahun_terbit, jumlah_stok) VALUES ('$_POST[kode_buku]', '$_POST[judul]', '$_POST[pengarang]', '$_POST[tahun_terbit]', '$_POST[jumlah_stok]')";
if (mysqli_query($conn, $sql)) {
    header ("refresh:3;url=buku.php");
    echo "<p>Data berhasil disimpan. </p>";
}
else {
    echo "<p>Ups, data gagal disimpan : (</p>";
}
?>