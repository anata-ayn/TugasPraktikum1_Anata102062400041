<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Percobaan 2 - Tipe Data & Operator</title>
</head>
<body>
    <h2> Percobaan 2: Tipe Data & Operator<h2>

    <?php
    $angka1 = 10; //tipe data integer
    $angka2 = 5;
    $teks = "PHP Programming"; //tipe data string (teks)
    $benar = true; //boolean (nilai logika: benar/salah). 
    $salah = false;

    echo "<h3>Tipe Data:</h3>"; //echo digunakan untuk menampilkan data ke browser
    echo "Integer: " . $angka1 . "<br>"; //"." (titik) digunakan untuk menggabungkan string dan variabel.
    echo "String: " . $teks . "<br>";  //berfungsi sebagai ganti baris di HTML.
    echo "Boolean: " . ($benar ? "true" : "false") . "<br>"; //tipe data true atau fals (nilai logika bener apa salah)

    echo "<h3>Operator Aritmatika:</h3>"; 
    echo "$angka1 + $angka2 = " . ($angka1 + $angka2) . "<br>"; //penjumlahan
    echo "$angka1 - $angka2 = " . ($angka1 - $angka2) . "<br>"; //pengurangan
    echo "$angka1 * $angka2 = " . ($angka1 * $angka2) . "<br>"; //perkalian
    echo "$angka1 / $angka2 = " . ($angka1 / $angka2) . "<br>"; //pembagian
    echo "$angka1 % $angka2 = " . ($angka1 % $angka2) . "<br>"; //(%) modulus sisa hasil bagi

    echo "<h3>Operator Perbandingan:</h3>";
    echo "$angka1 > $angka2: " . ($angka1 > $angka2 ? "true" : //(>)lebih besar dari
    "false") . "<br>";
    echo "$angka1 < $angka2: " . ($angka1 < $angka2 ? "true" : //(<)lebih kecil dari
    "false") . "<br>";
    echo "$angka1 == $angka2: " . ($angka1 == $angka2 ? "true" : //(==)sama dengan
    "false") . "<br>";
    ?>
</body>
</html>