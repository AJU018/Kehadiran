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

// Semak jika ada mesej ralat
$error_message = '';
if (isset($_GET['error'])) {
    $error_message = htmlspecialchars($_GET['error']);
}

// Proses borang login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Dapatkan hashed password dari pangkalan data
    $query = "SELECT password FROM login WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($hashed_password);
        $stmt->fetch();

        // Semak kata laluan
        if (password_verify($pass, $hashed_password)) {
            // Kata laluan betul, set sesi
            $_SESSION['username'] = $user;
            header("Location: index.php"); // Redirect to your main page
            exit();
        } else {
            header("Location: login.php?error=Kata%20laluan%20salah.%20Sila%20cuba%20lagi.");
            exit();
        }
    } else {
        header("Location: login.php?error=Nama%20pengguna%20tidak%20ditemui.");
        exit();
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Kehadiran TPP</title>
    <style>
        body {
            background: linear-gradient(135deg, #e0eafc, #cfdef3); /* Soft gradient background for realism */
            font-family: 'Roboto', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            position: relative; /* To position the image absolutely */
        }

        .login-container {
            background: linear-gradient(145deg, #ffffff, #e6e6e6); /* Light gradient background for depth */
            padding: 30px;
            border-radius: 20px;
            box-shadow: 20px 20px 50px rgba(0, 0, 0, 0.1), -20px -20px 50px rgba(255, 255, 255, 0.9); /* Stronger shadow for depth */
            max-width: 400px; /* Increased max-width */
            width: 100%;
            position: relative;
            overflow: hidden; /* To contain the shadow */
        }

        .logo {
            width: 80px; /* Set a suitable width */
            height: auto; /* Keep the aspect ratio */
            margin-bottom: 20px; /* Space below the logo */
        }

        .login-form {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .login-form h2 {
            font-size: 24px; /* Slightly increased font size */
            margin-bottom: 20px;
            color: #4b0082; /* Dark purple color */
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .login-form form {
            display: flex;
            flex-direction: column;
            width: 100%;
            max-width: 300px;
            gap: 15px; /* Increased gap */
        }

        .login-form input {
            padding: 12px; /* Increased padding */
            font-size: 16px;
            border-radius: 10px;
            border: 1px solid #0056b3; /* Border color */
            background-color: #f9f9f9; /* Input background color */
            transition: border-color 0.3s, box-shadow 0.3s;
            box-shadow: inset 2px 2px 5px rgba(0, 0, 0, 0.1), inset -2px -2px 5px rgba(255, 255, 255, 0.7); /* Inner shadow for 3D effect */
        }

        .login-form input:focus {
            border-color: #007bff; /* Focus border color */
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
            outline: none;
        }

        .login-form .button1 {
            background-color: #4b0082; /* Button background color matching the heading */
            color: #ffffff;
            padding: 12px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s, transform 0.2s; /* Added transition for scaling */
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); /* Shadow for button */
        }

        .login-form .button1:hover {
            background-color: #3d0069; /* Darker shade on hover */
            transform: translateY(-2px); /* Lift effect on hover */
        }

        .login-form .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            margin-top: 10px;
        }

        .login-form .form-options label {
            display: flex;
            align-items: center;
        }

        .login-form .form-options input[type="checkbox"] {
            margin-right: 5px;
        }

        .login-form .form-options a {
            color: #4b0082; /* Link color matching the heading */
            text-decoration: none;
            transition: color 0.3s;
        }

        .login-form .form-options a:hover {
            color: #3d0069; /* Darker shade on hover */
        }

        .divider {
            display: flex;
            align-items: center;
            width: 74%;
            margin: 15px 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background-color: #4b0082; /* Line color matching the heading */
        }

        .divider span {
            margin: 0 10px;
            color: #888; /* Text color for 'or' */
            font-size: 14px;
        }

        .signup-button {
            background-color: #4b0082; /* Sign Up button color matching the heading */
            color: #ffffff;
            padding: 12px; /* Increased padding */
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            width: 75%; /* Ensure full width */
            text-align: center;
            transition: background-color 0.3s, transform 0.2s; /* Added transition for scaling */
            margin-top: 10px; /* Added margin for spacing */
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); /* Shadow for button */
        }

        .signup-button:hover {
            background-color: #3d0069; /* Darker shade on hover */
            transform: translateY(-2px); /* Lift effect on hover */
        }

        .footer-text {
            margin-top: 10px;
            font-size: 12px;
            color: #888; /* Footer text color */
        }

        .error {
            color: red; /* Error message color */
            margin-top: 10px;
        }
    </style>
</head>
<body>
<div class="login-container">
        <div class="login-form">
            <img src="gambar/jata-ilp-removebg-preview.png" alt="ILP Kuala Langat JTM" class="logo">
            <h2>SISTEM KEHADIRAN KE BENGKEL TPP</h2>
            <?php if ($error_message): ?>
                <div class="error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            <form action="" method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="No NDP" required>
                <div class="form-options">
                    <label>
                        <input type="checkbox" name="remember">
                        Remember me
                    </label>
                    <a href="contactus.php">Contact Us</a> <!-- Changed the link to 'contact_us.php' -->
                </div>
                <button type="submit" class="button1">Login</button>
            </form>
            <div class="divider">
                <span>Or</span>
            </div>
            <button class="signup-button" onclick="window.location.href='signup.php'">Sign Up</button>
            <div class="footer-text">© 2024 Institut Latihan Perindustrian Kuala Langat</div>
        </div>
    </div>
    </div>
</body>
</html>