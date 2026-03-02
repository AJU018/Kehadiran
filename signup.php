<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Sistem Kehadiran TPP</title>
    <style>
        body {
            background: linear-gradient(135deg, #e0eafc, #cfdef3); /* Soft gradient background */
            font-family: 'Roboto', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .signup-container {
            background: linear-gradient(145deg, #ffffff, #e6e6e6); /* Light gradient background for depth */
            padding: 40px;
            border-radius: 20px; /* More rounded corners for a softer look */
            box-shadow: 20px 20px 50px rgba(0, 0, 0, 0.1), -20px -20px 50px rgba(255, 255, 255, 0.9); /* Stronger shadow for depth */
            max-width: 400px;
            width: 100%;
            text-align: center;
        }
        .signup-container img.logo {
            width: 80px; /* Set a suitable width */
            height: auto; /* Keep the aspect ratio */
            margin-bottom: 20px; /* Space below the logo */
        }
        .signup-container h2 {
            font-size: 26px;
            color: #4b0082; /* Dark purple color */
            margin-bottom: 20px;
            text-transform: uppercase; /* Uppercase for a more impactful title */
            letter-spacing: 1px; /* Slight spacing for a cleaner look */
        }
        .signup-container input {
            padding: 15px;
            font-size: 16px;
            border-radius: 10px; /* Softer corners */
            border: 1px solid #0056b3; /* Border color */
            background-color: #f9f9f9; /* Input background color */
            margin-bottom: 15px;
            width: 90%;
            transition: border-color 0.3s, box-shadow 0.3s; /* Transition for focus effect */
            box-shadow: inset 2px 2px 5px rgba(0, 0, 0, 0.1), inset -2px -2px 5px rgba(255, 255, 255, 0.7); /* Inner shadow for 3D effect */
        }
        .signup-container input:focus {
            border-color: #007bff; /* Focus border color */
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.5); /* Outer shadow on focus */
            outline: none;
        }
        .signup-container button {
            background-color: #4b0082; /* Button background color matching the heading */
            color: #ffffff;
            padding: 15px;
            border: none;
            border-radius: 10px; /* Softer corners */
            cursor: pointer;
            font-size: 16px;
            width: 98%;
            transition: background-color 0.3s, transform 0.2s; /* Added transition for scaling */
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); /* Shadow for button */
        }
        .signup-container button:hover {
            background-color: #3d0069; /* Darker shade on hover */
            transform: translateY(-2px); /* Lift effect on hover */
        }
        .footer-text {
            margin-top: 20px;
            font-size: 12px;
            color: #888; /* Footer text color */
        }
        .footer-text a {
            color: #007bff; /* Link color */
            text-decoration: none; /* No underline */
            transition: color 0.3s; /* Smooth transition */
        }
        .footer-text a:hover {
            color: #0056b3; /* Darker link color on hover */
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <img src="gambar/jata-ilp-removebg-preview.png" alt="ILP Kuala Langat JTM" class="logo"> <!-- Gantikan dengan path logo yang betul -->
        <h2>Sign Up</h2>
        <form action="register.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="No NDP" required>
            <button type="submit">Create Account</button>
        </form>
        <div class="footer-text">
            <a href="login.php">Back to Login</a>
        </div>
        <div class="footer-text">
            &copy; 2024 Institut Latihan Perindustrian Kuala Langat
        </div>
    </div>
</body>
</html>