<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Sistem Kehadiran TPP</title>
    <style>
        body {
            background: linear-gradient(135deg, #e0eafc, #cfdef3); /* Soft gradient background for realism */
            font-family: 'Roboto', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .forgot-container {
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

        .forgot-form {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .forgot-form h2 {
            font-size: 24px; /* Slightly increased font size */
            margin-bottom: 20px;
            color: #4b0082; /* Dark purple color */
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .forgot-form form {
            display: flex;
            flex-direction: column;
            width: 100%;
            max-width: 300px;
            gap: 15px; /* Increased gap */
        }

        .input-container {
            width: 100%; /* Ensure full width for the input */
        }

        .forgot-form input {
            padding: 12px; /* Padding for input */
            font-size: 16px;
            border-radius: 10px;
            border: 1px solid #0056b3; /* Border color */
            background-color: #f9f9f9; /* Input background color */
            transition: border-color 0.3s, box-shadow 0.3s;
            box-shadow: inset 2px 2px 5px rgba(0, 0, 0, 0.1), inset -2px -2px 5px rgba(255, 255, 255, 0.7); /* Inner shadow for 3D effect */
            width: 9u%; /* Set to full width */
        }

       .forgot-form input:focus {
            border-color: #007bff; /* Focus border color */
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
            outline: none;
        }

        .forgot-form .button1 {
            background-color: #4b0082; /* Button background color matching the heading */
            color: #ffffff;
            padding: 12px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            width: 100%; /* Ensure full width for button */
            transition: background-color 0.3s, transform 0.2s; /* Added transition for scaling */
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); /* Shadow for button */
        }

        .forgot-form .button1:hover {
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
    <div class="forgot-container">
        <div class="forgot-form">
            <img src="gambar/jata-ilp-removebg-preview.png" alt="ILP Kuala Langat JTM" class="logo"> <!-- Replace with the actual path to your image -->
            <h2>Lupa Kata Laluan</h2>
            <?php if (isset($_GET['error'])): ?>
                <div class="error"><?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>
            <form action="send_reset_link.php" method="POST">
                <div class="input-container">
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <button type="submit" class="button1">Hantar Pautan Reset</button>
            </form>
            <div class="footer-text">
                &copy; 2024 Institut Latihan Perindustrian Kuala Langat
            </div>
        </div>
    </div>
</body>
</html>
