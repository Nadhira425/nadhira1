<?php
session_start();

require 'koneksi.php';

// Restrict access to admin role
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
  header('Location:login/login.php');
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/feather-icons"></script>
  <title>ABC HOLIDAYS</title>
</head>

<body class="text-white">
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

  <div class="flex justify-center items-center h-screen bg-cover bg-no-repeat bg-fixed" style="background-image: url(img/map.jpg)">
    <div class="bg-sky-950 p-10 rounded-lg max-w-lg w-full">
      <h1 class="text-3xl text-center text-yellow-300 font-bold mb-6">Pilih Tiket</h1>

      <form action="tiket/pesan_tiket.php" method="POST" class="space-y-4">
        <div class="form-group">
          <label for="berangkat" class="block text-sm font-medium">Mau Berangkat Darimana?</label>
          <select name="berangkat" id="berangkat" class="w-full mt-1 p-2.5 bg-sky-800 rounded-md text-white">
            <option value="">Pilih Keberangkatan</option>
            <option value="jakarta">Jakarta</option>
            <option value="bandung">Bandung</option>
            <option value="surabaya">Surabaya</option>
          </select>
        </div>
        <div class="form-group">
          <label for="tujuan" class="block text-sm font-medium">Tentukan Tujuan</label>
          <select name="tujuan" id="tujuan" class="w-full mt-1 p-2.5 bg-sky-800 rounded-md text-white">
            <option value="">Pilih Tujuan</option>
            <option value="jakarta">Jakarta</option>
            <option value="bandung">Bandung</option>
            <option value="surabaya">Surabaya</option>
          </select>
        </div>
        <div class="form-group">
          <label for="tanggal" class="block text-sm font-medium">Tanggal Berangkat</label>
          <input type="date" name="tanggal" id="tanggal" class="w-full mt-1 p-2.5 bg-sky-800 rounded-md text-white">
        </div>
        <div class="form-group">
          <label for="penumpang" class="block text-sm font-medium">Jumlah Penumpang</label>
          <select name="penumpang" id="penumpang" class="w-full mt-1 p-2.5 bg-sky-800 rounded-md text-white">
            <option value="1">1 Orang</option>
            <option value="2">2 Orang</option>
            <option value="3">3 Orang</option>
          </select>
        </div>
        <button type="submit" class="w-full mt-4 py-2 bg-green-500 hover:bg-green-600 rounded-md text-white font-semibold">Cari Jadwal <span class="text-yellow-300">→</span></button>
      </form>
      <button  onclick="location.href='dashboard_user.php'" class="w-full mt-4 py-2 bg-cyan-500 hover:bg-cyan-600 rounded-md text-white font-semibold">Kembali<span class="text-yellow-300"></span></button>

    </div>
  </div>
</body>
<script>feather.replace();</script>
</html>