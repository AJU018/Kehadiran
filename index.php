<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Kehadiran TPP</title>
    <style>
        html, body {
            overflow-x: hidden;
        }

        body {
            background-color: #FCFAEE; /* Light background for a soft look */
            font-family: 'Roboto', sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 0;
            height: 100vh;
        }

        .header {
            background-color: #4b0082; /* Dark purple background */
            width: 100%;
            padding: 15px;
            text-align: center;
            color: #ffffff; /* White text */
            overflow: hidden;
            position: relative;
        }

        .header h1 {
            font-size: 24px;
            margin: 0;
            white-space: nowrap;
            animation: move-text 30s linear infinite;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7), 5px 5px 10px rgba(255, 255, 255, 0.4);
        }

        @keyframes move-text {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }

        .container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            text-align: center;
            padding: 20px;
            width: 90%;
            max-width: 800px;
            box-sizing: border-box;
        }

        .welcome-message {
            font-size: 24px;
            color: #DA8359; /* Orange for highlight */
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .button-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
        }

        .button {
            background-color: #4b0082; /* Dark purple */
            color: #ffffff; /* White text */
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s, transform 0.3s;
            text-decoration: none;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3), inset 0 -2px 5px rgba(255, 255, 255, 0.3);
        }

        .button:hover {
            background-color: #DA8359; /* Orange hover */
            transform: translateY(-2px);
        }

        .footer {
            margin-top: auto;
            padding: 20px 0;
            background-color: #4b0082; /* Dark purple footer */
            width: 100%;
            text-align: center;
            color: #ffffff;
        }

        @media (min-width: 600px) {
            .button-container {
                flex-direction: row;
                justify-content: center;
            }

            .header h1 {
                font-size: 32px; /* Increase font size for larger screens */
                text-shadow: 3px 3px 7px rgba(0, 0, 0, 0.7), 5px 5px 15px rgba(255, 255, 255, 0.5);
            }

            .welcome-message {
                font-size: 28px;
                text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.7)
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <h1 id="header-text">SISTEM KEHADIRAN TPP</h1>
    </div>
    <div class="container">
        <div class="welcome-message">
            Selamat Datang, <?= htmlspecialchars($_SESSION['username']); ?>!
        </div>
        <div class="button-container">
            <a href="lihatkehadiran.php" class="button">Lihat Kehadiran</a>
            <a href="logout.php" class="button">Log Keluar</a>
        </div>
    </div>
    <div class="footer">
        &copy; 2024 Institut Latihan Perindustrian Kuala Langat
    </div>

    <script>
        const texts = [
            "SISTEM KEHADIRAN TPP",
            "SELAMAT DATANG PELAJAR, TERIMA KASIH KERANA MENDAFTAR"
        ];
        let currentTextIndex = 0;

        function changeText() {
            currentTextIndex = (currentTextIndex + 1) % texts.length;
            document.getElementById("header-text").innerText = texts[currentTextIndex];
        }

        setInterval(changeText, 29000);
    </script>
</body>
</html>
