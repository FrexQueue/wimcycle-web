<?php
session_start();
$title = $_SESSION['title'] = "Wimcycle | O-Oh!";

include "../base/baseurl.php";
include "../koneksi.php";
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link rel="stylesheet" href="<?= base_url . "node_modules/bootstrap/dist/css/bootstrap.css"; ?>">
    <link rel="stylesheet" href="<?= base_url . "node_modules/bootstrap-icons/font/bootstrap-icons.css"; ?>">
</head>

<body>

    <!-- Awal Konten -->
    <div class="container d-flex align-items-center justify-content-around" style="margin-top: 100px; margin-bottom: 50px;">
        <img src="<?= base_url . "assets/error/404.png"; ?>" alt="Even this image is error!" width="30%">
        <div class="flex-column">
            <h1 class="fw-bold">STILL IN PROGRESS!</h1>
            <div class="d-flex fs-lg gap-2">
                <p>We're trying to make this fast. Please</p>
                <a href="javascript:history.back();" class="text-decoration-none">go back.</a>
            </div>
        </div>
    </div>
    <!-- Akhir Konten -->

</body>

</html>