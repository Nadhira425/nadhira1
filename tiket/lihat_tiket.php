<?php
session_start();
require '../koneksi.php';

// Redirect if not logged in as user
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
    header('Location: ../login/login.php');
    exit();
}

// Get the user's ID from the session
$userID = $_SESSION['userID'];

// Query to fetch the tickets purchased by the user
$query = "
    SELECT b.bookingID, r.asal, r.tujuan, s.tglBerangkat, s.wktBerangkat, b.penumpang 
    FROM bookings b 
    JOIN schedules s ON b.scheduleID = s.scheduleID
    JOIN bus ON s.busID = bus.busID
    JOIN rute r ON bus.ruteID = r.ruteID
    WHERE b.userID = '$userID'
";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Anda</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200">
    <section class="container mx-auto p-8 mt-8 rounded-lg bg-sky-950">
        <h1 class="text-center text-2xl font-bold text-yellow-500 mb-6">Tiket Anda</h1>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold mb-4">Daftar Tiket</h2>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <table class="min-w-full bg-white border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="py-2 px-4 border-b text-left">ID Tiket</th>
                            <th class="py-2 px-4 border-b text-left">Asal</th>
                            <th class="py-2 px-4 border-b text-left">Tujuan</th>
                            <th class="py-2 px-4 border-b text-left">Tanggal Berangkat</th>
                            <th class="py-2 px-4 border-b text-left">Waktu Berangkat</th>
                            <th class="py-2 px-4 border-b text-left">Jumlah Penumpang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($ticket = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($ticket['bookingID']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($ticket['asal']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($ticket['tujuan']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($ticket['tglBerangkat']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($ticket['wktBerangkat']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($ticket['penumpang']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-center text-red-500">Anda belum membeli tiket.</p>
            <?php endif; ?>
        </div>
        <div class="flex justify-center mt-6">
            <button onclick="location.href='../dashboard_user.php'" class="w-full bg-blue-500 text-white py-2 rounded mt-4 hover:bg-blue-600">
                kembali
            </button>
        </div>
    </section>
</body>
</html>
