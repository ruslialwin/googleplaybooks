<?php
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'googleplaybooks';

    $koneksi = mysqli_connect($host, $username, $password, $database) or die ('Gagal Terhubung ke database! Terjadi Kesalahan');
?>