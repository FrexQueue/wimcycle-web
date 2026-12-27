<!-- Awal Footer -->
<div class="row g-0 fg-warning" style="background-image: url(<?= base_url . "assets/footerbg.png"; ?>);">
    <footer class="container p-5">
        <div class="row g-4 justify-content-between">
            <div class="lg:col-4">
                <form action="" class="d-flex gap-2" method="POST">
                    <input type="email" name="email" class="form-control" placeholder="Alamat Email Anda" aria-label="Alamat Email Anda" required>
                    <button type="submit" class="btn btn-solid theme-warning fg-black fw-bold text-nowrap">Berlangganan</button>
                </form>
                <h6 class="fw-bold mt-4">Ikuti Kami</h6>
                <div class="d-flex gap-3">
                    <a href="https://www.instagram.com/wimcyclebike/" class="fg-warning"><i class="bi bi-instagram fs-2xl"></i></a>
                    <a href="https://twitter.com/wimcycle" class="fg-warning"><i class="bi bi-twitter fs-2xl"></i></a>
                    <a href="https://www.youtube.com/channel/UCtS9QzjZaBHrUXFmpOR2vKw?view_as=subscriber" class="fg-warning"><i class="bi bi-youtube fs-2xl"></i></a>
                    <a href="https://www.facebook.com/wimcycle/" class="fg-warning"><i class="bi bi-facebook fs-2xl"></i></a>
                </div>
            </div>

            <div class="col-6 lg:col-2">
                <h6 class="fw-bold">Menu</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><a href="<?= base_url ?>" class="fg-warning text-decoration-none">Beranda</a></li>
                    <li class="mb-2"><a href="<?= base_url . "pages/produks/produk.php" ?>" class="fg-warning text-decoration-none">Produk</a></li>
                    <li><a href="<?= base_url . "pages/dealer.php" ?>" class="fg-warning text-decoration-none">Dealer</a></li>
                </ul>
            </div>

            <div class="col-6 lg:col-2">
                <h6 class="fw-bold">Bantuan</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><a href="<?= base_url . "pages/errorpage.php"; ?>" class="fg-warning text-decoration-none">FAQ</a></li>
                    <li class="mb-2"><a href="<?= base_url . "pages/errorpage.php"; ?>" class="fg-warning text-decoration-none">Kontak</a></li>
                    <li><a href="<?= base_url . "pages/errorpage.php"; ?>" class="fg-warning text-decoration-none">Kebijakan Privasi</a></li>
                </ul>
            </div>

            <div class="col-6 lg:col-2">
                <h6 class="fw-bold">Tentang Kami</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><a href="<?= base_url . "pages/errorpage.php"; ?>" class="fg-warning text-decoration-none">Blog</a></li>
                    <li class="mb-2"><a href="<?= base_url . "pages/errorpage.php"; ?>" class="fg-warning text-decoration-none">Sejarah</a></li>
                    <li class="mb-2"><a href="<?= base_url . "pages/errorpage.php"; ?>" class="fg-warning text-decoration-none">Dealer</a></li>
                    <li class="mb-2"><a href="<?= base_url . "pages/errorpage.php"; ?>" class="fg-warning text-decoration-none">Acara</a></li>
                    <li class="mb-2"><a href="<?= base_url . "pages/errorpage.php"; ?>" class="fg-warning text-decoration-none">Karir</a></li>
                    <li><a href="<?= base_url . "pages/errorpage.php"; ?>" class="fg-warning text-decoration-none">Arsip Produk</a></li>
                </ul>
            </div>
        </div>

        <hr class="my-4 border-warning">

        <div class="d-flex flex-column md:flex-row justify-content-between gap-2">
            <small>&copy; <?= date('Y') ?> Wimcycle. Semua hak dilindungi.</small>
            <ul class="list-unstyled mb-0 d-flex gap-4">
                <li class="mb-2"><a href="<?= base_url . "pages/errorpage.php"; ?>" class="fg-warning text-decoration-none">Blog</a></li>
                <li class="mb-2"><a href="<?= base_url . "pages/errorpage.php"; ?>" class="fg-warning text-decoration-none">Sejarah</a></li>
                <li class="mb-2"><a href="<?= base_url . "pages/errorpage.php"; ?>" class="fg-warning text-decoration-none">Dealer</a></li>
                <li class="mb-2"><a href="<?= base_url . "pages/errorpage.php"; ?>" class="fg-warning text-decoration-none">Acara</a></li>
                <li class="mb-2"><a href="<?= base_url . "pages/errorpage.php"; ?>" class="fg-warning text-decoration-none">Karir</a></li>
                <li><a href="<?= base_url . "pages/errorpage.php"; ?>" class="fg-warning text-decoration-none">Arsip Produk</a></li>
            </ul>
        </div>
    </footer>
</div>
<!-- Akhir Footer -->

<!-- Awal Javascript -->
<script type="module" src="<?= base_url . "node_modules/bootstrap/dist/js/bootstrap.bundle.js"; ?>"></script>
<!-- Akhir Javascript -->