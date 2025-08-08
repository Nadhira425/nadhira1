<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
    header('Location:../login/login.php');
    exit();
}

if (isset($_GET['status']) && $_GET['status'] == 'success') {
    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Konfirmasi Tiket</title>
        <script src='https://cdn.tailwindcss.com'></script>
    </head>
    <body class='bg-gray-200'>
        <section class='container mx-auto p-8 mt-8 rounded-lg bg-sky-950'>
            <h1 class='text-center text-2xl font-bold text-yellow-500 mb-6'>Konfirmasi Tiket</h1>
            <div class='bg-white p-6 rounded-lg shadow-md text-center'>
                <h2 class='text-xl font-bold mb-4'>Pemesanan Berhasil!</h2>
                <p class='mb-4'>Terima kasih telah memesan tiket dengan kami. Detail pemesanan Anda telah berhasil disimpan.</p>
                <button onclick=\"location.href='../dashboard_user.php'\" class='bg-green-500 hover:bg-green-700 text-gray-700 font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline'>Kembali ke Halaman Pesan Tiket</button>
            </div>
        </section>
    </body>
    </html>
    ";
} else {
    header('Location: ../dashboard_user.php');
    exit();
}
?>
