<?php
session_start();
$title = $_SESSION['title'] = "Detail Produk";

include "../../koneksi.php";
include "../../base/baseurl.php";

if (isset($_GET['id_sepeda'])) {
    $id_sepeda = $_GET['id_sepeda'];
} else {
    $id_sepeda = 0;
}

global $koneksi;
$sql_produk = "SELECT tb_sepeda.*, nama_dealer, nama_kategori, stok FROM tb_sepeda INNER JOIN tb_kategori ON tb_kategori.id_kategori = tb_sepeda.id_kategori INNER JOIN tb_stok ON tb_stok.id_sepeda = tb_sepeda.id_sepeda INNER JOIN tb_dealer ON tb_dealer.id_dealer = tb_stok.id_dealer WHERE tb_sepeda.id_sepeda = '$id_sepeda'";
$sql_eksekusi_produk = mysqli_query($koneksi, $sql_produk);
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link rel="stylesheet" href="<?= base_url . "node_modules/bootstrap/dist/css/bootstrap.css" ?>">
    <link rel="stylesheet" href="<?= base_url . "node_modules/bootstrap-icons/font/bootstrap-icons.css"; ?>">
</head>

<style>
    .content {
        margin-top: 150px;
        margin-bottom: 100px;
    }

    .content h1 {
        font-size: 40px;
    }
</style>

<body class="contains-inline">
    <?php include "../../components/user/header.php"; ?>

    <div class="container">
        <?php if ($id_sepeda) : $data = mysqli_fetch_array($sql_eksekusi_produk); ?>
            <div class="content d-flex flex-column gap-5 justify-content-between">
                <div class="row">
                    <div class="lg:col-2">
                        <div class="card h-100 w-100">
                            <img src="" alt="<?= $data['tipe_sepeda']; ?>">
                        </div>
                    </div>
                    <div class="flex-column lg:col-6">
                        <h1><?= $data['tipe_sepeda']; ?></h1>
                        <h3 class="fg-success"><?= "Rp" . number_format($data['harga'], 0, ',', '.'); ?></h3>
                    </div>
                    <div class="d-flex flex-column gap-3 lg:col-3">
                        <a href="<?= base_url . "user/errorpage.php"; ?>" class="btn btn-outline theme-success w-100">Beli Langsung</a>
                        <a href="<?= base_url . "user/errorpage.php"; ?>" class="btn btn-solid theme-warning w-100">
                            <i class="bi bi-bag-plus-fill"></i>
                            Keranjang
                        </a>
                    </div>
                </div>
                <div class="row justify-content-between">
                    <div class="lg:col-6">
                        <h2>Keterangan</h2>
                        <div class="contains-inline gap-2 d-flex flex-column">
                            <ul class="list-group list-group-horizontal">
                                <li class="list-group-item">Stok:</li>
                                <li class="list-group-item"><?= $data['stok']; ?></li>
                            </ul>
                            <ul class="list-group list-group-horizontal">
                                <li class="list-group-item">Kategori:</li>
                                <li class="list-group-item"><?= $data['nama_kategori']; ?></li>
                            </ul>
                            <ul class="list-group list-group-horizontal">
                                <li class="list-group-item">Dealer:</li>
                                <?php foreach ($sql_eksekusi_produk as $data_dealer) : ?>
                                    <li class="list-group-item"><?= $data_dealer['nama_dealer']; ?></li>
                                <?php endforeach; ?>
                            </ul>

                        </div>
                    </div>
                    <div class="lg:col-6">
                        <h2>Variasi</h2>
                        <p class="fs-lg">-- Still in progress --</p>
                    </div>
                </div>
            </div>
        <?php else : ?>
            <div class="text-center content">
                <h1>Nothing up here, <a href="<?= base_url; ?>" class="theme-primary text-decoration-none">Go back.</a></h1>
            </div>
        <?php endif; ?>
    </div>

    <?php include "../../components/user/footer.php"; ?>
</body>

</html>