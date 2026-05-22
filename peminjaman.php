<html>
<head>
    <style>
        header {
            background-color: #28a745; 
            color: #fff; 
            padding: 20px 0; 
            text-align:center;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #4e4a4a;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            color: #000000;
        }
        .Home-button {
            display: inline-block;
            padding: 10px 20px;
            margin: 20px auto;
            background-color: #28a745;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            font-size: 18px;
            border: 2px solid #28a745;
            text-align: center;
            max-width: 200px;
        }

        .Home-button:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

                .tambah-peminjaman-button {
            display: inline-block;
            padding: 10px 20px;
            margin: 20px auto;
            background-color: #28a745;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            font-size: 18px;
            border: 2px solid #28a745;
            text-align: center;
            max-width: 200px;
        }

        .tambah-peminjaman-button:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #28a745;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #28a745;
        }

        .empty-message {
            text-align: center;
            margin-top: 20px;
            color: #555;
        }

        /* Styling Tombol Action */
        .hapus-btn {
            color: red;
            text-decoration: none;
            font-weight: bold;
            margin-left: 10px;
        }

        .edit-btn {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }
        
        .edit-btn:hover {
            text-decoration: underline;
        }
    </style>
    <title> 4901 607062500011 Fahriza Ady Pradana </title> 

</head>

<body>

    <header>
        <h1>Perpustakaan D3 RPLA Telkom University</h1>
        <title> 4901 607062500011 Fahriza Ady Pradana </title> 
    </header>

<h1>DATA PEMINJAM</h1>
<title> 4901 607062500011 Fahriza Ady Pradana </title> 

<center> 
       <a href="index.php" class="Home-button">
        Home
    </a>
    <a href="tambah_peminjaman.php" class="tambah-peminjaman-button">
        Tambah Peminjaman
    </a>


</center>

<?php
require_once "koneksi.php";

$sql = "SELECT * FROM buku ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) > 0) {
?>

<table>
    <tr>
        <th>ID</th>
        <th>Kode Buku</th>
        <th>Judul Buku</th>
        <th>Pengarang</th>
        <th>Tahun Terbit</th>
        <th>Stok</th>
        <th>Action</th>
    </tr>

    <?php
    $nomor = 0;
    while ($row = mysqli_fetch_array($result)) {
        $nomor++;
    ?>
<label>Anggota :</label></br> 
<select id=”Anggota ” name=”id_Anggota ”> 

    <tr>
        <td><?php echo $nomor; ?></td>
        <td><?php echo $row['kode_buku']; ?></td>
        <td><?php echo $row['judul']; ?></td>
        <td><?php echo $row['pengarang']; ?></td>
        <td><?php echo $row['tahun_terbit']; ?></td>
        <td><?php echo $row['jumlah_stok']; ?></td>
        <td>
            <a href="edit_buku.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
            <a href="hapus_buku.php?id=<?php echo $row['id']; ?>" class="hapus-btn" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
        </td>
    <?php
    }
    ?>
</table>

<?php
} else {
    echo '<div class="empty-message">Data tabel atau buku kosong</div>';
}
?>

</body>
</html>