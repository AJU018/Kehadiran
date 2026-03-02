<?php
$servername = "localhost"; // biasanya localhost
$username = "root"; // username untuk pangkalan data, biasanya 'root' jika anda menggunakan Laragon
$password = ""; // kata laluan, biasanya kosong jika anda menggunakan Laragon
$dbname = "attendance_system"; // nama pangkalan data anda

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>