<?php
session_start();

include __DIR__ . "/../baseurl.php";
require_once __DIR__ . "/../koneksi.php";

$sql = "SELECT * FROM tb_users WHERE email = '$email' LIMIT 1";
$sql_eksekusi = mysqli_query($koneksi, $sql);
$user_data = mysqli_fetch_array($sql_eksekusi);

if ($user_data['role'] == 'admin' || $user_data['role'] == 'superadmin') {
    session_destroy();
    header("Location:../pages/auth/login.php?pesan_success=Logout Berhasil!");
} else {
    session_destroy();
    header("Location:../pages/auth/login.php?pesan_success=Logout Berhasil!");
}
?>