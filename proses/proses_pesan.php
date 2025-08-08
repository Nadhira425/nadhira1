<?php
session_start();
require '../koneksi.php';

// Redirect if not logged in as user
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
    header('Location:../login/login.php');
    exit();
}

// Get parameters from POST request
$scheduleID = isset($_POST['scheduleID']) ? mysqli_real_escape_string($con, $_POST['scheduleID']) : '';
$penumpang = isset($_POST['penumpang']) ? mysqli_real_escape_string($con, $_POST['penumpang']) : '';
$berangkat = isset($_POST['berangkat']) ? mysqli_real_escape_string($con, $_POST['berangkat']) : '';
$tujuan = isset($_POST['tujuan']) ? mysqli_real_escape_string($con, $_POST['tujuan']) : '';
$tanggal = isset($_POST['tanggal']) ? mysqli_real_escape_string($con, $_POST['tanggal']) : '';

// Check available seats
$query = "SELECT bus.jumlah_kursi FROM schedules
          JOIN bus ON schedules.busID = bus.busID
          WHERE schedules.scheduleID = '$scheduleID'";
$result = mysqli_query($con, $query);
$bus = mysqli_fetch_assoc($result);

if (!$bus || $bus['jumlah_kursi'] < $penumpang) {
    echo "<p class='text-red-500'>Maaf, kursi tidak cukup.</p>";
    exit();
}

// Insert booking into the database
$query = "INSERT INTO bookings (userID, scheduleID, penumpang) VALUES
          ('{$_SESSION['userID']}', '$scheduleID', '$penumpang')";

if (mysqli_query($con, $query)) {
    // Update seat count
    $newSeats = $bus['jumlah_kursi'] - $penumpang;
    $query = "UPDATE bus SET jumlah_kursi = $newSeats WHERE busID = (SELECT busID FROM schedules WHERE scheduleID = '$scheduleID')";
    mysqli_query($con, $query);
    
    header('Location:../pembayaran_sukses.php');;
} else {
    echo "<p class='text-red-500'>Terjadi kesalahan dalam pemesanan: " . mysqli_error($con) . "</p>";
}
?>
