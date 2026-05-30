<?php

header("Content-Type: application/json");

include 'koneksi.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];

$query = mysqli_query(
    $koneksi,
    "INSERT INTO users
    (name, email, password, role)
    VALUES
    ('$name', '$email', '$password', '$role')"
);

if ($query) {

    echo json_encode([
        "success" => true,
        "message" => "Register berhasil"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Register gagal"
    ]);

}

?>