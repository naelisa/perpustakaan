<?php
require 'connection.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM buku WHERE id_buku = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

$kategori = $pdo->query("SELECT * FROM kategori")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun_terbit'];
    $id_kategori = $_POST['id_kategori'];

    $sql = "UPDATE buku 
            SET judul=?, penulis=?, penerbit=?, tahun_terbit=?, id_kategori=?
            WHERE id_buku=?";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$judul, $penulis, $penerbit, $tahun, $id_kategori, $id])) {
        header("Location: buku.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Digify - Edit Buku</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

     <link rel="stylesheet" href="assets/css/digify.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="/perpustakaan/index.php">
            <span class="logo-d me-1">D</span>
            <span>igify</span>
        </a>
        <div>
            <a class="nav-link d-inline" href="buku.php">Beranda</a>
            <a class="nav-link d-inline" href="tambah.php">Tambah Buku</a>
            <a class="nav-link d-inline" href="tentang.php">Tentang</a>
        </div>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-5">

    <div class="card shadow-lg">
        <div class="card-header">
            <h4 class="mb-0">Edit Buku</h4>
        </div>

        <div class="card-body p-4">
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="judul"
                           class="form-control"
                           value="<?= htmlspecialchars($data['judul']); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis"
                           class="form-control"
                           value="<?= htmlspecialchars($data['penulis']); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="penerbit"
                           class="form-control"
                           value="<?= htmlspecialchars($data['penerbit']); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="text"
       name="tahun_terbit"
       class="form-control"
       value="<?= htmlspecialchars($data['tahun_terbit']); ?>"
       pattern="\d{4}"
       maxlength="4"
       required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-select">
                        <?php foreach($kategori as $k): ?>
                        <option value="<?= $k['id_kategori']; ?>"
                            <?= $k['id_kategori'] == $data['id_kategori'] ? 'selected' : ''; ?>>
                            <?= $k['nama_kategori']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-pink px-4">Update</button>
                <a href="buku.php" class="btn btn-secondary px-4">Batal</a>

            </form>
        </div>
    </div>

</div>

</body>
</html>