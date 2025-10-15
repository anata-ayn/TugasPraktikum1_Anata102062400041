<?php
session_start(); //digunakan untuk mengakses data mahasiswa yang sudah tersimpan di session.
$index = $_GET['index']; //mengambil nilai index mahasiswa
$mahasiswa = $_SESSION['mahasiswa'][$index]; //mengambil data mahasiswa sesuai index tersebut dan menyimpannya dalam variabel $mahasiswa

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['mahasiswa'][$index] = [
        "nim" => $_POST['nim'],
        "nama" => $_POST['nama'],
        "email" => $_POST['email'],
        "prodi" => $_POST['prodi'],
        "semester" => $_POST['semester']
    ];
    header("Location: proses.php"); //setelah data diperbarui, pengguna dialihkan kembali ke halaman daftar mahasiswa.
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <style>
        body {
            font-family: Poppins, sans-serif;
            background-color: #fff8f0;
        }
        .container { /*membuat kotak putih di tengah halama */
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h2 {
            color: #7b2c2c;
            text-align: center;
        }
        label { font-weight: bold; margin-top: 10px; display: block; }
        input, select, button {
            width: 100%; padding: 10px; margin-top: 5px;
            border-radius: 8px; border: 1px solid #ddd;
        }
        button {
            background: #7b2c2c; color: white; border: none;
            margin-top: 15px; cursor: pointer; transition: 0.3s;
        }
        button:hover { background: #a13d3d; }
        a { text-decoration: none; color: #7b2c2c; display: block; text-align: center; margin-top: 15px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Data Mahasiswa</h2> 
    <form method="POST">
        <label>NIM</label>
        <input type="text" name="nim" value="<?= $mahasiswa['nim'] ?>">

        <label>Nama</label>
        <input type="text" name="nama" value="<?= $mahasiswa['nama'] ?>">

        <label>Email</label>
        <input type="email" name="email" value="<?= $mahasiswa['email'] ?>">

        <label>Prodi</label>
        <input type="text" name="prodi" value="<?= $mahasiswa['prodi'] ?>">

        <label>Semester</label>
        <input type="number" name="semester" value="<?= $mahasiswa['semester'] ?>">

        <button type="submit">Simpan Perubahan</button>
    </form>
    <a href="proses.php">Kembali</a>
</div>
</body>
</html>