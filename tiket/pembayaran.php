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
  <title>ABC HOLIDAYS</title>
</head>

<body class="text-white">
  <!-- Navbar -->
  <!-- Main Content -->
  <div class="flex justify-center items-center h-screen bg-cover bg-no-repeat bg-fixed mt-8" style="background-image: url(../img/map.jpg)">
    <div class="bg-sky-950 p-8 rounded-lg max-w-md w-full">
      <h1 class="text-3xl text-center text-yellow-300 font-bold mb-6">Konfirmasi Pemesanan</h1>

      <!-- Ticket Info -->
      <div class="bg-gray-900 p-4 rounded-lg mb-4">
        <h2 class="text-xl font-semibold mb-2">My Ticket</h2>
        <div class="flex justify-between items-center">
          <div>
            <p>Bandung <span class="text-yellow-300">→</span> Jakarta</p>
            <p>Kamis, 22 Februari 2024</p>
            <p>ID: 123456</p>
          </div>
          <div>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=Sample" alt="QR Code">
          </div>
        </div>
      </div>

      <!-- Booking Info -->
      <div class="bg-gray-900 p-4 rounded-lg mb-4">
        <h2 class="text-xl font-semibold mb-2">Data Pemesanan</h2>
        <p>Syahrial Umran Farohani</p>
        <p>syahrial9891@gmail.com</p>
        <p>+6285262822898</p>
      </div>

      <!-- Seat Selection -->
      <!-- <div class="bg-gray-900 p-4 rounded-lg mb-4">
        <h2 class="text-xl font-semibold mb-2">Pilih Kursi</h2>
        <p>Nomor Kursi: 4A</p>
      </div> -->

      <!-- Payment Info -->
      <div class="bg-gray-900 p-4 rounded-lg mb-4">
        <h2 class="text-xl font-semibold mb-2">Payment</h2>
        <p>Rincian Harga:</p>
        <ul class="mb-4">
          <li>Nominal Tiket: Rp. 155.000</li>
          <li>Biaya Asuransi: Rp. 1.000</li>
          <li>Biaya Layanan: Rp. 10.000</li>
          <li>Total: Rp. 166.000</li>
        </ul>
        <p>Metode Pembayaran:</p>
        <form action="#" method="POST">
          <div class="mb-2">
            <input type="radio" name="payment" value="bca" id="bca" class="mr-2">
            <label for="bca">BCA - Virtual Account</label>
          </div>
          <div class="mb-2">
            <input type="radio" name="payment" value="bni" id="bni" class="mr-2">
            <label for="bni">BNI - Virtual Account</label>
          </div>
          <div class="mb-4">
            <input type="radio" name="payment" value="mandiri" id="mandiri" class="mr-2">
            <label for="mandiri">Mandiri - Virtual Account</label>
          </div>
          <button type="submit" class="w-full bg-green-500 hover:bg-green-600 rounded-md py-2 font-semibold">Bayar</button>
        </form>
      </div>
    </div>
  </div>
</body>

</html>