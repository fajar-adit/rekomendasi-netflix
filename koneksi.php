<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "rekomendasi_netflix"
);

if (!$conn) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

// echo "Koneksi berhasil";

?>