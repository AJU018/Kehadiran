<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Koneksi ke database
$conn = new mysqli('localhost', 'root', '', 'attendance_system');

// Periksa koneksi
if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error);
    die("Tidak dapat terhubung ke basis data. Silakan coba beberapa saat lagi.");
}

// Set timezone
date_default_timezone_set('Asia/Kuala_Lumpur');

$username = $_SESSION['username'];

// Get the current year and month
$year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');
$month = isset($_GET['month']) ? (int)$_GET['month'] : date('m');

// Ensure year doesn't exceed 2030 or go below the current year
$currentYear = date('Y');
$year = max(min($year, 2030), $currentYear);

// Adjust the month to wrap around if it goes out of bounds
if ($month > 12) {
    $month = 1;
    $year++; // Move to the next year
} elseif ($month < 1) {
    $month = 12;
    $year--; // Move to the previous year
}

// Create a DateTime object to work with
$firstDayOfMonth = new DateTime("$year-$month-01");
$daysInMonth = $firstDayOfMonth->format('t'); // Number of days in the month
$firstDayWeekday = $firstDayOfMonth->format('N'); // Day of the week (1=Monday, 7=Sunday)

// Daftar public holiday (contoh untuk Malaysia)
$public_holidays = [
    '2024-01-01' => 'Tahun Baru Masehi',
    '2024-02-10' => 'Tahun Baru Cina',
    '2024-02-11' => 'Tahun Baru Cina Hari Kedua',
    '2024-05-01' => 'Hari Pekerja',
    '2024-06-15' => 'Hari Raya Aidilfitri',
    '2024-06-16' => 'Hari Raya Aidilfitri Hari Kedua',
    '2024-07-07' => 'Awal Muharram',
    '2024-08-31' => 'Hari Kemerdekaan',
    '2024-09-16' => 'Hari Malaysia',
    '2024-10-12' => 'Maulidur Rasul',
    '2024-11-01' => 'Deepavali',
    '2024-12-25' => 'Hari Natal',
];

// Retrieve attendance data for the current month
$stmt = $conn->prepare("SELECT day, slot, time_slot, status, DATE(date) as date FROM kehadiran WHERE username = ? AND MONTH(date) = ? AND YEAR(date) = ?");
$stmt->bind_param("sii", $username, $month, $year);
$stmt->execute();
$result = $stmt->get_result();

$attendance_data = [];
while ($row = $result->fetch_assoc()) {
    $attendance_data[$row['date']][] = $row;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kehadiran Kalender - Sistem Kehadiran TPP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e0eafc; /* Light blue gradient background */
            padding: 10px;
        }
        .calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 5px;
        }
        .calendar-day {
            padding: 5px;
            background-color: #ffffff; /* Light color for day blocks */
            border: 1px solid #4b0082; /* Dark purple borders */
            min-height: 71px;
            position: relative;
            border-radius: 10px;
            box-shadow: inset 2px 2px 5px rgba(0, 0, 0, 0.1), inset -2px -2px 5px rgba(255, 255, 255, 0.7); /* Inner shadow */
        }
        .calendar-day h3 {
            margin: 0;
            font-size: 20px;
            color: #4b0082; /* Dark purple for day number */
        }
        .holiday {
            background-color: #4b0082; /* Dark purple for public holiday */
            color: #ffffff; /* White text for holiday */
        }

        .attendance-entry {
            font-size: 17px;
            margin: 3px 0;
            color: #333; /* Text color for attendance info */
        }
        .attendance-entry span {
            display: block;
        }
        .header {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 10px;
            position: relative;
        }
        .header h1 {
            font-size: 18px;
            text-align: center;
            margin: 0 3px; /* Reduced margin for tighter spacing */
            flex-grow: 1;
            color: #4b0082; /* Dark purple for title */
            opacity: 1; /* Initial opacity */
            transition: opacity 0.5s ease; /* Fade transition */
        }
        .nav-arrow {
            font-size: 24px;
            text-decoration: none;
            color: #4b0082; /* Dark purple for navigation arrows */
            margin: 0 2px; /* Reduced margin for tighter spacing */
        }
        .nav-arrow:hover {
            color: #e0eafc; /* Lighter shade on hover */
        }
        .print-btn, .back-btn, .qr-btn {
            margin-top: 10px;
            padding: 5px 10px;
            font-size: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: #ffffff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .print-btn {
            background-color: #4b0082; /* Dark purple */
        }
        .back-btn {
            background-color: #DA8359; /* Orange */
        }
        .qr-btn {
            background-color: #4CAF50; /* Green */
        }
        @media print {
            .nav-arrow, .print-btn, .back-btn, .qr-btn {
                display: none;
            }
        }
        .weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            margin-bottom: 10px;
            font-weight: bold;
            color: #4b0082; /* Dark purple for weekdays */
        }

        .weekdays div {
            text-align: center;
        }
    </style>
