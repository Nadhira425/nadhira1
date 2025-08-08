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
$query = "SELECT bookings.*, schedules.tglBerangkat, schedules.wktBerangkat, rute.asal, rute.tujuan
          FROM bookings
          JOIN schedules ON bookings.scheduleID = schedules.scheduleID
          JOIN bus ON schedules.busID = bus.busID
          JOIN rute ON bus.ruteID = rute.ruteID
          WHERE bookings.userID = '$userID'";
$result = mysqli_query($con, $query);
$bookings = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Ticket</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200">
    <section class="container mx-auto p-8 mt-8 rounded-lg bg-sky-950">
        <h1 class="text-center text-2xl font-bold text-yellow-500 mb-6">Cancel Ticket</h1>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tujuan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Berangkat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Berangkat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($booking['bookingID']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($booking['asal']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($booking['tujuan']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($booking['tglBerangkat']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($booking['wktBerangkat']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <form action="../proses/proses_pembatalan.php" method="POST" class="inline">
                                    <input type="hidden" name="bookingID" value="<?= htmlspecialchars($booking['bookingID']) ?>">
                                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">Cancel</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <button onclick="location.href='../dashboard_user.php'" class="w-full bg-blue-500 text-white py-2 rounded mt-4 hover:bg-blue-600">
            kembali
        </button>
    </section>
</body>
</html>
