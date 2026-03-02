<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$database = "attendance_system";

// Sambung ke pangkalan data
$conn = new mysqli($servername, $username, $password, $database);

// Semak sambungan
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $query = "INSERT INTO login (username, password) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $user, $pass);

    if ($stmt->execute()) {
        echo "Pendaftaran berjaya!";
        header("Location: login.php");
    } else {
        echo "Ralat: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>