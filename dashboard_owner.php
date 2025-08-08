<?php
session_start();
require 'koneksi.php';

// Restrict access to owner role
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'owner') {
    header('Location: login/login.php');
    exit();
}

// Fetch booking details
$query = "SELECT bookings.bookingID, bookings.bookingDate, bookings.penumpang, schedules.tglBerangkat, schedules.wktBerangkat, rute.wktTiba, rute.asal, rute.tujuan, rute.harga
          FROM bookings
          JOIN schedules ON bookings.scheduleID = schedules.scheduleID
          JOIN bus ON schedules.busID = bus.busID
          JOIN rute ON bus.ruteID = rute.ruteID";
$result = mysqli_query($con, $query);

// Query to get total revenue
$queryRevenue = "SELECT SUM(rute.harga * bookings.penumpang) AS totalRevenue FROM bookings
                 JOIN schedules ON bookings.scheduleID = schedules.scheduleID
                 JOIN bus ON schedules.busID = bus.busID
                 JOIN rute ON bus.ruteID = rute.ruteID";
$resultRevenue = mysqli_query($con, $queryRevenue);
$totalRevenue = mysqli_fetch_assoc($resultRevenue)['totalRevenue'];

// Query to get total bookings
$queryBookings = "SELECT COUNT(*) AS totalBookings FROM bookings";
$resultBookings = mysqli_query($con, $queryBookings);
$totalBookings = mysqli_fetch_assoc($resultBookings)['totalBookings'];

// Query to get bookings per route
$queryBookingsPerRoute = "SELECT rute.asal, rute.tujuan, COUNT(bookings.bookingID) AS totalBookings
                          FROM bookings
                          JOIN schedules ON bookings.scheduleID = schedules.scheduleID
                          JOIN bus ON schedules.busID = bus.busID
                          JOIN rute ON bus.ruteID = rute.ruteID
                          GROUP BY rute.asal, rute.tujuan";
$resultBookingsPerRoute = mysqli_query($con, $queryBookingsPerRoute);

// Query to get cancellation requests
$queryCancellations = "SELECT cancellation_requests.id, bookings.bookingID, cancellation_requests.status
                       FROM cancellation_requests
                       JOIN bookings ON cancellation_requests.bookingID = bookings.bookingID";
$resultCancellations = mysqli_query($con, $queryCancellations);

// Query to get reschedule requests
$queryReschedules = "SELECT reschedule_requests.id, bookings.bookingID, reschedule_requests.newDate, reschedule_requests.newTime, reschedule_requests.status
                     FROM reschedule_requests
                     JOIN bookings ON reschedule_requests.bookingID = bookings.bookingID";
$resultReschedules = mysqli_query($con, $queryReschedules);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
</head>

