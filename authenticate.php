<?php
session_start();
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM login WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (md5($password) == $user['password']) {
            $_SESSION['username'] = $user['username'];
            header('Location: index.php');
            exit();
        } else {
            header('Location: login.php?error=Kata laluan salah. Sila cuba lagi.');
            exit();
        }
    } else {
        header('Location: login.php?error=Nama pengguna tidak ditemui.');
        exit();
    }

    $stmt->close();
}

$conn->close();
?>
