<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "titipy_db"
);

if (!$koneksi) {
    die("Koneksi database gagal");
}

?>