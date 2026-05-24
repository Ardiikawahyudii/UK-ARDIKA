<?php 
session_start();

// Koneksi ke database
$DataBase = mysqli_connect("localhost","root","","praukk");
if(!$DataBase){
    die("Koneksi gagal: ".mysqli_connect_error());
}

/* =========================
   FUNGSI BANTU
========================= */
function badgeKategori($kategori)
{
    if ($kategori == "Novel") {
        return "text-bg-primary";
    } elseif ($kategori == "Pendidikan") {
        return "text-bg-success";
    } elseif ($kategori == "Produktif") {
        return "text-bg-dark";
    } elseif ($kategori == "Sejarah") {
        return "text-bg-warning";
    } elseif ($kategori == "Komik") {
        return "text-bg-danger";
    } else {
        return "text-bg-secondary";
    }
}

/* =========================
   TOTAL BUKU
========================= */
$total_buku = mysqli_fetch_assoc(
    mysqli_query($DataBase,"SELECT COUNT(*) as total FROM buku")
)['total'];

/* =========================
   TOTAL KATEGORI
========================= */
$total_kategori = mysqli_fetch_assoc(
    mysqli_query($DataBase,"SELECT COUNT(DISTINCT kategori) as total FROM buku")
)['total'];

/* =========================
   TOTAL PENERBIT
========================= */
$total_penerbit = mysqli_fetch_assoc(
    mysqli_query($DataBase,"SELECT COUNT(DISTINCT penerbit) as total FROM buku")
)['total'];

