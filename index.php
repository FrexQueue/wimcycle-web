<?php
session_start();
$title = $_SESSION['title'] = "Wimcycle | Sepeda Anak Indonesia";

include "baseurl.php";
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
    global $koneksi;

    // Kategori
    $sql_kategori = "SELECT * FROM tb_kategori ORDER BY id_kategori ASC LIMIT 5";
    $sql_eksekusi_kategori = mysqli_query($koneksi, $sql_kategori);

    // Produk
    $sql_produk = "SELECT * FROM tb_sepeda ORDER BY id_sepeda LIMIT 1";
    $sql_eksekusi_produk = mysqli_query($koneksi, $sql_produk);
    ?>

    <main class="container mx-auto">
        <div class="row my-5">
            <div class="lg:col-12 text-center">
                <h2 class="fw-bold">SEPEDA WIMCYCLE</h2>
                <div class="container w-50">
                    <p>Wimcycle menawarkan berbagai macam sepeda roda dua dengan kualitas yang dapat bersaing dengan perusahaan ternama lainnya.</p>
                </div>
            </div>
        </div>

        <hr class="my-4 border-warning border-2">

        <div class="row my-3 g-3">
            <?php
            $index = 0;
            while ($data = mysqli_fetch_array($sql_eksekusi_kategori)) :
            ?>
                <div class="<?= $index < 2 ? 'lg:col-6 md:col-6' : 'lg:col-4 md:col-4' ?> d-flex align-items-stretch">
                    <div class="card h-100">
                        <img src="<?= base_url . "assets/kategori/" . $data['gambar']; ?>" alt="<?= $data['nama_kategori'] ?>" class="card-img-top">
                        <div class="card-body text-center d-flex flex-column">
                            <h4 class="fw-bold"><?= $data['nama_kategori']; ?></h4>
                            <p><?= $data['deskripsi']; ?></p>
                            <div class="mt-auto">
                                <a href="<?= $data['gambar'] === 'comingsoon.png' ? base_url . "pages/errorpage.php" : base_url . "pages/produks/produk.php?id_kategori=" . $data['id_kategori'] ?>" class="btn btn-solid theme-primary rounded-pill">
                                    Lihat Semua
                                    <i class="bi bi-arrow-right-circle-fill fs-md ms-3"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
                $index++;
            endwhile;
            ?>
        </div>

        <div class="row my-5">
            <div class="lg:col-12 text-center">
                <h2 class="fw-bold">PRODUK TERBARU WIMCYCLE</h2>
                <p>Nantikan produk terbaru dari Wimcycle dengan design lebih fresh dan colorful</p>
            </div>
        </div>

        <hr class="my-4 border-warning border-2">

        <div class="row my-5">
            <?php if ($sql_eksekusi_produk && ($data_produk = mysqli_fetch_assoc($sql_eksekusi_produk))) : ?>
                <div class="lg:col-6 md:col-12">
                    <img src="<?= base_url . "/assets/produk/" . $data_produk['foto']; ?>" alt="<?= $data_produk['tipe_sepeda']; ?>">
                </div>
                <div class="lg:col-6 md:col-12">
                    <h2 class="fw-bold"><?= $data_produk['tipe_sepeda'] . " " . $data_produk['ukuran'] . "\""; ?></h2>
                    <p class="mb-5">Sepeda <?= $data_produk['tipe_sepeda']; ?> hadir dengan improvement harga dari seri sebelumnya. Seri dengan berat <?= $data_produk['berat'] ?>kg.</p>
                    <a href="<?= base_url . "pages/errorpage.php"; ?>" class="btn btn-solid theme-primary rounded-pill">
                        Lihat Semua
                        <i class="bi bi-arrow-right-circle-fill fs-md ms-3"></i>
                    </a>
                </div>
            <?php else : ?>
                <div class="col-12 text-center">Tidak ada data disini.</div>
            <?php endif; ?>
        </div>
    </main>

    <?php
    include "components/user/footer.php";
    ?>

</body>

</html>