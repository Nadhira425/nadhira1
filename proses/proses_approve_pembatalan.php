<?php
session_start();
require '../koneksi.php';

header('Content-Type: application/json');

// Inisialisasi respons
$response = ['success' => false, 'message' => 'Terjadi kesalahan.'];

try {
    // Redirect if not logged in as admin
    if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
        throw new Exception('Unauthorized access.');
    }

    $requestID = $_POST['requestID'];
    $approve = $_POST['approve'];

    // Get the cancellation request details
    $query = "SELECT * FROM cancellation_requests WHERE id = '$requestID'";
    $result = mysqli_query($con, $query);

    if (!$result || mysqli_num_rows($result) == 0) {
        throw new Exception('Request not found.');
    }

    $request = mysqli_fetch_assoc($result);
    $bookingID = $request['bookingID'];

    if ($approve == '1') {
        // Delete the booking
        $deleteBooking = "DELETE FROM bookings WHERE bookingID = '$bookingID'";
        if (!mysqli_query($con, $deleteBooking)) {
            throw new Exception('Failed to delete booking: ' . mysqli_error($con));
        }

        // Update the cancellation request status to 'approved'
        $updateRequest = "UPDATE cancellation_requests SET status = 'approved' WHERE id = '$requestID'";
        if (!mysqli_query($con, $updateRequest)) {
            throw new Exception('Failed to update request status: ' . mysqli_error($con));
        }

        $response['success'] = true;
        $response['message'] = 'Permintaan pembatalan disetujui.';
    } else {
        // Reject the cancellation
        $updateRequest = "UPDATE cancellation_requests SET status = 'rejected' WHERE id = '$requestID'";
        if (!mysqli_query($con, $updateRequest)) {
            throw new Exception('Failed to update request status: ' . mysqli_error($con));
        }

        $response['success'] = true;
        $response['message'] = 'Permintaan pembatalan ditolak.';
    }
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>
