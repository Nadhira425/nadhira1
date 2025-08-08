<?php
session_start();
require '../koneksi.php';

// Redirect if not logged in as user
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
    header('Location:../login/login.php');
    exit();
}

// Fetch user's bookings
$userID = $_SESSION['userID'];
$query = "SELECT bookings.bookingID, bookings.scheduleID, bookings.penumpang, schedules.tglBerangkat, schedules.wktBerangkat, rute.asal, rute.tujuan
          FROM bookings
          JOIN schedules ON bookings.scheduleID = schedules.scheduleID
          JOIN bus ON schedules.busID = bus.busID
          JOIN rute ON bus.ruteID = rute.ruteID
          WHERE bookings.userID = '$userID'";
$result = mysqli_query($con, $query);
$bookings = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Fetch available departure times
$queryTimes = "SELECT ruteID, wktBerangkat FROM rute";
$resultTimes = mysqli_query($con, $queryTimes);
$departureTimes = mysqli_fetch_all($resultTimes, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reschedule Tiket</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200">
    <section class="container mx-auto p-8 mt-8 rounded-lg bg-sky-950">
        <h1 class="text-center text-2xl font-bold text-yellow-500 mb-6">Reschedule Tiket</h1>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <form action="../proses/proses_reschedule.php" method="POST">
                <div class="mb-4">
                    <label for="bookingID" class="block text-gray-700">Pilih Tiket yang Akan Diubah:</label>
                    <select name="bookingID" id="bookingID" class="form-select mt-1 block w-full" required>
                        <option value="">-- Pilih Tiket --</option>
                        <?php foreach ($bookings as $booking): ?>
                            <option value="<?= htmlspecialchars($booking['bookingID']) ?>">
                                <?= htmlspecialchars($booking['scheduleID']) ?> - 
                                <?= htmlspecialchars($booking['asal']) ?> ke 
                                <?= htmlspecialchars($booking['tujuan']) ?> - 
                                <?= htmlspecialchars($booking['penumpang']) ?> penumpang -
                                <?= htmlspecialchars($booking['tglBerangkat']) ?> 
                                <?= htmlspecialchars($booking['wktBerangkat']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="newDate" class="block text-gray-700">Tanggal Baru:</label>
                    <input type="date" name="newDate" id="newDate" class="form-input mt-1 block w-full" required>
                </div>

                <div class="mb-4">
                    <label for="newTime" class="block text-gray-700">Waktu Baru:</label>
                    <select name="newTime" id="newTime" class="form-select mt-1 block w-full" required>
                        <option value="">-- Pilih Waktu Baru --</option>
                        <?php foreach ($departureTimes as $time): ?>
                            <option value="<?= htmlspecialchars($time['wktBerangkat']) ?>">
                                <?= htmlspecialchars($time['wktBerangkat']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Kirim Permintaan</button>
            </form>
        </div>
        <button onclick="location.href='../dashboard_user.php'" class="w-full bg-blue-500 text-white py-2 rounded mt-4 hover:bg-blue-600">
            kembali
        </button>
    </section>
</body>
</html>
