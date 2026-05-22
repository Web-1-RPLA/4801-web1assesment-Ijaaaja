<?php

require_once "koneksi.php";

if (!isset($_POST['nama'])) {

    echo "<p>Nama tidak boleh kosong.</p>";
    exit();

}

if (!isset($_POST['nim_nip'])) {

    echo "<p>NIM/NIP tidak boleh kosong.</p>";
    exit();

}

if (!isset($_POST['jurusan_prodi'])) {

    echo "<p>Jurusan/Prodi tidak boleh kosong.</p>";
    exit();

}

if (!isset($_POST['no_telepon'])) {

    echo "<p>No Telepon tidak boleh kosong.</p>";
    exit();

}

$sql = "UPDATE anggota SET
        nama='$_POST[nama]',
        nim_nip='$_POST[nim_nip]',
        jurusan_prodi='$_POST[jurusan_prodi]',
        no_telepon='$_POST[no_telepon]'
        WHERE id=$_POST[id]";

if (mysqli_query($conn, $sql)) {

    header("refresh: 3; url=index.php");

    echo "<p>Data berhasil disimpan.</p>";

} else {

    echo "<p>Ups, data gagal disimpan :(</p>";

}

?>