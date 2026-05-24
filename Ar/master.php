<?php
// Koneksi Ke database
$DataBase = mysqli_connect("localhost", "root", "", "praukk");
if (!$DataBase) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

session_start();

// cek apakah user sudah login, jika belum maka redirect ke halaman login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// notifikasi untuk operasi CRUD
$notif = "";

if (isset($_SESSION['notif'])) {
    $notif = $_SESSION['notif'];
    unset($_SESSION['notif']);
}

/* ======================
   FUNGSI BANTU
====================== */
function aman($data)
{
    global $DataBase;
    return mysqli_real_escape_string($DataBase, trim($data));
}

/* Badge kategori sesuai update terbaru */
function badgeKategori($kategori)
{
    if ($kategori == "Novel") {
        return "badge bg-primary-subtle text-primary";
    } elseif ($kategori == "Pendidikan") {
        return "badge bg-success-subtle text-success";
    } elseif ($kategori == "Produktif") {
        return "badge bg-dark-subtle text-dark";
    } elseif ($kategori == "Sejarah") {
        return "badge bg-warning-subtle text-warning";
    } elseif ($kategori == "Komik") {
        return "badge bg-danger-subtle text-danger";
    } else {
        return "badge text-bg-secondary";
    }
}

/* ======================
   HAPUS
====================== */
if (isset($_GET['hapus'])) {
    $kode = aman($_GET['hapus']);

    $query = mysqli_query($DataBase, "DELETE FROM buku WHERE kode_buku='$kode'");

    if ($query) {
        $_SESSION['notif'] = "<div class='alert alert-success me-3 d-flex justify-content-between align-items-center gap-2'>Data berhasil dihapus!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        $_SESSION['notif'] = "<div class='alert alert-danger me-3 d-flex justify-content-between align-items-center gap-2'>Data gagal dihapus!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }

    header("Location: master.php");
    exit;
}

/* ======================
   TAMBAH
====================== */
if (isset($_POST['tambah'])) {
    $kode_buku    = aman($_POST['kode_buku']);
    $nama_buku    = aman($_POST['nama_buku']);
    $kategori     = aman($_POST['kategori']);
    $penerbit     = aman($_POST['penerbit']);
    $tahun_terbit = aman($_POST['tahun_terbit']);

    // cek kode buku duplikat
    $cek = mysqli_query($DataBase, "SELECT * FROM buku WHERE kode_buku='$kode_buku'");

    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['notif'] = "<div class='alert alert-warning me-3 d-flex justify-content-between align-items-center gap-2'>Kode buku sudah digunakan!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        $query = mysqli_query($DataBase, "INSERT INTO buku 
            (kode_buku, nama_buku, kategori, penerbit, tahun_terbit)
            VALUES (
                '$kode_buku',
                '$nama_buku',
                '$kategori',
                '$penerbit',
                '$tahun_terbit'
            )
        ");

        if ($query) {
            $_SESSION['notif'] = "<div class='alert alert-success me-3 d-flex justify-content-between align-items-center gap-2'>Data berhasil ditambahkan!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        } else {
            $_SESSION['notif'] = "<div class='alert alert-danger me-3 d-flex justify-content-between align-items-center gap-2'>Data gagal ditambahkan!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        }
    }

    header("Location: master.php");
    exit;
}

