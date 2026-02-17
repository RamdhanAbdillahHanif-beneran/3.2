<?php
// Total data (misalnya ada 10 data)
$daftar_nama = ["Budi", "Siti", "Andi", "Dewi", "Eko", "Rina", "Bagas", "Lusi", "Joko", "Siska"];
$total_data = count($daftar_nama);

// Jumlah data per halaman
$limit = 3;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$total_pages = ceil($total_data / $limit);

// Ambil halaman sekarang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Hitung total halaman
$total_pages = ceil($total_data / $limit);

// Tentukan data awal
$start_index = ($page - 1) * $limit;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pagination Sederhana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="home.php">Home</a></li>
    <li class="breadcrumb-item active" aria-current="page">pagination</li>
  </ol>
</nav>
<div class="container mt-5">
    <h3>Contoh Pagination Sederhana</h3>

    <!-- Tampilkan Data -->
    <table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>Kota</th>
            <th>Pendidikan</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        // Perulangan untuk mengisi baris tabel
        for ($i = $start_index; $i < ($start_index + $limit); $i++) : 
            if (isset($daftar_nama[$i])) : ?>
                <tr>
                    <td><?= $i + 1; ?></td> <td><?= $daftar_nama[$i]; ?></td> </tr>
            <?php endif; 
        endfor; ?>
    </tbody>
</table>

    <!-- Pagination -->
    <nav>
        <ul class="pagination">

            <!-- Previous -->
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
            </li>

            <!-- Nomor Halaman -->
            <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>">
                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>

            <!-- Next -->
            <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
            </li>

        </ul>
    </nav>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

