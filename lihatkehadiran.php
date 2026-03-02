<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Koneksi ke basis data
$conn = new mysqli('localhost', 'root', '', 'attendance_system');

// Periksa koneksi
if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error);
    die("Tidak dapat terhubung ke basis data. Silakan coba beberapa saat lagi.");
}

// Set timezone
date_default_timezone_set('Asia/Kuala_Lumpur');

$username = $_SESSION['username'];

// Ambil tahun dan bulan saat ini
$year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');
$month = isset($_GET['month']) ? (int)$_GET['month'] : date('m');

// Pastikan tahun tidak melebihi 2030 atau kurang dari tahun saat ini
$currentYear = date('Y');
$year = max(min($year, 2030), $currentYear);

// Sesuaikan bulan agar tidak keluar dari batas
if ($month > 12) {
    $month = 1;
    $year++;
} elseif ($month < 1) {
    $month = 12;
    $year--;
}

// Buat objek DateTime untuk bekerja dengan
$firstDayOfMonth = new DateTime("$year-$month-01");
$daysInMonth = $firstDayOfMonth->format('t'); // Jumlah hari dalam bulan
$firstDayWeekday = $firstDayOfMonth->format('N'); // Hari dalam minggu (1=Isnin, 7=Ahad)

// Senarai hari cuti umum (contoh untuk Malaysia)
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

// Ambil data kehadiran untuk bulan saat ini
$stmt = $conn->prepare("SELECT id, DAY(date) as day, DATE(date) as date, time_slot, status FROM kehadiran WHERE username = ? AND MONTH(date) = ? AND YEAR(date) = ?");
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
        /* Styles remain the same */
        body {
            font-family: Arial, sans-serif;
            background-color: #e0eafc;
            padding: 10px;
        }
        .calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 5px;
        }
        .calendar-day {
            padding: 5px;
            background-color: #ffffff;
            border: 1px solid #4b0082;
            min-height: 71px;
            position: relative;
            border-radius: 10px;
            box-shadow: inset 2px 2px 5px rgba(0, 0, 0, 0.1), inset -2px -2px 5px rgba(255, 255, 255, 0.7);
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
        }
        .calendar-day h3 {
            margin: 0;
            font-size: 20px;
            color: #4b0082;
        }
        .holiday {
            background-color: #4b0082;
            color: #ffffff;
        }
        .late {
            background-color: red; /* Warna merah untuk hari lewat */
            color: white; /* Warna teks putih untuk kontras */
        }
        .attendance-entry {
            font-size: 17px;
            margin: 3px 0;
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .attendance-entry span {
            display: block;
        }
        .delete-btn {
            font-size: 12px;
            color: #fff;
            background-color: #e74c3c;
            padding: 3px 6px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
        }
        .delete-btn:hover {
            background-color: #c0392b;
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
            margin: 0 3px;
            flex-grow: 1;
            color: #4b0082;
            opacity: 1;
            transition: opacity 0.5s ease;
        }
        .nav-arrow {
            font-size: 24px;
            text-decoration: none;
            color: #4b0082;
            margin: 0 2px;
        }
        .print-btn, .back-btn, .scan-btn {
            margin-top: 10px;
            padding: 5px 10px;
            font-size: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: #ffffff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .print-btn { background-color: #4b0082; }
        .back-btn { background-color: #DA8359; }
        .scan-btn { background-color: #1e90ff; }
        .scan-btn:hover { background-color: #1c86ee; }
        @media print {
            .nav-arrow, .print-btn, .back-btn, .qr-btn, .scan-btn {
                display: none;
            }
        }
        .weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            margin-bottom: 10px;
            font-weight: bold;
            color: #4b0082;
        }
        .weekdays div { text-align: center; }
    </style>
</head>
<body>

<div class="header">
    <h1 id="header-text">SISTEM KEHADIRAN TPP</h1>
</div>

<div class="header">
    <a href="?month=<?= $month - 1; ?>&year=<?= $year; ?>" class="nav-arrow">&#8592;</a>
    <h1>Kehadiran Kalender - <?= date('F Y', strtotime("$year-$month-01")); ?></h1>
    <a href="?month=<?= $month + 1; ?>&year=<?= $year; ?>" class="nav-arrow">&#8594;</a>
</div>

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
    // Buat ruang untuk hari yang tidak ada
    for ($i = 1; $i < $firstDayWeekday; $i++) {
        echo '<div class="calendar-day"></div>';
    }

    // Tampilkan hari dalam bulan
    for ($day = 1; $day <= $daysInMonth; $day++) {
        $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
        $isHoliday = isset($public_holidays[$date]);
        $isLate = false; // Penanda untuk hari lewat
        $entriesHtml = ''; // HTML untuk entri kehadiran

        if (isset($attendance_data[$date])) {
            foreach ($attendance_data[$date] as $entry) {
                $utcTime = strtotime($entry['time_slot']); // Ambil waktu dari database
                $localTime = date('H:i', $utcTime + 8 * 3600); // Konversi ke waktu Malaysia

                // Semak jika imbas selepas 8:00 AM
                if ($utcTime + 8 * 3600 > strtotime('08:00:00')) {
                    $isLate = true;
                    $statusText = 'Late'; // Status lewat
                } else {
                    $statusText = 'On Time'; // Status tepat waktu
                }

                // Tambahkan entri kehadiran ke dalam HTML
                $entriesHtml .= '<div class="attendance-entry">';
                $entriesHtml .= '<span>' . $localTime . '</span>'; // Gunakan waktu lokal
                $entriesHtml .= '<span>' . htmlspecialchars($statusText) . '</span>'; // Menampilkan status kehadiran
                $entriesHtml .= '<a href="delete.php?id=' . $entry['id'] . '" class="delete-btn">Delete</a>';
                $entriesHtml .= '</div>';
            }
        }

        echo '<div class="calendar-day' . ($isHoliday ? ' holiday' : '') . ($isLate ? ' late' : '') . '">';
        echo '<h3>' . $day . '</h3>';

        if ($isHoliday) {
            echo '<span>' . $public_holidays[$date] . '</span>';
        }

        // Tampilkan entri kehadiran di dalam kotak
        if ($entriesHtml) {
            echo $entriesHtml;
        }

        echo '</div>';
    }
    ?>
</div>

<!-- Tombol Navigasi -->
<div class="button-container">
    <button class="print-btn" onclick="window.print()">CETAK</button>
    <a href="index.php" class="back-btn">KEMBALI</a>
    <a href="scan.php" class="scan-btn">SCAN KEHADIRAN</a>
</div>

</body>
</html>