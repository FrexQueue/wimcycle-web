<?php
require_once __DIR__ . '/../koneksi.php';

$email = "";
$password = "";

if (!isset($_POST['email']) && !isset($_POST['password'])) {
    header("Location:../pages/auth/login.php?pesan_error=Email atau password salah!");
} else {
    $email = $_POST['email'];
    $password = $_POST['password'];
}

//User Indentifier
$hash = md5($password);

$sql = "SELECT * FROM tb_users WHERE email = '$email' LIMIT 1";
$query = mysqli_query($koneksi, $sql);
$found = mysqli_fetch_array($query);

if (!$found || count($found) < 1) {
    header("Location:../pages/auth/login.php?pesan_error=Email tidak terdaftar!");
} elseif ($found['password'] == $hash) {
    session_start();
    $_SESSION['email'] = $email;
    $_SESSION['is_logged'] = 1;

    if ($found['role'] == "admin") {
        header("Location:../pages/dashboards/admin/admin_dashboard.php?pesan_success=Login Berhasil!");
    } elseif ($found['role'] == "superadmin") {
        header("Location:../pages/dashboards/superadmin/superadmin_dashboard.php?pesan_success=Login Berhasil!");
    } elseif ($found['role'] == 'dealer') {
        header("Location:../pages/dashboards/dealer/dealer_dashboard.php?pesan_success=Login Berhasil!");
    } else {
        header("Location:../pages/auth/login.php?pesan_error=Tidak boleh masuk!");
    }
} else {
    header("Location:../pages/auth/login.php?pesan_error=Internal server error!");
}
