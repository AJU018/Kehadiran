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

// Proses permintaan reset kata laluan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // Semak jika email wujud
    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Generate unique token for password reset
        $token = bin2hex(random_bytes(50));
        
        // Store token in database for later validation (this could also be a separate table)
        $query = "UPDATE users SET reset_token = ? WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $token, $email);
        $stmt->execute();
        
        // Create reset link (update with your actual domain)
        $reset_link = "http://yourdomain.com/reset_password.php?token=" . $token;

        // Send email to user (this is a basic example, use a mail library for production)
        $subject = "Password Reset Request";
        $message = "To reset your password, please click the link below:\n" . $reset_link;
        mail($email, $subject, $message);

        // Redirect or show a success message
        header("Location: forgot_password.php?success=Link%20reset%20telah%20dihantar%20ke%20email%20anda.");
        exit();
    } else {
        header("Location: forgot_password.php?error=Email%20tidak%20ditemui.");
        exit();
    }

    $stmt->close();
}

$conn->close();
?>
