<?php
session_start();
require('../koneksi.php');

$pwsalah = '';
$usernamesalah = '';

if (isset($_POST['login'])) {
    $role = $_POST['role'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($con, "SELECT * FROM users WHERE username = '$username'");
    $count = mysqli_num_rows($query);
    $data = mysqli_fetch_array($query);

    if ($count > 0) {
        if (password_verify($password, $data['password'])) {
            if ($data['role'] === $role) {
                $_SESSION['username'] = $data['username'];
                $_SESSION['role'] = $role;
                $_SESSION['userID'] = $data['userID'];
                $_SESSION['login'] = true;

                if ($role == 'admin') {
                    header('Location:../dashboard_admin.php');
                } elseif ($role == 'owner') {
                    header('Location:../dashboard_owner.php');
                } elseif ($role == 'user') {
                    header('Location:../dashboard_user.php');
                } else {
                    header('Location: login.php');
                }
                exit();
            } else {
                $usernamesalah = "<div class='text-red-500 text-sm mt-2'>Role tidak sesuai dengan akun!</div>";
            }
        } else {
            $pwsalah = "<div class='text-red-500 text-sm mt-2'>Password salah!</div>";
        }
    } else {
        $usernamesalah = "<div class='text-red-500 text-sm mt-2'>User tidak ditemukan!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LogIn</title>
    <link rel="icon" href="../icon/dashboard.png" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <section class="flex justify-center items-center h-screen bg-cover bg-no-repeat bg-fixed" style="background-image: url(../img/map.jpg)">
        <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md">
            <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>
            <form method="post">
                <div class="mb-4">
                    <label class="block text-gray-700">Login Sebagai:</label>
                    <select name="role" class="block w-full mt-2 p-2 border border-gray-300 rounded">
                        <option value="admin">Admin</option>
                        <option value="owner">Owner</option>
                        <option value="user">User</option>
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
                <?php echo $pwsalah . $usernamesalah; ?>
                <button type="submit" name="login" class="w-full bg-blue-500 text-white py-2 rounded mt-4 hover:bg-blue-600">
                    Login
                </button>
                <div class="text-center mt-4">
                    <p>Do not have an account? <a href="register.php" class="text-blue-500">Register</a></p>
                </div>
            </form>
            <div class="flex justify-center mt-8">
                <a href="../about_us.php" class="bg-sky-950 text-white py-2 px-4 rounded hover:bg-sky-700">About Us</a>
            </div>
        </div>
    </section>
</body>

</html>
