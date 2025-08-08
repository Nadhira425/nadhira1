<?php
session_start();
require '../koneksi.php';

// Redirect if not logged in as user
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
    header('Location:../login/login.php');
    exit();
}

// Function to create the table based on the date provided
function createTable($date, $berangkat, $tujuan) {
    global $con;
    $date = mysqli_real_escape_string($con, $date);
    $berangkat = mysqli_real_escape_string($con, $berangkat);
    $tujuan = mysqli_real_escape_string($con, $tujuan);

    $query = "SELECT schedules.scheduleID, schedules.tglBerangkat, bus.jumlah_kursi, schedules.wktBerangkat, rute.wktTiba, rute.asal, rute.tujuan, rute.harga
              FROM schedules
              JOIN bus ON schedules.busID = bus.busID
              JOIN rute ON bus.ruteID = rute.ruteID
              WHERE schedules.tglBerangkat = '$date' 
              AND rute.asal = '$berangkat' 
              AND rute.tujuan = '$tujuan' 
              ORDER BY schedules.wktBerangkat ASC";

    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        echo '<div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm font-light">
                    <thead class="border-b bg-gray-800 text-white">
                        <tr>
                            <th scope="col" class="px-6 py-4">Jumlah Kursi</th>
                            <th scope="col" class="px-6 py-4">Tanggal Berangkat</th>
                            <th scope="col" class="px-6 py-4">Waktu Keberangkatan</th>
                            <th scope="col" class="px-6 py-4">Asal</th>
                            <th scope="col" class="px-6 py-4">Tujuan</th>
                            <th scope="col" class="px-6 py-4">Waktu Tiba</th>
                            <th scope="col" class="px-6 py-4">Harga</th>
                            <th scope="col" class="px-6 py-4">Pesan Tiket</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">';

        while ($row = mysqli_fetch_assoc($result)) {
            $buttonClass = $row['jumlah_kursi'] > 15 ? 'bg-green-500 hover:bg-green-700' : ($row['jumlah_kursi'] > 0 ? 'bg-yellow-500 hover:bg-yellow-700' : 'bg-red-500 cursor-not-allowed');
            $buttonText = $row['jumlah_kursi'] > 0 ? 'Pesan' : 'Habis';
            $scheduleID = htmlspecialchars($row['scheduleID']);
            $penumpang = htmlspecialchars($_POST['penumpang']);
            $berangkat = htmlspecialchars($_POST['berangkat']);
            $tujuan = htmlspecialchars($_POST['tujuan']);
            $tanggal = htmlspecialchars($_POST['tanggal']);
            $harga = htmlspecialchars($row['harga']); // Get harga

            echo "<tr class='border-b'>
                    <td class='whitespace-nowrap px-6 py-4'>{$row['jumlah_kursi']}</td>
                    <td class='whitespace-nowrap px-6 py-4'>{$row['tglBerangkat']}</td>
                    <td class='whitespace-nowrap px-6 py-4'>{$row['wktBerangkat']}</td>
                    <td class='whitespace-nowrap px-6 py-4'>{$row['asal']}</td>
                    <td class='whitespace-nowrap px-6 py-4'>{$row['tujuan']}</td>
                    <td class='whitespace-nowrap px-6 py-4'>{$row['wktTiba']}</td>
                    <td class='whitespace-nowrap px-6 py-4'>{$harga}</td> <!-- Display harga -->
                    <td class='whitespace-nowrap px-6 py-4'>
                        <a href='konfirmasi_tiket.php?scheduleID=$scheduleID&penumpang={$_POST['penumpang']}&berangkat={$_POST['berangkat']}&tujuan={$_POST['tujuan']}&tanggal={$_POST['tanggal']}&harga=$harga' class='px-4 py-2 rounded text-white $buttonClass' ".($row['jumlah_kursi'] <= 0 ? "onclick='return false;'" : "").">$buttonText</a>
                    </td>
                </tr>";
        }

        echo '</tbody></table></div>';
    } else {
        echo "<p class='text-red-500'>Tidak ada jadwal bis untuk tanggal $date dengan rute dari $berangkat ke $tujuan.</p>";
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tiket ABC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body class="bg-gray-200">
    <nav class="bg-gray-800">
        <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
            <div class="relative flex h-16 items-center justify-between">
                <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">
                    <div class="flex flex-shrink-0 items-center">
                        <img class="h-8 w-auto" src="../img/bus.png" alt="Your Company">
                    </div>
                    <div class="hidden ml-6 sm:block">
                        <div class="flex space-x-4">
                            <a href="../dashboard_user.php" class="rounde   d-md bg-gray-900 px-3 py-2 text-sm font-medium text-white" aria-current="page">Dashboard</a>
                        </div>
                    </div>
                </div>
                <div class="hidden ml-6 sm:block">
                    <div class="flex space-x-4">
                        <a href="../login/logout.php" class="rounded-md flex w-max bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-800" aria-current="page"><p class="mr-2">LogOut</p> <i data-feather="log-out"></i></a>
                        
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <section class="container mx-auto p-8 mt-8 rounded-lg bg-sky-950">
        <h1 class="text-center text-2xl font-bold text-yellow-500 mb-6">Pesan Tiket</h1>
        <form action="pesan_tiket.php" method="POST">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="berangkat" class="block text-white font-bold mb-2">Mau Berangkat Darimana?</label>
                    <select id="berangkat" name="berangkat" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        <option value="jakarta" <?= isset($_POST['berangkat']) && $_POST['berangkat'] == 'jakarta' ? 'selected' : '' ?>>Jakarta</option>
                        <option value="bandung" <?= isset($_POST['berangkat']) && $_POST['berangkat'] == 'bandung' ? 'selected' : '' ?>>Bandung</option>
                        <option value="surabaya" <?= isset($_POST['berangkat']) && $_POST['berangkat'] == 'surabaya' ? 'selected' : '' ?>>Surabaya</option>
                    </select>
                </div>
                <div>
                    <label for="tujuan" class="block text-white font-bold mb-2">Tentukan Tujuan</label>
                    <select id="tujuan" name="tujuan" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        <option value="jakarta" <?= isset($_POST['tujuan']) && $_POST['tujuan'] == 'jakarta' ? 'selected' : '' ?>>Jakarta</option>
                        <option value="bandung" <?= isset($_POST['tujuan']) && $_POST['tujuan'] == 'bandung' ? 'selected' : '' ?>>Bandung</option>
                        <option value="surabaya" <?= isset($_POST['tujuan']) && $_POST['tujuan'] == 'surabaya' ? 'selected' : '' ?>>Surabaya</option>
                    </select>
                </div>
                <div>
                    <label for="tanggal" class="block text-white font-bold mb-2">Tanggal Berangkat</label>
                    <input type="date" id="tanggal" name="tanggal" value="<?= isset($_POST['tanggal']) ? $_POST['tanggal'] : '' ?>" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div>
                    <label for="penumpang" class="block text-white font-bold mb-2">Jumlah Penumpang</label>
                    <select id="penumpang" name="penumpang" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        <option value="1" <?= isset($_POST['penumpang']) && $_POST['penumpang'] == '1' ? 'selected' : '' ?>>1 Orang</option>
                        <option value="2" <?= isset($_POST['penumpang']) && $_POST['penumpang'] == '2' ? 'selected' : '' ?>>2 Orang</option>
                        <option value="3" <?= isset($_POST['penumpang']) && $_POST['penumpang'] == '3' ? 'selected' : '' ?>>3 Orang</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-center mt-6">
                <button type="submit" class="bg-green-500 hover:bg-green-700 text-gray-700 font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Cari Tiket</button>
            </div>
        </form>
    </section>

    <section>
        <div class="container mx-auto p-4">
            <div class="mt-4">
                <div>
                    <h4 class="text-lg font-medium mb-2">Jadwal yang Tersedia:</h4>
                    <?php
                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                        $berangkat = $_POST['berangkat'];
                        $tujuan = $_POST['tujuan'];
                        $tanggal = $_POST['tanggal'];
                        createTable($tanggal, $berangkat, $tujuan);
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>
</body>
<script>feather.replace();</script>
</html>
