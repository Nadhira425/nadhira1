<?php
session_start();

require 'koneksi.php';

// Restrict access to admin role
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
    header('Location:login/login.php');
    exit();
}
?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <title>Dashboard</title>
</head>

<body>

    <div class="h-screen bg-cover bg-no-repeat bg-fixed" style="background-image: url('img/map.jpg')">

        <nav class="bg-gray-800">
            <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
                <div class="relative flex h-16 items-center justify-between">
                    <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">
                        <div class="flex flex-shrink-0 items-center">
                            <img class="h-8 w-auto" src="img/bus.png" alt="Your Company">
                        </div>
                        <div class="hidden ml-6 sm:block">
                            <div class="flex space-x-4">
                                <a href="#" class="rounde   d-md bg-gray-900 px-3 py-2 text-sm font-medium text-white" aria-current="page">Dashboard</a>
                            </div>
                        </div>
                    </div>
                    <div class="hidden ml-6 sm:block">
                        <div class="flex space-x-4">
                            <a href="login/logout.php" class="rounded-md flex w-max bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-800" aria-current="page"><p class="mr-2">LogOut</p> <i data-feather="log-out"></i></a>
                            
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <div class="container m-auto text-center py-20 px-6 opacity-100">
            <h2 class="text-4xl font-bold mb-2 text-black">Bus Bound</h2>
            <h3 class="text-2xl mb-8 text-black-200">Tempat Pemesanan Tiket Bus Terbaik</h3>
        </div>

        <div class="container mt-32 mx-auto">
            <div class="bg-sky-950 p-3 rounded-md shadow-md">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    
                    <!-- Menu 1: Pesan Tiket -->
                    <div class="bg-white p-4 rounded-md shadow-md text-center">
                        <img src="img/pesan.png" alt="Pesan Tiket" class="mx-auto h-16 mb-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Pesan Tiket</h3>
                        <p class="text-gray-600 mb-4">Cari Tiket Yang Dibutuhkan</p>
                        <button onclick="location.href='index_user.php'" class="bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-600">Pesan</button>
                    </div>

                    <!-- Menu 2: Tiketku -->
                    <div class="bg-white p-4 rounded-md shadow-md text-center">
                        <img src="img/tiket.png" alt="Tiketku" class="mx-auto h-16 mb-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Tiketku</h3>
                        <p class="text-gray-600 mb-4">Cek Tiket Yang Sudah Anda Pesan</p>
                        <button onclick="location.href='tiket/lihat_tiket.php'" class="bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-600">Cek</button>
                    </div>

                    <!-- Menu 3: Reschedule Tiket -->
                    <div class="bg-white p-4 rounded-md shadow-md text-center">
                        <img src="img/calendar.png" alt="Reschedule Tiket" class="mx-auto h-16 mb-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Reschedule Tiket</h3>
                        <p class="text-gray-600 mb-4">Ajukan Permohonan Reschedule</p>
                        <button onclick="location.href='tiket/reschedule_tiket.php'" class="bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-600">Ajukan Reschedule</button>
                    </div>

                    <!-- Menu 4: Pembatalan Tiket -->
                    <div class="bg-white p-4 rounded-md shadow-md text-center">
                        <img src="img/cancel.png" alt="Pembatalan Tiket" class="mx-auto h-16 mb-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Pembatalan Tiket</h3>
                        <p class="text-gray-600 mb-4">Ajukan Permohonan Pembatalan</p>
                        <button onclick="location.href='tiket/pembatalan_tiket.php'" class="bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-600">Ajukan Pembatalan</button>
                    </div>

                </div>
            </div>
        </div>

    </div>
    <script>feather.replace();</script>
    
</body>

</html>