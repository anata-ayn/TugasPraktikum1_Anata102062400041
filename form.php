<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
    <style>
        body {
            font-family: Poppins, sans-serif; /*Mengatur font dan memberi warna latar belakang*/
            background-color: #fff8f0;
            margin: 0;
            padding: 0; /*menghapus jarak default dari browser supaya tampil rapi*/
        }
        .container { /* kotak pembungkus isi form.*/
            max-width: 500px; /*lebar*/
            margin: 50px auto;  /*beri jarak atas 50px, dan auto di kiri-kanan biar posisinya di tengah.*/
            background: #fff;
            padding: 25px;
            border-radius: 15px; /*sudut membulat. */
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h2 {
            color: #7b2c2c;
            text-align: center;
        }
        label { /*teks di atas input (seperti “Nama”, “NIM”, dsb). */
            font-weight: bold;
            display: block; /*biar tiap label muncul di baris baru. */
            margin-top: 10px; /*kasih jarak antar label */
        }
        input, select, button { /*Mengatur tampilan untuk semua input, dropdown, dan tombo */
            width: 100%; /*lebar */
            padding: 10px; /*jarak */
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 8px; /*sudut agak melengkung. */
            box-sizing: border-box;  /*supaya padding nggak nambah ukuran total (biar pas) */
        }
        button { /*tombol*/
            background-color: #7b2c2c;
            color: white;
            border: none;
            margin-top: 15px;
            cursor: pointer; /*kursor berubah jadi tangan saat diarahkan ke tombol.*/
            transition: 0.3s; /*efek saat warna berubah */
        }
        button:hover {
            background-color: #a13d3d;
        }
        a { /*Mengatur link “Lihat Data Mahasiswa”.*/
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #7b2c2c;
            text-decoration: none;
        }
        a:hover { /*Saat di hover muncul garis bawah. */
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah Data Mahasiswa</h2> 
        <form method="POST" action="proses.php"> <!--method="POST" :data dikirim secara tersembunyi (tidak muncul di URL).-->
                             <!--action="proses.php"data dikirim ke file proses.php untuk diproses.-->
            <label>NIM</label>
            <input type="text" name="nim" required> <!--required wajib diisi (kalau kosong, form nggak bisa dikirim).-->

            <label>Nama</label>
            <input type="text" name="nama" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Program Studi</label>
            <select name="prodi" required>
                <option value="Sistem Informasi">Sistem Informasi</option>
                <option value="Teknik Informatika">Teknik Informatika</option>
                <option value="Teknik Komputer">Teknik Komputer</option>
            </select>

            <label>Semester</label>
            <input type="number" name="semester" min="1" max="14" required>

            <button type="submit">Simpan</button> <!--Tombol untuk mengirim data ke proses.php.-->
        </form>
        <a href="proses.php">Lihat Data Mahasiswa</a> <!--Link untuk menuju halaman daftar mahasiswa (proses.php) tanpa mengisi form.-->
    </div>
</body>
</html>
