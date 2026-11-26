<?php
session_start();
$title = $_SESSION['title'] = "Daftar Produk Sepeda Wimcycle";

include "../../base/baseurl.php";
include "../../koneksi.php";

if (isset($_GET['id_kategori'])) {
	$id_kategori = $_GET['id_kategori'];
} else {
	$id_kategori = 0;
}

$harga_min = isset($_GET['harga_min']) && is_numeric($_GET['harga_min']) ? (int) $_GET['harga_min'] : null;
$harga_max = isset($_GET['harga_max']) && is_numeric($_GET['harga_max']) ? (int) $_GET['harga_max'] : null;
$urutan = isset($_GET['created_at']) && $_GET['created_at'] === 'terlama' ? 'terlama' : 'terbaru';
$arah_urutan = $urutan === 'terlama' ? 'ASC' : 'DESC';
$kondisi_harga = [];

if ($harga_min) {
	$kondisi_harga[] = "harga >= $harga_min";
}
if ($harga_max) {
	$kondisi_harga[] = "harga <= $harga_max";
}

$sql = "SELECT * FROM tb_sepeda";
if ($id_kategori) {
	$sql .= " WHERE id_kategori = '$id_kategori'";
}
if ($kondisi_harga) {
	$sql .= $id_kategori ? " AND " : " WHERE ";
	$sql .= implode(" AND ", $kondisi_harga);
}
$sql .= " ORDER BY created_at $arah_urutan";

$parameter_filter = [];
if ($id_kategori) {
	$parameter_filter['id_kategori'] = $id_kategori;
}
if ($harga_min) {
	$parameter_filter['harga_min'] = $harga_min;
}
if ($harga_max) {
	$parameter_filter['harga_max'] = $harga_max;
}
$url_terbaru = base_url . "user/produks/produk.php?" . http_build_query(array_merge($parameter_filter, ['created_at' => 'terbaru']));
$url_terlama = base_url . "user/produks/produk.php?" . http_build_query(array_merge($parameter_filter, ['created_at' => 'terlama']));

global $koneksi;
$sql_eksekusi = mysqli_query($koneksi, $sql);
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

<style>
	.centered-img {
		display: block;
		text-align: center;
	}
</style>

