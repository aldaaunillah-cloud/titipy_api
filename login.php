<?php

include 'koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM users 
    WHERE email='$email' 
    AND password='$password'"
);

$data = mysqli_fetch_assoc($query);

if ($data) {

    echo json_encode([
        "success" => true,
        "data" => $data
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Login gagal"
    ]);

}

?>