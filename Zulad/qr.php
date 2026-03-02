<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan QR Code - Sistem Kehadiran TPP</title>
    <style>
        body {
            background: linear-gradient(135deg, #e0eafc, #cfdef3); /* Same background gradient as the login page */
            font-family: 'Roboto', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .qr-container {
            background: linear-gradient(145deg, #ffffff, #e6e6e6); /* Light gradient for the 3D effect */
            padding: 30px;
            border-radius: 20px;
            box-shadow: 20px 20px 50px rgba(0, 0, 0, 0.1), -20px -20px 50px rgba(255, 255, 255, 0.9); /* Strong shadow for depth */
            max-width: 400px;
            width: 100%;
            text-align: center;
            position: relative;
        }

        h2 {
            font-size: 24px;
            margin-bottom: 20px;
            color: #4b0082; /* Same color as the login page title */
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .qr-image {
            background-color: #ffffff;
            padding: 15px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); /* Same 3D effect as the form inputs */
            margin-bottom: 20px;
        }

        .qr-image img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .button1 {
            background-color: #4b0082; /* Button color matching the login page */
            color: #ffffff;
            padding: 12px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s, transform 0.2s;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); /* Same shadow as login page button */
        }

        .button1:hover {
            background-color: #3d0069; /* Darker hover effect */
            transform: translateY(-2px); /* Lift effect */
        }

        .back-btn {
            margin-top: 20px;
            background-color: #4b0082;
            color: #ffffff;
            padding: 12px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s, transform 0.2s;
        }

        .back-btn:hover {
            background-color: #3d0069;
            transform: translateY(-2px);
        }

        .footer-text {
            margin-top: 10px;
            font-size: 12px;
            color: #888;
        }
    </style>
</head>
<body>

<div class="qr-container">
    <h2>Scan QR Code Kehadiran</h2>

    <div class="qr-image">
        <!-- QR code image goes here -->
        <img src="path_to_qr_code_image.png" alt="QR Code">
    </div>

    <!-- Scan button
    <button class="button1">Scan Kehadiran</button> -->

    <!-- Back button to return to calendar page -->
    <button class="back-btn" onclick="window.location.href='lihatkehadiran.php'">Kembali ke Kalender</button>

    <div class="footer-text">© 2024 Institut Latihan Perindustrian Kuala Langat</div>
</div>

</body>
</html>
