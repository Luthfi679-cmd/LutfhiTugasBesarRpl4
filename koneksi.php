<?php

$host = "127.0.0.1"; //nama server yang kita gunakan
$username = "root"; //username atau akun pengguna
$pass = ""; //password pengguna
//untuk database disesuaikan dengan nama database yang kalian akan gunakan
$database = "luthfi_tugasbesar";

//perintah untuk menghubungkan database yang kita gunakan dengan project PHP kita
$koneksi = mysqli_connect($host, $username, '', $database, 3306);

//untuk mengecek apakah koneksi kedatabasenya berhasil atau gagal
if (!$koneksi) {
    die("koneksi kedatabase gagal" . mysqli_connect_error());
} else {
    //echo "koneksi kedatabase berhasil";
}