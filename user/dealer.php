<?php
include "../base/baseurl.php";
require_once __DIR__ . "/../koneksi.php";

$sql = "SELECT * FROM tb_dealer";
$sql_eksekusi = mysqli_query($koneksi, $sql);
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
    <?php include "../components/user/header.php"; ?>

    <!-- Background Section -->
    <div class="row g-0" style="padding: 140px 0 60px 120px; background-image: url(<?= base_url . "assets/banner/bannerproduk.png"; ?>);">
        <div class="lg:col-4">
            <h1 class="fw-bold">Dealer</h1>
            <p>Wimcycle menghadirkan produk sepedanya ke berbagai kota dengan dealer yang hebat.</p>
        </div>
    </div>

    <div class="container">
        <div class="row gap-2">
            <?php while ($data = mysqli_fetch_array($sql_eksekusi)) : ?>
                <div class="lg:col-3 md:col-6 col-12 my-2">
                    <div class="card h-100" style="width: 18rem;">
                        <div class="card-header bg-warning">
                            <h4 class="fw-bold text-center"><?= $data['nama_dealer'] ?></h4>
                        </div>
                        <ul class="list-group">
                            <li class="list-group-item">
                                <i class="bi bi-house-fill"></i>
                                <?= $data['alamat']; ?>
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-telephone-fill"></i>
                                <?= $data['no_telp']; ?>
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-envelope-fill"></i>
                                <?= $data['email']; ?>
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-instagram"></i>
                                <?= $data['instagram']; ?>
                            </li>
                            <li class="list-group-item">
                                <a href="<?= base_url . "user/errorpage.php"; ?>" class="btn btn-solid theme-primary w-100">Kunjungi Dealer</a>
                            </li>
                        </ul>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php include "../components/user/footer.php"; ?>
</body>

</html>