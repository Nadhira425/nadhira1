<?php
session_start();
require 'koneksi.php';

// Redirect if not logged in as admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header('Location:login/login.php');
    exit();
}

// Fetch only pending rescheduling requests
$query = "SELECT reschedule_requests.*, bookings.scheduleID, bookings.penumpang, schedules.tglBerangkat, schedules.wktBerangkat, rute.asal, rute.tujuan
          FROM reschedule_requests
          JOIN bookings ON reschedule_requests.bookingID = bookings.bookingID
          JOIN schedules ON bookings.scheduleID = schedules.scheduleID
          JOIN bus ON schedules.busID = bus.busID
          JOIN rute ON bus.ruteID = rute.ruteID
          WHERE reschedule_requests.status = 'pending'";
$result = mysqli_query($con, $query);
$requests = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approve Reschedule Requests</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200">
    <section class="container mx-auto p-8 mt-8 rounded-lg bg-sky-950">
        <h1 class="text-center text-2xl font-bold text-yellow-500 mb-6">Approve Reschedule Requests</h1>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Schedule ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tujuan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Berangkat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Berangkat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Penumpang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Baru</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Baru</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($requests as $request): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($request['bookingID']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($request['scheduleID']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($request['asal']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($request['tujuan']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($request['tglBerangkat']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($request['wktBerangkat']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($request['penumpang']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($request['newDate']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($request['newTime']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <form class="reschedule-form" data-request-id="<?= htmlspecialchars($request['id']) ?>">
                                    <input type="hidden" name="requestID" value="<?= htmlspecialchars($request['id']) ?>">
                                    <input type="hidden" name="approve" value="1">
                                    <button type="button" class="approve-btn bg-green-500 text-white px-4 py-2 rounded">Approve</button>
                                    <button type="button" class="reject-btn bg-red-500 text-white px-4 py-2 rounded">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <button onclick="location.href='dashboard_admin.php'" class="w-full bg-blue-500 text-white py-2 rounded mt-4 hover:bg-blue-600">
            kembali
        </button>
    </section>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.approve-btn, .reject-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const form = this.closest('form');
                    const requestID = form.querySelector('input[name="requestID"]').value;
                    const approve = form.querySelector('input[name="approve"]').value;

                    const confirmationMessage = approve === '1'
                        ? 'Apakah Anda yakin ingin menyetujui permintaan reschedule ini?'
                        : 'Apakah Anda yakin ingin menolak permintaan reschedule ini?';

                    if (confirm(confirmationMessage)) {
                        fetch('proses/proses_approve_reschedule.php', {
                            method: 'POST',
                            body: new URLSearchParams(new FormData(form))
                        })
                        .then(response => response.json())
                        .then(data => {
                            alert(data.message); // Show the response message
                            if (data.success) {
                                // Remove the row from the table
                                form.closest('tr').remove();
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Terjadi kesalahan saat memproses permintaan.');
                        });
                    }
                });
            });
        });
    </script>

</body>
</html>
