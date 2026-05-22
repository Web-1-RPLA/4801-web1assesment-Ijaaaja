<?php

require_once "koneksi.php";

$sql = "SELECT * FROM anggota WHERE id=$_GET[id]";

$result = mysqli_query($conn, $sql);

$data = mysqli_fetch_array($result);

?>

<html>

<head>

    <style>

        body {

            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;

        }

        .container {

            width: 500px;
            margin: 50px auto;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);

        }

        h2 {

            text-align: center;
            color: blue;

        }

        input[type=text],
        textarea {

            width: 100%;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;

        }

        .btn {

            text-align: center;

        }

        button {

            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;

        }

        button:hover {

            background-color: #0056b3;

        }

    </style>

</head>

<body>

<div class="container">

    <h2>Edit Anggota</h2>
    <form action="proses_edit_anggota.php" method="POST">

        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

        Nama Lengkap
        <input type="text" name="nama" value="<?php echo $data['nama']; ?>" />

        NIM/NIP
        <input type="text" name="nim_nip" value="<?php echo $data['nim_nip']; ?>" />

        Jurusan/Prodi
        <input type="text" name="jurusan_prodi" value="<?php echo $data['jurusan_prodi']; ?>" />

        No Telepon
        <input type="text" name="no_telepon" value="<?php echo $data['no_telepon']; ?>" />

        <div class="btn">
            <button type="submit">Simpan</button>
        </div>

</div>

</body>
</html>