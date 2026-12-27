<!-- Awal Carousel -->
<div id="carouselExample" class="carousel carousel-fade carousel-overlay">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <a href="<?= base_url . "pages/errorpage.php"; ?>"><img src="<?= base_url . "assets/carousel/carousel1.png"; ?>" class="d-block w-100" alt="..."></a>
        </div>
        <div class="carousel-item">
            <a href="<?= base_url . "pages/errorpage.php"; ?>"><img src="<?= base_url . "assets/carousel/carousel2.png"; ?>" class="d-block w-100" alt="..."></a>
        </div>
        <div class="carousel-item">
            <a href="<?= base_url . "pages/errorpage.php"; ?>"><img src="<?= base_url . "assets/carousel/carousel3.png"; ?>" class="d-block w-100" alt="..."></a>
        </div>
        <div class="carousel-item">
            <a href="<?= base_url . "pages/errorpage.php"; ?>"><img src="<?= base_url . "assets/carousel/carousel4.png"; ?>" class="d-block w-100" alt="..."></a>
        </div>
    </div>
    <div class="carousel-overlay-controls">
        <button class="btn btn-icon btn-solid theme-inverse" type="button" data-bs-target="#carouselExample" data-bs-slide="prev" aria-label="Previous">
            <span class="carousel-icon-prev" aria-hidden="true"></span>
        </button>
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="2" aria-label="Slide 3"></button>
            <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="3" aria-label="Slide 4"></button>
        </div>
        <button class="btn btn-icon btn-solid theme-inverse" type="button" data-bs-target="#carouselExample" data-bs-slide="next" aria-label="Next">
            <span class="carousel-icon-next" aria-hidden="true"></span>
        </button>
    </div>
</div>
<!-- Akhir Carousel -->