<body class="contains-inline">
	<?php include "../../components/user/header.php"; ?>

	<!-- Background Section -->
	<div class="row g-0" style="padding: 140px 0 60px 120px; background-image: url(<?= base_url . "assets/banner/bannerproduk.png"; ?>);">
		<div class="lg:col-4">
			<h1 class="fw-bold">Produk</h1>
			<p>Wimcycle menawarkan sepeda berkualitas dengan desain yang stylish</p>
		</div>
	</div>

	<!-- Awal Konten -->
	<div class="container">

		<div class="row mb-4 mt-3">
			<div class="lg:col-6">
				<?php
				if ($id_kategori) :
					$sql_search_kategori = "SELECT id_kategori, nama_kategori FROM tb_kategori WHERE id_kategori = '$id_kategori'";
					$sql_eksekusi_search_kategori = mysqli_query($koneksi, $sql_search_kategori);
					$data = mysqli_fetch_array($sql_eksekusi_search_kategori);
				?>
					<a href="<?= base_url; ?>" class="fg-black text-decoration-none fg-warning fs-lg">Beranda</a><span class="fs-lg">></span>
					<a href="<?= base_url . "user/produks/produk.php"; ?>" class="fg-black text-decoration-none fg-warning fs-lg">Kategori</a><span class="fs-lg">></span>
					<a href="<?= base_url . "user/produks/produk.php?id_kategori=" . $data['id_kategori']; ?>" class="fg-black text-decoration-none fg-warning fs-lg"><?= $data['nama_kategori']; ?></a>
				<?php else : ?>
					<a href="<?= base_url; ?>" class="fg-black text-decoration-none fg-warning fs-lg">Beranda</a><span class="fs-lg">></span>
					<a href="<?= base_url . "user/produks/produk.php"; ?>" class="fg-black text-decoration-none fg-warning fs-lg">Kategori</a>
				<?php endif; ?>
			</div>
		</div>

		<div class="row my-3 justify-content-between">
			<div class="lg:col-2">
				<h3>Filter</h3>
			</div>
			<div class="lg:col-3">
				<h3>Sepeda</h3>
			</div>
			<div class="lg:col-5 d-flex gap-3 justify-content-end">
				<p class="fw-bold">Urutkan berdasarkan</p>
				<div>
					<button class="btn border rounded-0 border-black fw-bold" style="padding-right: 100px;" type="button" id="dropdownMenuButton1" data-bs-toggle="menu" aria-expanded="false">
						<?= $urutan === 'terbaru' ? 'Terbaru' : 'Terlama'; ?>
					</button>
					<ul class="menu" aria-labelledby="dropdownMenuButton1">
						<li><a class="menu-item <?= $urutan === 'terbaru' ? 'active' : ''; ?>" href="<?= htmlspecialchars($url_terbaru, ENT_QUOTES, 'UTF-8'); ?>">Terbaru</a></li>
						<li><a class="menu-item <?= $urutan === 'terlama' ? 'active' : ''; ?>" href="<?= htmlspecialchars($url_terlama, ENT_QUOTES, 'UTF-8'); ?>">Terlama</a></li>
					</ul>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="lg:col-3">
				<form action="" method="GET" class="d-flex flex-column">

					<?php if ($id_kategori) : ?>
						<input type="hidden" name="id_kategori" value="<?= $id_kategori; ?>">
					<?php endif; ?>
					<input type="hidden" name="created_at" value="<?= $urutan; ?>">

					<label for="harga_min" class="form-label">Harga Min:</label>
					<input type="number" name="harga_min" class="form-control" value="<?= isset($_GET['harga_min']) ? $_GET['harga_min'] : null; ?>">
					<label for="harga_max" class="form-label">Harga Max:</label>
					<input type="number" name="harga_max" class="form-control" value="<?= isset($_GET['harga_max']) ? $_GET['harga_max'] : null; ?>">
					<button type="submit" class="w-100 btn btn-solid theme-primary mt-3">Filter</button>
				</form>
			</div>

			<?php
			if ($sql_eksekusi && mysqli_num_rows($sql_eksekusi) > 0) :
				while ($data = mysqli_fetch_array($sql_eksekusi)):
			?>
					<div class="md:col-3 mb-4">
						<div class="card h-100 shadow-sm align-items-stretch">
							<img src="<?= base_url . "assets/produk/" . $data['foto']; ?>" alt="<?= $data['tipe_sepeda'] ?>" class="centered-img">
							<div class="card-body d-flex flex-column">
								<h5 class="fw-bold fg-primary"><?= $data['tipe_sepeda']; ?></h5>
								<ul class="list-group list-group-flush mb-3">
									<li class="list-group-item px-0 py-1"><strong>Berat:</strong> <?= $data['berat']; ?>kg</li>
									<li class="list-group-item px-0 py-1"><strong>Ukuran:</strong> <?= $data['ukuran']; ?>"</li>
									<li class="list-group-item px-0 py-1"><strong>FD / RD:</strong> <?= $data['fd']; ?> / <?= $data['rd']; ?> Speed</li>
									<li class="list-group-item px-0 py-1"><strong>FD / RD:</strong> <?= "Rp" . number_format($data['harga'], 0, ',', '.') ?></li>
								</ul>
								<div class="d-flex gap-2 justify-content-between mt-auto">
									<a href="<?= base_url . "user/produks/detail_produk.php?id_sepeda=" . $data['id_sepeda']; ?>" class="btn btn-solid theme-primary rounded-pill w-100">Lihat Detail</a>
									<a href="<?= base_url . "user/errorpage.php"; ?>" class="btn btn-solid theme-primary rounded-pill">
										<i class="bi bi-cart-fill"></i>
									</a>
								</div>
							</div>
						</div>
					</div>
				<?php
				endwhile;
			else :
				?>
				<div class="text-center">
					<p class="fs-lg">Data tidak ditemukan untuk filter yang dipilih. Silakan ubah filter atau lakukan <a href="<?= base_url . "user/produks/produk.php"; ?>" onclick="window.location.assign(this.href); return false;" class="fg-primary text-decoration-none">refresh</a>.</p>
				</div>
			<?php endif; ?>
		</div>

	</div>
	<!-- Akhir Konten -->

	<?php include "../../components/user/footer.php"; ?>

</body>

</html>