<?php 
require 'connection.php';

function highlight($text, $search) {
    if ($search != '') {
        return preg_replace(
            "/(" . preg_quote($search, '/') . ")/i",
            "<strong style='color:#ff1493;'>$1</strong>",
            htmlspecialchars($text)
        );
    }
    return htmlspecialchars($text);
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$kategori = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori ASC")
                 ->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Perpustakaan</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" 
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #ffe6f0, #ffd6eb);
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background-color: #ff69b4 !important;
            padding: 15px 0;
        }

        .logo-d {
  font-family: 'Cinzel', serif;
  font-size: 44px;
  font-weight: 700;
  letter-spacing: 2px;
}

        .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 35px;
            letter-spacing: 1px;
        }

        /* NAV LINK EFFECT */
.nav-link {
    position: relative;
    color: white !important;
    font-weight: 500;
    margin-left: 20px;
    transition: all 0.3s ease;
}

/* Hover naik dikit */
.nav-link:hover {
    color: #ffe6f0 !important;
    transform: translateY(-2px);
}

/* Garis animasi bawah */
.nav-link::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    bottom: -4px;
    left: 0;
    background-color: white;
    transition: 0.3s ease;
}

.nav-link:hover::after {
    width: 100%;
}

/* ACTIVE PAGE */
.nav-link.active {
    font-weight: 700;
}

.nav-link.active::after {
    width: 100%;
}

        .page-title {
    color: #ff69b4;
    font-weight: 700;
    text-align: center;
    margin-bottom: 25px;
}
        .search-bar {
    background: white;
    border-radius: 50px;
    padding: 10px 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.search-input {
    border: none;
    outline: none;
}

.search-input:focus {
    box-shadow: none;
}

        .card {
            border: none;
            border-radius: 20px;
        }

        .table thead {
            background-color: #ffb6d9;
        }

        .btn-pink {
            background-color: #ff69b4;
            color: white;
            border-radius: 20px;
        }

        .btn-pink:hover {
            background-color: #ff1493;
            color: white;
        }

        .btn-edit {
            background-color: #ffc0cb;
            border: none;
        }

        .btn-edit:hover {
            background-color: #ffb6c1;
        }

        .btn-delete {
            background-color: #ff4d6d;
            border: none;
            color: white;
        }

        .btn-delete:hover {
            background-color: #e63950;
        }
    </style>
</head>

<body>

<!-- 🌸 NAVBAR -->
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

<!-- 🌸 CONTENT -->
<div class="container mt-5">
    <!-- ✅ JUDUL DI LUAR KOTAK -->
    <h3 class="page-title">DATA BUKU PERPUSTAKAAN</h3>
    <!-- 🔍 SEARCH + TAMBAH -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

    <form method="GET" class="flex-grow-1 me-2">
    <div class="search-bar d-flex align-items-center">

        <input type="text"
       id="liveSearch"
       name="search"
       class="form-control search-input"
               placeholder="Cari judul atau penulis buku..."
               value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">

        <button type="submit" 
                class="btn btn-pink rounded-pill ms-2 px-3">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>

    </div>
</form>

    <!-- tombol tambah -->
    <a href="tambah.php" class="btn btn-pink rounded-pill px-4">
        + Tambah Buku
    </a>

</div>

        <?php foreach($kategori as $kat): ?>

<div class="card shadow-sm mb-5">
    <div class="card-header text-center fw-bold">
        <?= strtoupper($kat['nama_kategori']); ?>
    </div>

    <div class="card-body">

<?php
$limit = isset($_GET['limit_'.$kat['id_kategori']]) 
    ? (int)$_GET['limit_'.$kat['id_kategori']] 
    : 5;

/* hitung total buku per kategori */
if($search != '') {

    $countStmt = $pdo->prepare("
        SELECT COUNT(*) FROM buku 
        WHERE id_kategori = ?
        AND (judul LIKE ? OR penulis LIKE ?)
    ");
    $countStmt->execute([
        $kat['id_kategori'],
        "%$search%",
        "%$search%"
    ]);

} else {

    $countStmt = $pdo->prepare("
        SELECT COUNT(*) FROM buku 
        WHERE id_kategori = ?
    ");
    $countStmt->execute([$kat['id_kategori']]);

}
$totalData = $countStmt->fetchColumn();

/* ambil data sesuai limit */
if($search != '') {

    $stmt = $pdo->prepare("
        SELECT * FROM buku 
        WHERE id_kategori = ?
        AND (judul LIKE ? OR penulis LIKE ?)
        ORDER BY id_buku DESC
        LIMIT $limit
    ");

    $stmt->execute([
        $kat['id_kategori'],
        "%$search%",
        "%$search%"
    ]);

} else {

    $stmt = $pdo->prepare("
        SELECT * FROM buku 
        WHERE id_kategori = ?
        ORDER BY id_buku ASC
        LIMIT $limit
    ");

    $stmt->execute([$kat['id_kategori']]);
}

$buku = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php
?>
<?php if(!empty($buku)): ?>

        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($buku as $index => $row): ?>
<tr>
    <td><?= $index + 1; ?></td> <!-- NO TAMPILAN -->
    <td><?= highlight($row['judul'], $search); ?></td>
    <td><?= highlight($row['penulis'], $search); ?></td>
    <td><?= htmlspecialchars($row['penerbit']); ?></td>
    <td><?= htmlspecialchars($row['tahun_terbit']); ?></td>
    <td class="text-end">
        <a href="edit.php?id=<?= $row['id_buku']; ?>" 
           class="btn btn-sm btn-edit me-1">
            Edit
        </a>

        <a href="hapus.php?id=<?= $row['id_buku']; ?>" 
           class="btn btn-sm btn-delete"
           onclick="return confirm('Yakin mau hapus buku ini?')">
            Hapus
        </a>
    </td>
</tr>
<?php endforeach; ?>
            </tbody>
        </table>

    <?php if($totalData > $limit): ?>
        <div class="text-center mt-3">
            <a class="btn btn-outline-primary rounded-pill"
               href="?limit_<?= $kat['id_kategori']; ?>=<?= $limit + 5; ?>">
                Tampilkan Lebih Banyak
            </a>
        </div>
    <?php endif; ?>

<?php else: ?>
    <p class="text-muted">Belum ada buku di kategori ini.</p>
<?php endif; ?>

        </div>
</div>

<?php endforeach; ?>
</div>
<script>
document.getElementById("liveSearch").addEventListener("keyup", function() {
    let keyword = this.value.toLowerCase();
    let cells = document.querySelectorAll(".searchable");

    cells.forEach(function(cell) {
        let originalText = cell.textContent;
        if (keyword === "") {
            cell.innerHTML = originalText;
        } else {
            let regex = new RegExp("(" + keyword + ")", "gi");
            cell.innerHTML = originalText.replace(regex, 
                "<span style='background:#ffb6d9; font-weight:bold;'>$1</span>"
            );
        }
    });
});
</script>
</body>
</html>