<?php

include 'koneksi.php';

$id = $_POST['id'];
$nama_barang = $_POST['nama_barang'];
$deskripsi = $_POST['deskripsi'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

$query = mysqli_query(
    $koneksi,

    "UPDATE jastip SET
    nama_barang='$nama_barang',
    deskripsi='$deskripsi',
    harga='$harga',
    stok='$stok'

    WHERE id='$id'"
);

if ($query) {

    echo json_encode([
        "success" => true,
        "message" => "Data berhasil diupdate"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Gagal update data"
    ]);

}

?>