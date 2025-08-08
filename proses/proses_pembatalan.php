<?php
session_start();
require '../koneksi.php';

// Redirect if not logged in as user
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
    header('Location:../login/login.php');
    exit();
}

// Retrieve form data
$bookingID = $_POST['bookingID'];
$userID = $_SESSION['userID'];

// Insert the cancellation request into a separate table for admin approval
$query = "INSERT INTO cancellation_requests (bookingID, userID, status) VALUES ('$bookingID', '$userID', 'pending')";
$result = mysqli_query($con, $query);

if ($result) {
    echo "<p class='text-green-500'>Permintaan pembatalan telah dikirim untuk persetujuan admin.</p>";
    header('Location:../tiket/pembatalan_tiket.php');
} else {
    echo "<p class='text-red-500'>Terjadi kesalahan saat mengirim permintaan pembatalan.</p>";
}
?>
