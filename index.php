<?php
session_start();
$title = $_SESSION['title'] = "Wimcycle | Sepeda Anak Indonesia";

include "base/baseurl.php";
include "koneksi.php";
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

<body class="contains-inline">

    <?php
    include "components/user/header.php";
    include "components/user/banner.php";
    include "components/user/content.php";
    include "components/user/footer.php";
    ?>

</body>

</html>