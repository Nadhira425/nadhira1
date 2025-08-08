<?php
require('../koneksi.php');

$userSudahAda = ''; // Inisialisasi variabel
$regisGagal = '';   // Inisialisasi variabel
$verifikasiGagal = ''; // Inisialisasi variabel untuk verifikasi

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role']; // Ambil nilai role dari selectbox
    $verifikasiPassword = $_POST['verifikasi_password']; // Ambil password untuk verifikasi

    // Cek apakah username sudah ada dalam database
    $checkQuery = mysqli_query($con, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($checkQuery) > 0) {
        $userSudahAda = "<div class='text-red-500 text-sm mt-2'>Username Telah Digunakan, Silahkan Gunakan Username Lain!</div>";
    } else {
        // Verifikasi password admin/owner jika role adalah admin atau owner
        if ($role == 'admin' || $role == 'owner') {
            // Cari admin/owner yang sudah ada untuk verifikasi
            $queryAdminOwner = mysqli_query($con, "SELECT * FROM users WHERE role='$role' LIMIT 1");
            $dataAdminOwner = mysqli_fetch_array($queryAdminOwner);

            if ($dataAdminOwner && password_verify($verifikasiPassword, $dataAdminOwner['password'])) {
                // Password admin/owner benar, lanjutkan pendaftaran
                $encriptPass = password_hash($password, PASSWORD_DEFAULT);
                $query = mysqli_query($con, "INSERT INTO users (username, password, role) VALUES ('$username','$encriptPass', '$role')");
                if ($query) {
                    header('location:login.php');
                } else {
                    $regisGagal = "<div class='text-red-500 text-sm mt-2'>Registrasi Gagal, Silahkan Coba Lagi!</div>";
                }
            } else {
                // Password admin/owner salah
                $verifikasiGagal = "<div class='text-red-500 text-sm mt-2'>Password Admin/Owner Salah!</div>";
            }
        } else {
            // Jika bukan admin/owner, langsung lakukan pendaftaran
            $encriptPass = password_hash($password, PASSWORD_DEFAULT);
            $query = mysqli_query($con, "INSERT INTO users (username, password, role) VALUES ('$username','$encriptPass', '$role')");
            if ($query) {
                header('location:login.php');
            } else {
                $regisGagal = "<div class='text-red-500 text-sm mt-2'>Registrasi Gagal, Silahkan Coba Lagi!</div>";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="icon" href="../icon/dashboard.png" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <section class="flex justify-center items-center h-screen bg-cover bg-no-repeat bg-fixed" style="background-image: url(../img/map.jpg)">
        <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md">
            <h2 class="text-2xl font-bold mb-6 text-center">Daftar</h2>
            <form method="post">
                <div class="mb-4">
                    <label class="block text-gray-700">Daftar Sebagai:</label>
                    <select name="role" class="block w-full mt-2 p-2 border border-gray-300 rounded" id="role">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                        <option value="owner">Owner</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Username:</label>
                    <input type="text" name="username" class="block w-full mt-2 p-2 border border-gray-300 rounded" />
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Password:</label>
                    <input type="password" name="password" class="block w-full mt-2 p-2 border border-gray-300 rounded" />
                </div>
                <div class="mb-4 hidden" id="verifikasi-password-container">
                    <label class="block text-gray-700">Password Verifikasi Admin/Owner:</label>
                    <input type="password" name="verifikasi_password" id="verifikasi-password" class="block w-full mt-2 p-2 border border-gray-300 rounded" />
                </div>
                <?php echo $userSudahAda . $regisGagal . $verifikasiGagal ?>
                <button type="submit" name="register" class="w-full bg-blue-500 text-white py-2 rounded mt-4 hover:bg-blue-600">
                    Register
                </button>
                <div class="text-center mt-4">
                    <p>Already have an account? <a href="login.php" class="text-blue-500">LogIn</a></p>
                </div>
            </form>
        </div>
    </section>

    <script>
        // Menampilkan atau menyembunyikan field verifikasi password berdasarkan role yang dipilih
        document.getElementById('role').addEventListener('change', function() {
            var verifikasiContainer = document.getElementById('verifikasi-password-container');
            if (this.value == 'admin' || this.value == 'owner') {
                verifikasiContainer.classList.remove('hidden');
            } else {
                verifikasiContainer.classList.add('hidden');
            }
        });
    </script>
</body>

</html>