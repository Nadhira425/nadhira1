<?php
session_start();
require('koneksi.php');

// Redirect if not logged in as admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header('Location: login/login.php');
    exit();
}

// Fetch available routes and buses for the dropdowns
$routesQuery = mysqli_query($con, "SELECT * FROM rute");
$busesQuery = mysqli_query($con, "SELECT bus.busID, rute.wktBerangkat, rute.asal, rute.tujuan 
                                  FROM bus 
                                  JOIN rute ON bus.ruteID = rute.ruteID");

// Fetch existing schedules
$schedulesQuery = "SELECT schedules.scheduleID, schedules.tglBerangkat, schedules.busID, rute.wktBerangkat, rute.asal, rute.tujuan 
                   FROM schedules 
                   JOIN bus ON schedules.busID = bus.busID 
                   JOIN rute ON bus.ruteID = rute.ruteID";
$schedulesResult = mysqli_query($con, $schedulesQuery);

// Add new schedule
if (isset($_POST['add_schedule'])) {
    $busID = $_POST['busID'];
    $tglBerangkat = $_POST['tglBerangkat'];

    // Fetch the departure time (wktBerangkat) for the selected bus
    $busQuery = mysqli_prepare($con, "SELECT rute.wktBerangkat FROM bus JOIN rute ON bus.ruteID = rute.ruteID WHERE bus.busID = ?");
    mysqli_stmt_bind_param($busQuery, 'i', $busID);
    mysqli_stmt_execute($busQuery);
    $busResult = mysqli_stmt_get_result($busQuery);
    $busData = mysqli_fetch_assoc($busResult);
    $wktBerangkat = $busData['wktBerangkat'];

    // Insert new schedule
    $insertScheduleQuery = mysqli_prepare($con, "INSERT INTO schedules (busID, tglBerangkat, wktBerangkat) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($insertScheduleQuery, 'iss', $busID, $tglBerangkat, $wktBerangkat);
    mysqli_stmt_execute($insertScheduleQuery);

    header("Location: dashboard_admin.php");
    exit();
}

// Delete schedule
if (isset($_POST['delete_schedule'])) {
    $scheduleID = $_POST['scheduleID'];

    // Check if there are related bookings
    $checkBookingsQuery = mysqli_prepare($con, "SELECT COUNT(*) AS bookingCount FROM bookings WHERE scheduleID = ?");
    mysqli_stmt_bind_param($checkBookingsQuery, 'i', $scheduleID);
    mysqli_stmt_execute($checkBookingsQuery);
    $checkResult = mysqli_stmt_get_result($checkBookingsQuery);
    $bookingData = mysqli_fetch_assoc($checkResult);

    if ($bookingData['bookingCount'] > 0) {
        // Handle the case where there are related bookings
        echo "<script>alert('Cannot delete schedule with existing bookings.'); window.location.href='dashboard_admin.php';</script>";
        exit();
    }

    // Delete schedule
    $deleteQuery = mysqli_prepare($con, "DELETE FROM schedules WHERE scheduleID = ?");
    mysqli_stmt_bind_param($deleteQuery, 'i', $scheduleID);
    mysqli_stmt_execute($deleteQuery);

    header("Location: dashboard_admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
                        <a href="login/logout.php" class="rounded-md flex w-max bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-800" aria-current="page">
                            <p class="mr-2">LogOut</p> <i data-feather="log-out"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <section class="container mx-auto p-8 my-8 rounded-lg bg-sky-950">
        <h1 class="text-center text-2xl font-bold text-yellow-500 mb-6">Admin Dashboard</h1>
        
        <!-- Add New Schedule Form -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-6">
            <h2 class="text-xl font-bold mb-4">Add New Schedule</h2>
            <form action="" method="POST">
                <div class="mb-4">
                    <label for="busID" class="block text-gray-700">Select Bus</label>
                    <select id="busID" name="busID" class="block w-full mt-2 p-2 border border-gray-300 rounded">
                        <?php while ($bus = mysqli_fetch_assoc($busesQuery)) { ?>
                            <option value="<?= htmlspecialchars($bus['busID']) ?>">
                                <?= "Bus ID: " . htmlspecialchars($bus['busID']) . " | Departure Time: " . htmlspecialchars($bus['wktBerangkat']) . " | Route: " . htmlspecialchars($bus['asal']) . " to " . htmlspecialchars($bus['tujuan']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="tglBerangkat" class="block text-gray-700">Departure Date</label>
                    <input type="date" id="tglBerangkat" name="tglBerangkat" class="block w-max mt-2 p-2 border border-gray-300 rounded" required>
                </div>
                <button type="submit" name="add_schedule" class="w-full bg-blue-500 text-white py-2 rounded mt-4 hover:bg-blue-600">
                    Tambah Schedule
                </button>
            </form>
        </div>

        <!-- Manage Schedule Requests -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-6">
            <button onclick="location.href='reschedule.php'" name="reschedule" class="w-full bg-yellow-500 text-white py-2 rounded mt-4 hover:bg-yellow-600">
                Permintaan Reschedule
            </button>
            <button onclick="location.href='pembatalan.php'" name="pembatalan" class="w-full bg-red-500 text-white py-2 rounded mt-4 hover:bg-red-600">
                Permintaan Pembatalan 
            </button>
        </div>

        <!-- View Schedules -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold mb-4">Existing Schedules</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm font-light">
                    <thead class="border-b bg-gray-800 text-white">
                        <tr>
                            <th scope="col" class="px-6 py-4">Schedule ID</th>
                            <th scope="col" class="px-6 py-4">Bus ID</th>
                            <th scope="col" class="px-6 py-4">Route</th>
                            <th scope="col" class="px-6 py-4">Departure Time</th>
                            <th scope="col" class="px-6 py-4">Departure Date</th>
                            <th scope="col" class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        <?php while ($schedule = mysqli_fetch_assoc($schedulesResult)) { ?>
                            <tr class="border-b">
                                <td class="whitespace-nowrap px-6 py-4"><?= htmlspecialchars($schedule['scheduleID']) ?></td>
                                <td class="whitespace-nowrap px-6 py-4"><?= htmlspecialchars($schedule['busID']) ?></td>
                                <td class="whitespace-nowrap px-6 py-4"><?= htmlspecialchars($schedule['asal']) . " to " . htmlspecialchars($schedule['tujuan']) ?></td>
                                <td class="whitespace-nowrap px-6 py-4"><?= htmlspecialchars($schedule['wktBerangkat']) ?></td>
                                <td class="whitespace-nowrap px-6 py-4"><?= htmlspecialchars($schedule['tglBerangkat']) ?></td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <form action="" method="POST" class="inline-block">
                                        <input type="hidden" name="scheduleID" value="<?= htmlspecialchars($schedule['scheduleID']) ?>">
                                        <button type="submit" name="delete_schedule" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</body>
<script>feather.replace();</script>
</html>
