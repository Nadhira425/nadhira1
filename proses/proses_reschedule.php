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
$newDate = $_POST['newDate'];
$newTime = $_POST['newTime'];
$userID = $_SESSION['userID']; // Retrieve userID from session

// Insert the rescheduling request into a separate table for admin approval
$query = "INSERT INTO reschedule_requests (bookingID, userID, newDate, newTime, status) VALUES ('$bookingID', '$userID', '$newDate', '$newTime', 'pending')";
$result = mysqli_query($con, $query);

if ($result) {
    echo "<p class='text-green-500'>Permintaan reschedule telah dikirim untuk persetujuan admin.</p>";
    header('Location: ../dashboard_user.php');
} else {
    echo "<p class='text-red-500'>Terjadi kesalahan saat mengirim permintaan reschedule: " . mysqli_error($con) . "</p>";
}
?>
