<?php
session_start();
require '../koneksi.php';

// Redirect if not logged in as admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header('Location:../login/login.php');
    exit();
}

// Retrieve form data
$requestID = $_POST['requestID'];
$approve = $_POST['approve'];

// Initialize response array
$response = [
    'success' => false,
    'message' => 'Terjadi kesalahan saat memproses permintaan.'
];

if ($approve == '1') {
    // Fetch the request details
    $query = "SELECT * FROM reschedule_requests WHERE id = '$requestID'";
    $result = mysqli_query($con, $query);
    $request = mysqli_fetch_assoc($result);

    // Update the booking schedule
    $updateQuery = "UPDATE schedules
                    JOIN bookings ON schedules.scheduleID = bookings.scheduleID
                    SET schedules.tglBerangkat = '{$request['newDate']}', schedules.wktBerangkat = '{$request['newTime']}'
                    WHERE bookings.bookingID = '{$request['bookingID']}'";
    mysqli_query($con, $updateQuery);

    // Mark the request as approved
    $statusQuery = "UPDATE reschedule_requests SET status = 'approved' WHERE id = '$requestID'";
    if (mysqli_query($con, $statusQuery)) {
        $response['success'] = true;
        $response['message'] = 'Permintaan reschedule telah disetujui.';
    }
} else {
    // Mark the request as rejected
    $statusQuery = "UPDATE reschedule_requests SET status = 'rejected' WHERE id = '$requestID'";
    if (mysqli_query($con, $statusQuery)) {
        $response['success'] = true;
        $response['message'] = 'Permintaan reschedule telah ditolak.';
    }
}

// Send JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
