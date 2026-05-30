<?php

include 'koneksi.php';

$id = $_POST['id'];

$query = mysqli_query(
    $koneksi,

    "DELETE FROM jastip
    WHERE id='$id'"
);

if ($query) {

    echo json_encode([
        "success" => true,
        "message" => "Data berhasil dihapus"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Gagal hapus data"
    ]);

}

?>