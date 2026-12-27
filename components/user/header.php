<?php
global $koneksi;

// Kategori
$sql_kategori = "SELECT * FROM tb_kategori ORDER BY id_kategori LIMIT 5";
$sql_eksekusi_kategori = mysqli_query($koneksi, $sql_kategori);
?>

<!-- Awal Navbar -->
<style>
    .navbar-animation {
        position: absolute;
        top: 0;
        right: 0;
        left: 0;
        width: 100%;
        z-index: 100;
        box-sizing: border-box;
    }

    .navbar-menu {
        flex-basis: 100%;
    }

    @media (min-width: 1024px) {
        .navbar {
            flex-wrap: nowrap;
            justify-content: flex-start;
        }

        .navbar .navbar-nav {
            flex-direction: row;
        }

        .navbar .navbar-toggler {
            display: none !important;
        }

        .navbar-menu.collapse {
            display: flex;
            flex-basis: auto;
            flex-grow: 1;
            block-size: auto;
            overflow: visible;
        }
    }

    @media (max-width: 1023.98px) {
        .navbar-mobile-white {
            background-color: #fff;
            z-index: 100;
            top: 0;
        }
    }
</style>

<nav class="navbar navbar-mobile-white navbar-animation" data-bs-theme="light">
    <div class="container-fluid container gap-2">
        <a class="navbar-brand" href="<?= base_url; ?>">
            <img style="width: 190px;" src="<?= base_url . "assets/logo.png"; ?>" alt="Logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-menu fw-bold" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 lg:mb-0 gap-4 z-0">
                <li class="nav-item">
                    <button class="nav-link active" type="button" data-bs-toggle="menu" aria-controls="productMenu" aria-expanded="false">
                        Produk <i class="bi bi-chevron-down ms-2" aria-hidden="true"></i>
                    </button>
                    <ul class="menu" id="productMenu">

                        <?php
                        foreach ($sql_eksekusi_kategori as $data) :
                            if ($data['gambar'] !== 'comingsoon.png') :
                        ?>
                                <li>
                                    <a class="menu-item" href="<?= base_url . "pages/produks/produk.php?id_kategori=" . $data['id_kategori']; ?>">
                                        <?= $data['nama_kategori']; ?>
                                    </a>
                                </li>
                        <?php
                            endif;
                        endforeach;
                        ?>

                        <li class="menu-divider" role="separator"></li>

                        <li><a href="<?= base_url . "pages/produks/produk.php"; ?>" class="menu-item">Lihat Semua</a></li>

                    </ul>
                </li>
                <li class="nav-item">
                    <button class="nav-link active" type="button" data-bs-toggle="menu" aria-controls="supportMenu" aria-expanded="false">
                        Dukungan <i class="bi bi-chevron-down ms-2" aria-hidden="true"></i>
                    </button>
                    <ul class="menu" id="supportMenu">
                        <li><a class="menu-item" href="<?= base_url . "pages/errorpage.php"; ?>">Kontak Kami</a></li>
                        <li><a class="menu-item" href="<?= base_url . "pages/errorpage.php"; ?>">Garansi</a></li>
                        <li><a class="menu-item" href="<?= base_url . "pages/errorpage.php"; ?>">Registrasi Sepeda</a></li>
                        <li><a class="menu-item" href="<?= base_url . "pages/errorpage.php"; ?>">Panduan Ukuran Sepeda</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="<?= base_url . "pages/dealer.php"; ?>">Dealer</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="<?= base_url . "pages/blog.php"; ?>">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="<?= base_url . "pages/events.php"; ?>">Wimmers Fun Day</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-solid theme-primary" href="<?= base_url . "pages/auth/login.php"; ?>">Masuk</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- Akhir Navbar -->