/* ======================
   UPDATE
====================== */
if (isset($_POST['update'])) {
    $kode_buku    = aman($_POST['kode_buku']);
    $nama_buku    = aman($_POST['nama_buku']);
    $kategori     = aman($_POST['kategori']);
    $penerbit     = aman($_POST['penerbit']);
    $tahun_terbit = aman($_POST['tahun_terbit']);

    $query = mysqli_query($DataBase, "UPDATE buku SET
        nama_buku='$nama_buku',
        kategori='$kategori',
        penerbit='$penerbit',
        tahun_terbit='$tahun_terbit'
        WHERE kode_buku='$kode_buku'
    ");

    if ($query) {
        $_SESSION['notif'] = "<div class='alert alert-success me-3 d-flex justify-content-between align-items-center gap-2'>Data berhasil diupdate!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        $_SESSION['notif'] = "<div class='alert alert-danger me-3 d-flex justify-content-between align-items-center gap-2'>Data gagal diupdate!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }

    header("Location: master.php");
    exit;
}

/* ======================
   SEARCH / RESEARCH + SORT
   (upgrade fitur JSON -> MySQL)
====================== */
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : "";
$sort = isset($_GET['sort']) ? $_GET['sort'] : "kode_asc";

/* ======================
   SORTING
====================== */
$orderBy = "ORDER BY kode_buku ASC";

if ($sort == "kode_desc") {
    $orderBy = "ORDER BY kode_buku DESC";
} elseif ($sort == "nama_asc") {
    $orderBy = "ORDER BY nama_buku ASC";
} elseif ($sort == "tahun_desc") {
    $orderBy = "ORDER BY tahun_terbit DESC";
} elseif ($sort == "tahun_asc") {
    $orderBy = "ORDER BY tahun_terbit ASC";
}

/* ======================
   QUERY DATA
====================== */
$queryData = "SELECT * FROM buku $orderBy";

if ($keyword != "") {
    $keyword = aman($keyword);
    $queryData = "SELECT * FROM buku 
                  WHERE kode_buku LIKE '%$keyword%'
                     OR nama_buku LIKE '%$keyword%'
                     OR kategori LIKE '%$keyword%'
                     OR penerbit LIKE '%$keyword%'
                     OR tahun_terbit LIKE '%$keyword%'
                  $orderBy";
}

$result = mysqli_query($DataBase, $queryData);
?>

<?php
include 'template/header.php';
include 'sidebar.php';
?>

<!-- KONTEN -->
<main class="m-l m-t p-5">
    <div class="container-fluid">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <button class="btn btn-success bi bi-plus-circle fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambah">
                Tambah Buku
            </button>
        </div>

        <!-- Form Search + Sorting -->
        <div class="p-5 mb-5 shadow bg-body-tertiary rounded-2 d-flex flex-column justify-content-center">
            <form method="GET" class="row g-3 mb-4 align-items-end">
                <div class="col-md-5">
                    <h2 class="form-label fw-semibold">Cari Buku</h2>
                    <input
                        type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="Cari kode, nama, kategori, atau penerbit..."
                        value="<?= htmlspecialchars($keyword); ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Urutkan Data</label>
                    <select name="sort" class="form-select">
                        <option value="kode_asc" <?= $sort == "kode_asc" ? "selected" : "" ?>>Kode Buku ASC</option>
                        <option value="kode_desc" <?= $sort == "kode_desc" ? "selected" : "" ?>>Kode Buku DESC</option>
                        <option value="nama_asc" <?= $sort == "nama_asc" ? "selected" : "" ?>>Nama Buku A-Z</option>
                        <option value="tahun_desc" <?= $sort == "tahun_desc" ? "selected" : "" ?>>Tahun Terbit Terbaru</option>
                        <option value="tahun_asc" <?= $sort == "tahun_asc" ? "selected" : "" ?>>Tahun Terbit Terlama</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 fw-semibold">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="master.php" class="btn btn-secondary w-100 fw-semibold">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Notifikasi -->
        <?= $notif ?>

        <div class="p-5 shadow bg-body-tertiary rounded-2 d-flex flex-column justify-content-center">
            <h2>Data Buku</h2>

            <?php if ($keyword != "") : ?>
                <p class="mt-2 mb-0">
                    Hasil pencarian untuk: <b><?= htmlspecialchars($keyword); ?></b>
                </p>
            <?php endif; ?>

            <table class="table table-bordered table-hover mt-4">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="60">No</th>
                        <th>Kode Buku</th>
                        <th>Nama Buku</th>
                        <th>Kategori</th>
                        <th>Penerbit</th>
                        <th>Tahun Terbit</th>
                        <th width="170">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (mysqli_num_rows($result) > 0) : ?>
                        <?php $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($result)) : ?>

                            <tr class="text-center">
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['kode_buku']); ?></td>
                                <td><?= htmlspecialchars($row['nama_buku']); ?></td>
                                <td>
                                    <span class="<?= badgeKategori($row['kategori']); ?>">
                                        <?= htmlspecialchars($row['kategori']); ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($row['penerbit']); ?></td>
                                <td class="text-center"><?= htmlspecialchars($row['tahun_terbit']); ?></td>
                                <td class="text-center">
                                    <button class="btn btn-warning px-3 fw-semibold" data-bs-toggle="modal"
                                        data-bs-target="#modalEdit<?= $row['kode_buku'] ?>">
                                        Edit
                                    </button>

                                    <button class="btn btn-sm btn-danger px-2 py-2 fw-semibold" data-bs-toggle="modal"
                                        data-bs-target="#hapus<?= $row['kode_buku'] ?>">
                                        Hapus
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal Edit -->
                            <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true" id="modalEdit<?= $row['kode_buku'] ?>">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">

                                        <div class="modal-header edit-header">
                                            <h5>Edit Buku</h5>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <form method="POST">
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Kode Buku</label>
                                                    <input type="text" name="kode_buku" class="form-control"
                                                        value="<?= htmlspecialchars($row['kode_buku']); ?>" readonly>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Nama Buku</label>
                                                    <input type="text" name="nama_buku" class="form-control"
                                                        value="<?= htmlspecialchars($row['nama_buku']); ?>" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Kategori</label>
                                                    <select name="kategori" class="form-control form-select" required>
                                                        <option value="Novel" <?= ($row['kategori'] == 'Novel') ? 'selected' : '' ?>>Novel</option>
                                                        <option value="Pendidikan" <?= ($row['kategori'] == 'Pendidikan') ? 'selected' : '' ?>>Pendidikan</option>
                                                        <option value="Produktif" <?= ($row['kategori'] == 'Produktif') ? 'selected' : '' ?>>Produktif</option>
                                                        <option value="Sejarah" <?= ($row['kategori'] == 'Sejarah') ? 'selected' : '' ?>>Sejarah</option>
                                                        <option value="Komik" <?= ($row['kategori'] == 'Komik') ? 'selected' : '' ?>>Komik</option>
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Penerbit</label>
                                                    <input type="text" name="penerbit" class="form-control"
                                                        value="<?= htmlspecialchars($row['penerbit']); ?>" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Tahun Terbit</label>
                                                    <input type="number" name="tahun_terbit" class="form-control"
                                                        value="<?= htmlspecialchars($row['tahun_terbit']); ?>" required>
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="submit" name="update" class="btn btn-warning">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Hapus -->
                            <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true" id="hapus<?= $row['kode_buku'] ?>">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">

                                        <div class="modal-header delete-header">
                                            <h5>Hapus Buku</h5>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body text-center">
                                            <p>Yakin ingin menghapus buku <b><?= htmlspecialchars($row['kategori']); ?></b>?</p>
                                            <b><?= htmlspecialchars($row['nama_buku']); ?></b>
                                        </div>

                                        <div class="modal-footer">
                                            <a href="master.php?hapus=<?= urlencode($row['kode_buku']); ?>" class="btn btn-danger">Hapus</a>
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">
                                                Batal
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="text-center">Data buku tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5>Tambah Buku</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="kode_buku" class="form-label">Kode Buku</label>
                        <input type="text" id="kode_buku" name="kode_buku" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama_buku" class="form-label">Nama Buku</label>
                        <input type="text" id="nama_buku" name="nama_buku" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select name="kategori" class="form-control form-select" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Novel">Novel</option>
                            <option value="Pendidikan">Pendidikan</option>
                            <option value="Produktif">Produktif</option>
                            <option value="Sejarah">Sejarah</option>
                            <option value="Komik">Komik</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="penerbit" class="form-label">Penerbit</label>
                        <input type="text" id="penerbit" name="penerbit" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" name="tambah" class="btn btn-success">Simpan</button>
                    <button type="reset" name="reset" class="btn btn-danger">Reset</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'template/footer.php' ?>