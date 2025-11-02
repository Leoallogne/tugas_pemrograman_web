<?php
// Ubah sesuai setting MAMP/XAMPP kamu
$host = "localhost";
$user = "root";
$pass = "root"; // kosongkan jika pakai MAMP / default XAMPP
$db   = "tugas_php";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
