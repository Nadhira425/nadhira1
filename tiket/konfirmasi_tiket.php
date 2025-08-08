<?php
session_start();
require '../koneksi.php';

// Redirect if not logged in as user
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
    header('Location:../login/login.php');
    exit();
}

// Get parameters from URL
$scheduleID = isset($_GET['scheduleID']) ? mysqli_real_escape_string($con, $_GET['scheduleID']) : '';
$penumpang = isset($_GET['penumpang']) ? mysqli_real_escape_string($con, $_GET['penumpang']) : '';
$berangkat = isset($_GET['berangkat']) ? mysqli_real_escape_string($con, $_GET['berangkat']) : '';
$tujuan = isset($_GET['tujuan']) ? mysqli_real_escape_string($con, $_GET['tujuan']) : '';
$tanggal = isset($_GET['tanggal']) ? mysqli_real_escape_string($con, $_GET['tanggal']) : '';
$harga = isset($_GET['harga']) ? mysqli_real_escape_string($con, $_GET['harga']) : '';

// Fetch schedule details
$query = "SELECT schedules.scheduleID, schedules.tglBerangkat, bus.jumlah_kursi, schedules.wktBerangkat, rute.wktTiba, rute.asal, rute.tujuan
          FROM schedules
          JOIN bus ON schedules.busID = bus.busID
          JOIN rute ON bus.ruteID = rute.ruteID
          WHERE schedules.scheduleID = '$scheduleID'";
$result = mysqli_query($con, $query);
$schedule = mysqli_fetch_assoc($result);

if (!$schedule) {
    echo "<p class='text-red-500'>Jadwal tidak ditemukan.</p>";
    exit();
}

// Calculate total price
$totalPrice = $penumpang * $harga; // Use dynamic harga
$biayaLayanan = 2500;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan Tiket</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body class="bg-gray-200 flex justify-center items-center">
    <section class="container mx-auto p-8 my-8 bg-sky-950 rounded-lg max-w-lg min-h-screen">
        <h1 class="text-center text-2xl font-bold text-yellow-500 mb-6">Konfirmasi Pesanan Tiket</h1>

        <div class="bg-white p-6 rounded-lg shadow-md mb-6">
            <h2 class="text-xl font-semibold mb-4">Detail Tiket</h2>
            <p><strong>Asal:</strong> <?= htmlspecialchars($schedule['asal']) ?></p>
            <p><strong>Tujuan:</strong> <?= htmlspecialchars($schedule['tujuan']) ?></p>
            <p><strong>Tanggal Berangkat:</strong> <?= htmlspecialchars($schedule['tglBerangkat']) ?></p>
            <p><strong>Waktu Keberangkatan:</strong> <?= htmlspecialchars($schedule['wktBerangkat']) ?></p>
            <p><strong>Waktu Tiba:</strong> <?= htmlspecialchars($schedule['wktTiba']) ?></p>
            <p><strong>Jumlah Kursi:</strong> <?= htmlspecialchars($schedule['jumlah_kursi']) ?></p>
        </div>

        <div class="bg-gray-100 p-4 rounded-lg">
            <h2 class="text-lg font-semibold mb-2">Payment</h2>
            <div class="text-lg mb-4">
                <div class="flex">
                    <p class="mr-4 font-bold">Jumlah Penumpang: </p>
                    <p><?= htmlspecialchars($penumpang) ?></p>
                </div>
                <div class="flex">
                    <p class="mr-4 font-bold">Harga Per Tiket: </p>
                    <p>Rp <?= number_format($harga, 0, ',', '.') ?></p>
                </div>
                <div class="flex">
                    <p class="mr-4 font-bold">Total Harga Tiket: </p>
                    <p id="total-harga">Rp <?= number_format($totalPrice, 0, ',', '.') ?></p>
                </div>
                <div class="flex">
                    <p class="mr-4 font-bold">Biaya Layanan: </p>
                    <p id="biaya-layanan">Rp. <?= number_format($biayaLayanan, 0, ',', '.') ?></p>
                </div>
                <div class="flex font-bold text-red-500">
                    <p class="mr-4 font-bold">Total: </p>
                    <p id="total-semua">Rp. <?= number_format($totalPrice + $biayaLayanan, 0, ',', '.') ?></p>
                </div>
            </div>
            <div>
                <h3 class="text-sm mb-2">Metode Pembayaran</h3>
                <div class="space-y-2">
                    <div>
                        <label class="flex items-center">
                            <input type="radio" name="payment" class="mr-2">
                            Virtual Account
                        </label>
                    </div>
                    <div>
                        <label class="flex items-center">
                            <input type="radio" name="payment" class="mr-2">
                            Pembayaran Instan
                        </label>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex justify-center mt-6">
            <form action="../proses/proses_pesan.php" method="POST">
                <input type="hidden" name="scheduleID" value="<?= htmlspecialchars($scheduleID) ?>">
                <input type="hidden" name="penumpang" value="<?= htmlspecialchars($penumpang) ?>">
                <input type="hidden" name="berangkat" value="<?= htmlspecialchars($berangkat) ?>">
                <input type="hidden" name="tujuan" value="<?= htmlspecialchars($tujuan) ?>">
                <input type="hidden" name="tanggal" value="<?= htmlspecialchars($tanggal) ?>">
                <input type="hidden" name="harga" value="<?= htmlspecialchars($harga) ?>">
                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Konfirmasi Pesanan</button>
            </form>
        </div>
    </section>
</body>
<script>
    feather.replace();

    // Calculate and update total price
    const totalPrice = <?= $totalPrice ?>;
    const biayaLayanan = <?= $biayaLayanan ?>;
    const totalSemua = totalPrice + biayaLayanan;

    document.getElementById('total-harga').textContent = 'Rp. ' + new Intl.NumberFormat('id-ID').format(totalPrice);
    document.getElementById('total-semua').textContent = 'Rp. ' + new Intl.NumberFormat('id-ID').format(totalSemua);
</script>
</html>
