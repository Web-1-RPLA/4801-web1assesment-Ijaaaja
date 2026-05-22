<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            text-align: center;
        }
        h1 {
             color: #007bff;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            width: 80%;
            max-width: 600px; /* Atur sesuai kebutuhan Anda */
            margin: 20px auto; /* Menempatkan form di tengah */
        }
        input[type="text"],
        textarea {
            width: calc(100% - 22px); /* Lebar form dikurangi padding */
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        <?php 
        include 'koneksi.php';
        $sql = "SELECT * FROM anggota";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . $row['id'] . "'>" . $row['nama'] . "</option>";
            }
        } else {
            echo "<option value=''>Tidak ada Anggota</option>";
        }
        $sql = "SELECT * FROM buku";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . $row['id'] . "'>" . $row['judul'] . "</option>";
            }
        } else {
            echo "<option value=''>Tidak ada Buku</option>";
        }
        ?>
else (atau JIKA DATA TIDAK ADA) 
echo "<option value=' '>Tidak ada Anggota </option>"; 
    </style>
</head>
<body>
    <div class="container"> 
        <h1>Tambah Peminjaman Baru</h1>

        <form action="proses_tambah_peminjaman.php" method="POST">
            <label for="id_anggota">Anggota:</label>
            <select name="id_anggota" id="id_anggota">
                <option value="">Pilih Anggota</option>
         
            </select><br/><br/>

            <label for="id_buku">Buku:</label>
            <select name="id_buku" id="id_buku">
                <option value="">Pilih Buku</option>
             
            </select><br/><br/>

            <label for="tanggal_peminjaman">Tanggal Peminjaman:</label>
            <input type="date" name="tanggal_peminjaman" id="tanggal_peminjaman" /><br/><br/>


            <input type="submit" value="Simpan" />
        </form>
    </div>
</body>
</html>
