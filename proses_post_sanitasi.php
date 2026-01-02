<?php

// fungsi sanitasi
function bersihkan ($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

$nim              = bersihkan($_POST['nim']);
$nama             = bersihkan($_POST['nama']);
$umur             = bersihkan($_POST['umur']);
$tempat_lahir     = bersihkan($_POST['tempar_lahir']);
$tanggal_lahir    = bersihkan($_POST['tanggal_lahir']);
$no_hp            = bersihkan($_POST['no_hp']);
$alamat           = bersihkan($_POST['alamat']);
$email            = bersihkan($_POST['email']);

// sanitasi kota
$kota = bersihkan($_POST['kota']);

// sanitasi jenis kelamin (radio)
$jk = isset($_POST['jk']) ? bersihkan ($_POST['jk']) : "-";

// sanitasi chekbox hobi
$hobi_list = [];
if (!empty($_POST['hobi'])) {
    foreach ($_POST['hobi']as $h){
        $hobi_list[] = bersihkan($h);
    }
}
$hobi_output = implode(",", $hobi_list);

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <tittle>Hasil Data POST</tittle>
    </head>
<body>
    <h2> Hasil Input Data Mahasiswa (Metode POST)</h2>

    <p><b>NIM:</b> <?= $nim ?></P>
    <p><b>Nama:</b> <?= $nama ?></P>
    <p><b>Umur:</b> <?= $umur ?></P>
    <p><b>Tempat_lahir:</b> <?= $tempat_lahir ?></P>
    <p><b>Tanggal_Lahir:</b> <?= $tanggal_lahir ?></P>
    <p><b>No HP:</b> <?= $no_hp ?></P>
    <p><b>Alamat:</b> <?= $alamat ?></P>

    <p><b>Kota:</b>
       <?php
       if ($kota == "Semarang") echo "Semarang";
       elseif ($kota == "Solo") echo "Solo";
       elseif ($kota == "Brebes") echo "Brebes";
       elseif ($kota == "Kudus") echo "Kudus";
       elseif ($kota == "Demak") echo "Demak";
       else echo "Salatiga";
