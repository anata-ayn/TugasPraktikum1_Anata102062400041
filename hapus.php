<?php
session_start(); //untuk mengakses data mahasiswa yang tersimpan di dalam session.
$index = $_GET['index']; //mengambil nilai index dari URL
//Index ini menunjukkan posisi data mahasiswa di dalam array session yang akan dihapus.
//misal, index = 0 berarti data mahasiswa pertama, index = 1 berarti mahasiswa kedua, dan seterusnya.
unset($_SESSION['mahasiswa'][$index]);  //unset() = menghapus elemen array tertentu berdasarkan index
//index yang dipilih dari array $_SESSION['mahasiswa'].
$_SESSION['mahasiswa'] = array_values($_SESSION['mahasiswa']); //setelah data dihapus dengan unset(), 
//index array bisa menjadi tidak berurutan (misalnya, 0, 1, 3, .
//untuk menyusun ulang index array agar kembali berurutan (0, 1, 2, …). digunakan array_values()
header("Location: proses.php"); //setelah menghapus pengguna dialihkan kembali ke halaman proses.php
exit; //menghentikan eksekusi kode agar tidak ada perintah lain
?>
