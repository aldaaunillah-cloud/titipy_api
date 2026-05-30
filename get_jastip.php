<?php

include 'koneksi.php';

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM jastip"
);

$data = [];

while ($row = mysqli_fetch_assoc($query)) {

    $data[] = $row;

}

echo json_encode([
    "success" => true,
    "data" => $data
]);

?>