</head>
<body>

<!-- Header Section -->
<div class="header">
    <h1 id="header-text">SISTEM KEHADIRAN TPP</h1>
</div>
<!-- End of Header Section -->

<div class="header">
    <a href="?month=<?= $month - 1; ?>&year=<?= $year; ?>" class="nav-arrow">&#8592;</a>
    <h1>Kehadiran Kalender - <?= date('F Y', strtotime("$year-$month-01")); ?></h1>
    <a href="?month=<?= $month + 1; ?>&year=<?= $year; ?>" class="nav-arrow">&#8594;</a>
</div>

<!-- Label Hari -->
<div class="weekdays">
    <div>Isnin</div>
    <div>Selasa</div>
    <div>Rabu</div>
    <div>Khamis</div>
    <div>Jumaat</div>
    <div>Sabtu</div>
    <div>Ahad</div>
</div>

<div class="calendar">
    <?php
    // Print empty cells for days before the first of the month
    for ($i = 1; $i < $firstDayWeekday; $i++) {
        echo '<div class="calendar-day"></div>';
    }

    // Print the days of the month
    for ($day = 1; $day <= $daysInMonth; $day++) {
        $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
        $holiday_class = isset($public_holidays[$date]) ? 'holiday' : '';
        $holiday_name = isset($public_holidays[$date]) ? '<div>' . $public_holidays[$date] . '</div>' : '';
        
        echo '<div class="calendar-day ' . $holiday_class . '">';
        echo '<h3>' . $day . '</h3>';
        echo $holiday_name;

        if (isset($attendance_data[$date])) {
            foreach ($attendance_data[$date] as $attendance) {
                echo '<div class="attendance-entry">';
                echo '<span>Slot: ' . htmlspecialchars($attendance['slot']) . '</span>';
                echo '<span>Waktu: ' . htmlspecialchars($attendance['time_slot']) . '</span>';
                echo '<span>Status: ' . htmlspecialchars($attendance['status']) . '</span>';
                echo '</div>';
            }
        } else {
            echo '<div class="attendance-entry">Tidak ada kehadiran</div>';
        }

        echo '</div>';
    }
    ?>
</div>

<button class="print-btn" onclick="window.print()">Cetak Kalender</button>
<!-- Back button to index.php -->
<a href="index.php"><button class="back-btn">Kembali</button></a>
<!-- QR Code button -->
<a href="qr.php"><button class="qr-btn">Paparkan QR CODE</button></a>

<script>
    const texts = [
        "SISTEM KEHADIRAN TPP",
        "SELAMAT DATANG PELAJAR, TERIMA KASIH KERANA MENDAFTAR"
    ];
    let currentTextIndex = 0;

    function changeText() {
        const headerTextElement = document.getElementById("header-text");
        
        // Fade out the current text
        headerTextElement.style.opacity = 0;

        setTimeout(() => {
            // Change the text after fade out
            currentTextIndex = (currentTextIndex + 1) % texts.length;
            headerTextElement.innerText = texts[currentTextIndex];
            // Fade in the new text
            headerTextElement.style.opacity = 1;
        }, 500); // Match this timeout with the CSS transition duration
    }

    setInterval(changeText, 29000);
</script>

</body>
</html>
