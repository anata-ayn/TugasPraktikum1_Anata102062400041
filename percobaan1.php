<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Percobaan 1 - Heloo Word</title>
    <style>
        .cointer {
            background: #fff;
            border-radius: 10px;
            box-shadow: ;
        }
    </style>
</head>
<body>
    <div class="container"></div>
    
    <h2>Percobaan 1: Hello World & Variabel</h2>

    <?php
    echo "<h3>Hello World!</h3>"; //echo digunakan untuk menampilkan teks ke browser.
    echo "Selamat datang di dunia PHP<br>";  //<br> artinya “break line” atau ganti baris di HTML.

    $nama = "Anata Budi Ayuni"; //$ variable harus diawali ($) biar kepanggil
    $nim = "102062400041";
    $prodi = "Sistem Informasi";
    $ipk = 3.95; //Nilai bisa berupa string (teks dalam tanda kutip) atau angka (tanpa kutip).

    echo "<hr>"; //buat spasi atau ada jarak
    echo "<b>Biodata Mahasiswa:</b><br>";
    echo "Nama: " . $nama . "<br>"; //menampilkan isi variable nama (echo buat manggil)
    echo "NIM: " . $nim . "<br>"; //Tanda titik (.) digunakan untuk menggabungkan string dengan variabel.
    echo "Prodi: " . $prodi . "<br>";
    echo "IPK: " . $ipk . "<br>";
    ?>
    </div>
</body>
</html>