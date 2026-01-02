<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input POST</title>
</head>
<body>

<h2>Data yang Dikirim dengan Metode POST</h2>

<?php
    
    echo "NIM : " . $_POST['nim'] . "<br>";
    echo "Nama : " . $_POST['nama'] . "<br>";
    echo "Tempat Lahir : " . $_POST['tempat_lahir'] . "<br>";
    echo "Tanggal Lahir : " . $_POST['tanggal_lahir'] . "<br>";
    echo "Alamat : " . $_POST['alamat'] . "<br>";

    /* ---- Menampilkan Kota ---- */
    $kota = $_POST['kota'];

    if ($kota == "Semarang") {
        echo "Kota : Semarang<br>";
    } elseif ($kota == "Solo") {
        echo "Kota : Solo<br>";
    } elseif ($kota == "Salatiga") {
        echo "Kota : Salatiga<br>";
    } elseif ($kota == "Kudus") {
        echo "Kota : Kudus<br>";
    } else {
        echo "Kota : Pekalongan<br>";
    }

    /* ---- Jenis Kelamin ---- */
    $jk = $_POST['jk'];

    if ($jk == "Laki-laki") {
        echo "Jenis Kelamin : Laki-laki<br>";
    } else {
        echo "Jenis Kelamin : Perempuan<br>";
    }

    echo "Email : " . $_POST['email'] . "<br>";
    echo "No HP : " . $_POST['no_hp'] . "<br>";
    echo "Umur : " . $_POST['umur'] . "<br>";

    /* ---- Status ---- */
    echo "Status : " . $_POST['status'] . "<br>";

    /* ---- Hobi (bisa lebih dari satu) ---- */
    if (!empty($_POST['hobi'])) {
        echo "Hobi : ";
        foreach ($_POST['hobi'] as $h) {
            echo $h . ", ";
        }
        echo "<br>";
    } else {
        echo "Hobi : Tidak ada<br>";
    }

?>
</body>
</html>