/* =========================
   PENERBIT TERBANYAK
========================= */
$penerbit_top = mysqli_fetch_assoc(
    mysqli_query($DataBase,"
        SELECT penerbit, COUNT(*) as jumlah
        FROM buku
        GROUP BY penerbit
        ORDER BY jumlah DESC, penerbit ASC
        LIMIT 1
    ")
);

/* =========================
   8 BUKU TERBARU
========================= */
$buku_terbaru = mysqli_query($DataBase,"
    SELECT * FROM buku
    ORDER BY tahun_terbit DESC, kode_buku ASC
    LIMIT 8
");


/* ======================
   TOTAL BUKU
====================== */
$totalBuku = 0;
$queryTotal = mysqli_query($DataBase, "SELECT COUNT(*) AS total FROM buku");
if ($queryTotal && mysqli_num_rows($queryTotal) > 0) {
    $dataTotal = mysqli_fetch_assoc($queryTotal);
    $totalBuku = $dataTotal['total'];
}

/* ======================
   STATISTIK PER KATEGORI
====================== */
$hitungKategori = [];

$queryKategori = mysqli_query($DataBase, "
    SELECT kategori, COUNT(*) AS jumlah
    FROM buku
    WHERE kategori IS NOT NULL AND kategori != ''
    GROUP BY kategori
    ORDER BY jumlah DESC
");

if ($queryKategori) {
    while ($row = mysqli_fetch_assoc($queryKategori)) {
        $hitungKategori[$row['kategori']] = $row['jumlah'];
    }
}

include 'template/header.php';
include 'sidebar.php';
?>

<div class="m-l m-t p-5">

    <div class="container-fluid">
        <!-- Statistik Perpustakaan -->
        <div class="p-5 mb-5 shadow bg-body-tertiary rounded-2">
            <h2 class="stat-section-title">Statistik Perpustakaan</h2>
            <div class="row g-4">
                <div class="col-xl-3 col-md-6 col-sm-12">
                    <div class="card border-light-blue stat-card p-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-blue">
                                <i class="fas fa-book"></i>
                            </div>
                            <div>
                                <p class="text-uppercase text-secondary fw-medium mb-0">Total Buku</p>
                                <p class="fw-bold fs-3"><?= $total_buku ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 col-sm-12">
                    <div class="card border-light-green stat-card p-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-green">
                                <i class="fas fa-tags"></i>
                            </div>
                            <div>
                                <p class="text-uppercase text-secondary fw-medium mb-0">Total Kategori</p>
                                <p class="fw-bold fs-3"><?= $total_kategori ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 col-sm-12">
                    <div class="card border-light-orange stat-card p-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-orange">
                                <i class="fas fa-building"></i>
                            </div>
                            <div>
                                <p class="text-uppercase text-secondary fw-medium mb-0">Total Penerbit</p>
                                <p class="fw-bold fs-3"><?= $total_penerbit ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 col-sm-12">
                    <div class="card border-light-red stat-card p-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-red">
                                <i class="fas fa-crown"></i>
                            </div>
                            <div>
                                <p class="text-uppercase text-secondary fw-medium mb-0">Penerbit Terbanyak</p>
                                <p class="text-dark fw-bold fs-5 mb-0">
                                    <?= isset($penerbit_top['penerbit']) ? htmlspecialchars($penerbit_top['penerbit']) : '-' ?>
                                </p>
                                <p class="fs-6 text-secondary my-0">
                                    <?= isset($penerbit_top['jumlah']) ? $penerbit_top['jumlah'] : 0 ?> buku
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik Per Kategori -->
        <div class="p-5 mb-5 shadow bg-body-tertiary rounded-2">
            <h2 class="stat-section-title">Jumlah Buku Per Kategori</h2>
            <div class="row g-4">
                <?php if (!empty($hitungKategori)) : ?>
                <?php foreach ($hitungKategori as $kategori => $jumlah) : ?>

                <?php
                        $badge = "text-bg-secondary";
                        $borderClass = "border-secondary-subtle";

                        if ($kategori == "Novel") {
                            $badge = "text-bg-primary";
                        } elseif ($kategori == "Pendidikan") {
                            $badge = "text-bg-success";
                        } elseif ($kategori == "Produktif") {
                            $badge = "text-bg-dark";
                        } elseif ($kategori == "Sejarah") {
                            $badge = "text-bg-warning";
                        } elseif ($kategori == "Komik") {
                            $badge = "text-bg-danger";
                        }
                        ?>

                <div class="col-xl-4 col-md-6 col-sm-12">
                    <div class="card stat-kategori <?= $borderClass ?> h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-2"><?= htmlspecialchars($kategori) ?></h5>
                                <p class="text-muted mb-0"><?= $jumlah ?> buku</p>
                            </div>
                            <span class="badge <?= $badge ?> px-3 py-2"><?= $jumlah ?></span>
                        </div>
                    </div>
                </div>

                <?php endforeach; ?>
                <?php else : ?>
                <div class="col-12">
                    <div class="alert alert-secondary text-center mb-0">
                        Belum ada data kategori.
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Buku Populer -->
        <div class="p-5 shadow bg-body-tertiary rounded-2">
            <h2 class="stat-section-title">Buku Populer</h2>
            <div class="book-container">
                <div class="book-card d-flex flex-column h-100">
                    <img src="asset/book/cover3.jpg" alt="">
                    <div class="book-title">
                        <h5>Why Don't We?</h5>
                    </div>
                    <div class="book-info text-muted small">
                        <p>Penerbit : WINTER SONATA</p>
                        <p>Kategori : Novel</p>
                        <span class="badge bg-secondary-subtle text-secondary mb-2">Coming Soon</span>
                    </div>
                    <button class="btn btn-outline-secondary w-100 mt-auto">Coming Soon</button>
                </div>
                <div class="book-card d-flex flex-column h-100">
                    <img src="asset/book/cover1.jpg" alt="">
                    <div class="book-title">
                        <h5>THE ART OF Holding On AND Letting Go</h5>
                    </div>
                    <div class="book-info text-muted small">
                        <p>Penerbit : Kristin Bastley Leng</p>
                        <p>Kategori : Novel</p>
                        <span class="badge bg-success-subtle text-success mb-2">Ready</span>
                    </div>
                    <button class="btn btn-success w-100 mt-auto">Detail</button>
                </div>
                <div class="book-card d-flex flex-column h-100">
                    <img src="asset/book/cover2.jpg" alt="">
                    <div class="book-title">
                        <h5>What if we Stay?</h5>
                    </div>
                    <div class="book-info text-muted small">
                        <p>Penerbit : Aireen Natasha</p>
                        <p>Kategori : Novel</p>
                        <span class="badge bg-danger-subtle text-danger mb-2">No Stok</span>
                    </div>
                    <button class="btn btn-danger w-100 mt-auto">No Stok</button>
                </div>
                <div class="book-card d-flex flex-column h-100">
                    <img src="asset/book/cover5.jpg" alt="">
                    <div class="book-title">
                        <h5>UNFORGIVABLE</h5>
                    </div>
                    <div class="book-info text-muted small">
                        <p>Penerbit : Amy Reed</p>
                        <p>Kategori : Novels</p>
                        <span class="badge bg-success-subtle text-success mb-2">Ready</span>
                    </div>
                    <button class="btn btn-success w-100 mt-auto">Detail</button>
                </div>
                <div class="book-card d-flex flex-column h-100">
                    <img src="asset/book/cover6.jpg" alt="">
                    <div class="book-title">
                        <h5>Kita & Waktu</h5>
                    </div>
                    <div class="book-info text-muted small">
                        <p>Penerbit : Aireen Natasha</p>
                        <p>Kategori : Novel</p>
                        <span class="badge bg-success-subtle text-success mb-2">Ready</span>
                    </div>
                    <button class="btn btn-success w-100 mt-auto">Detail</button>
                </div>
                <div class="book-card d-flex flex-column h-100">
                    <img src="asset/book/cover7.jpg" alt="">
                    <div class="book-title">
                        <h5>Bandung After Rain</h5>
                    </div>
                    <div class="book-info text-muted small">
                        <p>Penerbit : Wulan Nur Amalia</p>
                        <p>Kategori : Novel</p>
                        <span class="badge bg-success-subtle text-success mb-2">Ready</span>
                    </div>
                    <button class="btn btn-success w-100 mt-auto">Detail</button>
                </div>
                <div class="book-card d-flex flex-column h-100">
                    <img src="asset/book/cover8.jpg" alt="">
                    <div class="book-title">
                        <h5>The Shattered Vows</h5>
                    </div>
                    <div class="book-info text-muted small">
                        <p>Penerbit : Lily Adellea</p>
                        <p>Kategori : Novel</p>
                        <span class="badge bg-success-subtle text-success mb-2">Ready</span>
                    </div>
                    <button class="btn btn-success w-100 mt-auto">Detail</button>
                </div>
                <div class="book-card d-flex flex-column h-100">
                    <img src="asset/book/cover9.jpg" alt="">
                    <div class="book-title">
                        <h5>Het Raadsel Van De Zee</h5>
                    </div>
                    <div class="book-info text-muted small">
                        <p>Penerbit : Jonne Kramer</p>
                        <p>Kategori : Novel</p>
                        <span class="badge bg-success-subtle text-success mb-2">Ready</span>
                    </div>
                    <button class="btn btn-success w-100 mt-auto">Detail</button>
                </div>
                <div class="book-card d-flex flex-column h-100">
                    <img src="asset/book/cover10.jpg" alt="">
                    <div class="book-title">
                        <h5>Peter Pan In Wonderland</h5>
                    </div>
                    <div class="book-info text-muted small">
                        <p>Penerbit : Jeni Conrad</p>
                        <p>Kategori : Novel</p>
                        <span class="badge bg-success-subtle text-success mb-2">Ready</span>
                    </div>
                    <button class="btn btn-success w-100 mt-auto">Detail</button>
                </div>
                <div class="book-card d-flex flex-column h-100">
                    <img src="asset/book/cover11.jpg" alt="">
                    <div class="book-title">
                        <h5>Beneath The Silent Stars</h5>
                    </div>
                    <div class="book-info text-muted small">
                        <p>Penerbit : Miranda L</p>
                        <p>Kategori : Novel</p>
                        <span class="badge bg-success-subtle text-success mb-2">Ready</span>
                    </div>
                    <button class="btn btn-success w-100 mt-auto">Detail</button>
                </div>
                <div class="book-card d-flex flex-column h-100">
                    <img src="asset/book/cover12.jpg" alt="">
                    <div class="book-title">
                        <h5>The Tart Of Falling Twice</h5>
                    </div>
                    <div class="book-info text-muted small">
                        <p>Penerbit : Jackie</p>
                        <p>Kategori : Novel</p>
                        <span class="badge bg-success-subtle text-success mb-2">Ready</span>
                    </div>
                    <button class="btn btn-success w-100 mt-auto">Detail</button>
                </div>
                <div class="book-card d-flex flex-column h-100">
                    <img src="asset/book/cover13.jpg" alt="">
                    <div class="book-title">
                        <h5>The Big Document</h5>
                    </div>
                    <div class="book-info text-muted small">
                        <p>Penerbit : Alex Jackson</p>
                        <p>Kategori : Novel</p>
                        <span class="badge bg-success-subtle text-success mb-2">Ready</span>
                    </div>
                    <button class="btn btn-success w-100 mt-auto">Detail</button>
                </div>
            </div>
        </div>
    </div>
    
</div>

<?php include 'template/footer.php' ?>