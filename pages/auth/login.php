<?php
session_start();
$_SESSION['title'] = "Login Page";

if (isset($_SESSION['title'])) {
    $title = $_SESSION['title'];
} else {
    $title = "ERROR";
}

include "../../baseurl.php";
include "../../koneksi.php";
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link rel="stylesheet" href="<?= base_url . "node_modules/bootstrap/dist/css/bootstrap.css"; ?>">
</head>

<body class="contains-inline">
    <div class="container">
        <div class="row min-vh-100 align-items-center">
            <div class="lg:col-6 d-flex justify-content-center">
                <form action="<?= base_url . "logic/login_handler.php"; ?>" method="POST" class="d-flex flex-column gap-2 w-100" style="max-width: 28rem;">
                    <a class="btn btn-outline-primary w-25" href="<?= base_url . "index.php"; ?>">Kembali</a>

                    <?php
                    $pesan_error = "";

                    if (isset($_GET['pesan_error'])) {
                        $pesan_error = $_GET['pesan_error'];
                    }
                    ?>

                    <?php if ($pesan_error) : ?>
                        <p class="bg-danger rounded fg-white p-2"><?= $pesan_error; ?></p>
                    <?php endif; ?>

                    <label for="email">Email</label>
                    <input type="email" name="email" class="form-control" require>
                    <label for="password">Password</label>
                    <input type="password" name="password" class="form-control" require>
                    <button type="submit" class="btn btn-solid theme-primary w-100">Login</button>
                </form>
            </div>
            <div class="lg:col-6 d-flex justify-content-center">
                <div class="card align-items-center h-100">
                    <img src="<?= base_url . "assets/404.png"; ?>" alt="Gambar Login" class="w-100">
                </div>
            </div>
        </div>
    </div>
</body>

</html>