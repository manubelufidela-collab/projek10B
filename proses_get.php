<!DOCTYPE html>
<html>
<head>
    <title>Hsil Input GET</title>
</head>
<body>
    
<h2>Data yang Dikirim dengan Metode GET</h2>
<?php
    echo "NIM : " . $_GET['nim'] . "<br>";
    echo "Nama : " . $_GET['nama'] . "<br>";
    echo "Tempat Lahir : " . $_GET['tempat_lahir'] . "<br>";
    echo "Tanggal Lahir : " . $_GET['tanggal_lahir'] . "<br>";
    echo "Alamat : " . $_GET['alamat'] . "<br>";

    /*---- Menampilkan Kota Menggunakan IF ---- */
    $kota = $_GET['kota'];

    if ($kota == "Semarang") {
        echo "Kota : Semarang<br>";
    }elseif ($kota == "Solo") {
        echo "Kota : solo<br>";
    }elseif ($kota == "Salatiga") {
        echo "Kota : salatiga<br>";
    }elseif ($kota == "Kudus") {
        echo "Kota : kudus<br>";
    }else{
        echo "Kota : Pekalongan<br>";
    }

    /* ---- Menampilkan Jenis Kelamin menggunakan IF --- */
    $jk = $_GET['jk'];

    if ($jk == "Laki-Laki"){
        echo "Jenis Kelamin : laki-laki<br>";
    }else {
        echo "Jenis Kelamin : Perempuan<br>";
    }

    echo "Email : " . $_GET['email'] . "<br>";

    /* ---- Tambahan data baru ---- */
    echo "No HP : " . $_GET['no_hp'] . "<br>";
    echo "Umur : " . $_GET['umur'] . "<br>";

    /* ---- Status ---- */
    $status = $_GET['status'];
    echo "Status : " . $status . "<br>";

    /* ---- Hobi (bisa lebih dari satu) ---- */
    if (!empty($_GET['hobi'])) {
        echo "Hobi : ";
        foreach ($_GET['hobi'] as $h) {
            echo $h . ", ";
        }
        echo "<br>";
    } else {
        echo "Hobi : Tidak ada<br>";
    }
?>
</body>
</html>