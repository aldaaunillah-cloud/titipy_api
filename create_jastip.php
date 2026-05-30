<?php

include 'koneksi.php';

$nama_barang = $_POST['nama_barang'];
$deskripsi = $_POST['deskripsi'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

$query = mysqli_query(
    $koneksi,

    "INSERT INTO jastip
    (nama_barang, deskripsi, harga, stok)

    VALUES
    ('$nama_barang','$deskripsi','$harga','$stok')"
);

if ($query) {

    echo json_encode([
        "success" => true,
        "message" => "Jastip berhasil ditambahkan"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Gagal tambah jastip"
    ]);

}

?>