<body class="bg-gray-200">

    <nav class="bg-gray-800">
        <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
            <div class="relative flex h-16 items-center justify-between">
                <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">
                    <div class="flex flex-shrink-0 items-center">
                        <img class="h-8 w-auto" src="img/bus.png" alt="Your Company">
                    </div>
                    <div class="hidden ml-6 sm:block">
                        <div class="flex space-x-4">
                            <a href="#" class="rounded-md bg-gray-900 px-3 py-2 text-sm font-medium text-white" aria-current="page">Dashboard</a>
                        </div>
                    </div>
                </div>
                <div class="hidden ml-6 sm:block">
                    <div class="flex space-x-4">
                        <a href="login/logout.php" class="rounded-md flex w-max bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-800" aria-current="page"><p class="mr-2">LogOut</p> <i data-feather="log-out"></i></a>
                        
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <section class="container mx-auto p-8 my-8 bg-white rounded-lg max-w-7xl min-h-screen">
        <h1 class="text-center text-2xl font-bold text-blue-500 mb-6">Owner Dashboard</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- Total Revenue -->
            <div class="bg-green-100 p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold">Total Revenue</h2>
                <p class="text-3xl font-bold text-green-600">Rp. <?= number_format($totalRevenue, 0, ',', '.') ?></p>
            </div>

            <!-- Total Bookings -->
            <div class="bg-yellow-100 p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold">Total Bookings</h2>
                <p class="text-3xl font-bold text-yellow-600"><?= htmlspecialchars($totalBookings) ?></p>
            </div>

            <!-- Bookings per Route -->
            <div class="bg-blue-100 p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold">Bookings Per Route</h2>
                <?php while ($row = mysqli_fetch_assoc($resultBookingsPerRoute)) : ?>
                    <p class="text-lg"><?= htmlspecialchars($row['asal']) ?> - <?= htmlspecialchars($row['tujuan']) ?>: 
                        <span class="font-bold"><?= htmlspecialchars($row['totalBookings']) ?></span> bookings</p>
                <?php endwhile; ?>
            </div>
        </div>

        <main class="container mx-auto p-8 my-8 bg-white rounded-lg shadow-lg">
            <h2 class="text-2xl font-semibold text-sky-950 mb-6">Sold Tickets</h2>

            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-300">
                    <thead>
                        <tr class="bg-green-500 text-white">
                            <th class="py-2 px-4 border-b">Booking ID</th>
                            <th class="py-2 px-4 border-b">Booking Date</th>
                            <th class="py-2 px-4 border-b">Passenger Count</th>
                            <th class="py-2 px-4 border-b">Departure Date</th>
                            <th class="py-2 px-4 border-b">Departure Time</th>
                            <th class="py-2 px-4 border-b">Arrival Time</th>
                            <th class="py-2 px-4 border-b">Origin</th>
                            <th class="py-2 px-4 border-b">Destination</th>
                            <th class="py-2 px-4 border-b">Total Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td class="py-2 px-4 border-b"><?= htmlspecialchars($row['bookingID']) ?></td>
                                <td class="py-2 px-4 border-b"><?= htmlspecialchars($row['bookingDate']) ?></td>
                                <td class="py-2 px-4 border-b"><?= htmlspecialchars($row['penumpang']) ?></td>
                                <td class="py-2 px-4 border-b"><?= htmlspecialchars($row['tglBerangkat']) ?></td>
                                <td class="py-2 px-4 border-b"><?= htmlspecialchars($row['wktBerangkat']) ?></td>
                                <td class="py-2 px-4 border-b"><?= htmlspecialchars($row['wktTiba']) ?></td>
                                <td class="py-2 px-4 border-b"><?= htmlspecialchars($row['asal']) ?></td>
                                <td class="py-2 px-4 border-b"><?= htmlspecialchars($row['tujuan']) ?></td>
                                <td class="py-2 px-4 border-b">Rp. <?= number_format($row['harga'] * $row['penumpang'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>

        <!-- Cancellation Requests -->
        <div class="mb-6">
            <h2 class="text-xl font-semibold mb-4">Cancellation Requests</h2>
            <table class="w-full bg-white shadow-md rounded-lg">
                <thead>
                    <tr class="bg-red-500 text-white">
                        <th class="py-2">Request ID</th>
                        <th class="py-2">Booking ID</th>
                        <th class="py-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($resultCancellations)) : ?>
                        <tr>
                            <td class="border px-4 py-2"><?= htmlspecialchars($row['id']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($row['bookingID']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($row['status']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Reschedule Requests -->
        <div class="mb-6">
            <h2 class="text-xl font-semibold mb-4">Reschedule Requests</h2>
            <table class="w-full bg-white shadow-md rounded-lg">
                <thead>
                    <tr class="bg-blue-500 text-white">
                        <th class="py-2">Request ID</th>
                        <th class="py-2">Booking ID</th>
                        <th class="py-2">New Date</th>
                        <th class="py-2">New Time</th>
                        <th class="py-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($resultReschedules)) : ?>
                        <tr>
                            <td class="border px-4 py-2"><?= htmlspecialchars($row['id']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($row['bookingID']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($row['newDate']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($row['newTime']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($row['status']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>

    <script>
        feather.replace();
    </script>
</body>

</html>
