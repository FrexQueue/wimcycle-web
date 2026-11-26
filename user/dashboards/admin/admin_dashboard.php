<?php
session_start();

include "../../../koneksi.php";
include "../../../base/baseurl.php";
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?= base_url . "node_modules/bootstrap/dist/css/bootstrap.css"; ?>">
    <link rel="stylesheet" href="<?= base_url . "node_modules/bootstrap-icons/font/bootstrap-icons.css"; ?>">
</head>
<body class="contains-inline">
    <?php include "../../../components/admin/header.php"; ?>
    <h1 style="margin: 100px;">Selamat Datang di Dashboard Admin</h1>
</body>
</html>