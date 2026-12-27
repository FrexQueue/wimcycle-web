<style>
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
</style>

<!-- Awal Navbar -->
<nav class="navbar position-absolute fixed-top" data-bs-theme="light">
    <div class="container-fluid container">
        <a class="navbar-brand fw-bold" href="#">
            <img style="width: 190px" src="<?= base_url . "assets/logo.png"; ?>" alt="Runcycle Logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-menu fw-bold" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 lg:mb-0 gap-5">
                <li class="nav-item">
                    <?php if (($_SESSION['is_logged'] ?? null) == 1) : ?>
                        <a href="<?= base_url . "logic/logout_handler.php"; ?>" class="btn btn-solid theme-danger">Logout</a>
                    <?php else : ?>
                        <a href="<?= base_url . "pages/auth/login.php"; ?>" class="btn btn-solid theme-danger">Login</a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- Akhir Navbar -->

<script type="module" src="<?= base_url . "node_modules/bootstrap/dist/js/bootstrap.bundle.js"; ?>"></script>