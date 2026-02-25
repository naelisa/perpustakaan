<?php
require 'connection.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Digify - Tambah Buku</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS SENDIRI -->
    <link rel="stylesheet" href="/perpustakaan/assets/css/digify.css">
</head>

<body>

<!-- 🌸 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand brand-digify" href="/perpustakaan/index.php">
            <span class="logo-d">D</span>igify
        </a>

        <div>
            <a class="nav-link d-inline" href="buku.php">Beranda</a>
            <a class="nav-link d-inline" href="tambah.php">Tambah Buku</a>
            <a class="nav-link d-inline" href="tentang.php">Tentang</a>
        </div>
    </div>
</nav>

<!-- 🌸 CONTENT -->
<div class="container mt-5 mb-5">

    <div class="card shadow-sm p-4">
        <h2 class="text-center mb-4 fw-bold" style="color:#ff1493;">
            Tentang Digify
        </h2>

        <p style="text-align: justify;">
            Digify merupakan sebuah sistem perpustakaan digital yang dirancang
            untuk membantu proses pengelolaan data buku secara lebih efektif,
            terstruktur, dan mudah diakses. Di era digital saat ini, kebutuhan
            akan sistem informasi yang cepat dan praktis menjadi sangat penting,
            terutama dalam pengelolaan koleksi buku yang terus bertambah.
        </p>

        <p style="text-align: justify;">
            Aplikasi ini menyediakan berbagai fitur utama seperti penambahan
            data buku, pengeditan informasi buku, penghapusan data, serta
            penelusuran koleksi buku berdasarkan kategori tertentu. Dengan
            antarmuka yang sederhana dan user-friendly, Digify diharapkan dapat
            digunakan dengan mudah oleh pengguna.
        </p>

        <p style="text-align: justify;">
            Selain berfungsi sebagai media pengelolaan data, Digify juga
            dikembangkan sebagai sarana pembelajaran dalam memahami implementasi
            teknologi web dan basis data menggunakan HTML, CSS, JavaScript,
            PHP, dan MySQL.
        </p>

        <p style="text-align: justify;">
            Ke depannya, Digify diharapkan dapat terus dikembangkan dengan
            penambahan fitur seperti sistem peminjaman buku, manajemen pengguna,
            serta peningkatan keamanan data sehingga mampu menjadi solusi
            perpustakaan digital yang lebih lengkap dan bermanfaat.
        </p>
    </div>

    <!-- 🌸 CONTACT SECTION -->
<hr class="my-5">

<h3 class="text-center fw-bold mb-4" style="color:#ff1493;">
    Contact
</h3>

<div class="d-flex justify-content-center">
    <div class="d-flex align-items-center gap-4">

        <!-- FOTO -->
        <div>
            <img src="/perpustakaan/assets/img/profile.jpeg"
     class="rounded-circle shadow"
     style="width:130px; height:130px; object-fit:cover;" />
        </div>

        <!-- INFO -->
        <div>

            <a href="https://instagram.com/senareey" target="_blank" class="btn btn-secondary btn-sm">
                Instagram
            </a>
        </div>

    </div>
</div>

</div>

</div>
</div>

</body>
</html>