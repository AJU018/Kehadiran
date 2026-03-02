<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'attendance_system');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get username and current date
$username = $_SESSION['username'];
$date = date('Y-m-d');
$current_time = date('H:i:s');

// Check if attendance already exists for today
$stmt = $conn->prepare("SELECT * FROM kehadiran WHERE username = ? AND DATE(date) = ?");
$stmt->bind_param("ss", $username, $date);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Attendance already recorded for today
    echo "<script>alert('pelajar telah scan.'); window.location.href = 'index.php';</script>";
} else {
    // Record attendance
    $time_slot = $current_time; // Current time
    $status = ($current_time > '08:00:00') ? 'Late' : 'On Time'; // Determine status

    $insert_stmt = $conn->prepare("INSERT INTO kehadiran (username, date, time_slot, status) VALUES (?, ?, ?, ?)");
    $insert_stmt->bind_param("ssss", $username, $date, $time_slot, $status);
    if ($insert_stmt->execute()) {
        echo "<script>alert('Kehadiran telah direkod.'); window.location.href = 'lihatkehadiran.php';</script>";
    } else {
        echo "<script>alert('Ralat semasa merakam kehadiran. Sila cuba lagi.'); window.location.href = 'scan.php';</script>";
    }
}

$stmt->close();
$conn->close();
?>
