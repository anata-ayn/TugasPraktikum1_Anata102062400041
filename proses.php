<?php
session_start();

// buat array kosong kalau belum ada data
if (!isset($_SESSION['mahasiswa'])) { //session_start() untuk memulai atau melanjutkan sesi yang sedang aktif.
    $_SESSION['mahasiswa'] = []; //$_SESSION['mahasiswa'] tempat penyimpanan sementara data mahasiswa.
}

//memeriksa apakah halaman menerima data dengan metode POST.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $baru = [
        "nim" => $_POST['nim'],
        "nama" => $_POST['nama'],
        "email" => $_POST['email'],
        "prodi" => $_POST['prodi'],
        "semester" => $_POST['semester']
    ]; //Jika iya, maka data dari form (nim, nama, email, prodi, dan semester) dimasukkan ke dalam array $baru.
    $_SESSION['mahasiswa'][] = $baru; //kemudian disimpan ke dalam $_SESSION['mahasiswa'] agar bisa ditampilkan di tabel.
}

$mahasiswa = $_SESSION['mahasiswa']; //mengambil data mahasiswa yang sudah tersimpan sebelumnya dari session agar dapat ditampilkan di halaman.
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
    <style>
        body {
            font-family: Poppins, sans-serif;
            background-color: #fff8f0;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            padding: 25px 35px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h2 {
            color: #7b2c2c;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            table-layout: fixed; /* biar kolom tidak melebar */
        }

        th, td {
            border-bottom: 1px solid #eee;
            padding: 10px;
            text-align: center;
            word-wrap: break-word;
        }

        th {
            background-color: #7b2c2c;
            color: white;
        }

        tr:hover {
            background-color: #f9e4df;
        }

        /* kolom aksi dikasih lebar tetap */
        th:last-child,
        td.aksi {
            width: 120px;
        }

        td.aksi {
            text-align: center;
            overflow: hidden; /* cegah tombol keluar */
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            flex-wrap: nowrap;
        }

        a.btn {
            background-color: #7b2c2c;
            color: white;
            padding: 5px 9px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            transition: 0.3s;
            display: inline-block;
            box-sizing: border-box;
        }

        a.btn:hover {
            background-color: #a13d3d;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
        }

        .footer a {
            color: #7b2c2c;
            text-decoration: none;
            font-weight: bold;
        }

        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container"> <!--membuat kotak utama yang membungkus seluruh isi halaman.-->
    <h2>Daftar Mahasiswa</h2> 

    <?php if (empty($mahasiswa)): ?> <!--memeriksa apakah ada data di dalam session.-->
        <p style="text-align:center;">Belum ada data mahasiswa.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Prodi</th>
                <th>Semester</th>
                <th>Aksi</th> <!--Kolom “Aksi” berisi tombol Edit dan Hapus untuk mengelola data mahasiswa.-->
            </tr>

            <?php foreach($mahasiswa as $i => $mhs): ?> <!--menampilkan setiap data mahasiswa yang tersimpan di dalam session.-->
                <tr>
                    <td><?= $i+1 ?></td> <!--$i+1 digunakan untuk menampilkan nomor urut mahasiswa (dimulai dari 1)-->
                    <td><?= $mhs['nim'] ?></td>
                    <td><?= $mhs['nama'] ?></td>
                    <td><?= $mhs['email'] ?></td>
                    <td><?= $mhs['prodi'] ?></td>
                    <td><?= $mhs['semester'] ?></td>
                    <td class="aksi">
                        <div class="action-buttons">
                            <a href="edit.php?index=<?= $i ?>" class="btn">Edit</a> <!--ke file edit.php dan membawa indeks data mahasiswa yang ingin diubah.-->
                            <a href="hapus.php?index=<?= $i ?>" class="btn" style="background:#a13d3d;" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
                            <!--onclick="return confirm('Yakin mau hapus?')" digunakan untuk menampilkan pesan konfirmasi sebelum data benar-benar dihapus.-->
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <div class="footer">
        <a href="form.php">+ Tambah Mahasiswa Baru</a> <!--kembali ke halaman form.php-->
    </div>
</div>
</body>
</html>