<?php

include '../koneksi.php'

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaduan Sekolah - APP</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- Style -->
     <link rel="stylesheet" href="../asset/style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class="bi bi-buildings"></i>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                <a class="nav-link" href="input_aspirasi.php">Input Aspirasi</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active" href="#">Daftar Aspirasi</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="judul text-center text-primary">
            <h2 class="fw-bold"><i class="bi bi-table px-2 fs-2"></i> Daftar Aspirasi</h2>
        </div>

    <div class="d-flex justify-content-end">
        <a href="input_aspirasi.php" class="btn btn-info text-white py-2 my-4">+ Buat Laporan Baru</a>
    </div>

    <table class="table border table-hover">
        <thead class="table-primary">
            <tr>
                <td>No</td>
                <td>Kategori</td>
                <td>Lokasi</td>
                <td>Keterangan</td>
                <td>Status</td>
                <td>Feedback</td>
            </tr>
        </thead>
        <tbody>
            <?php
                $no = 1;

                $query = "SELECT k.ket_kategori, i.lokasi, i.ket, a.status, a.feedback
                          FROM input_aspirasi i
                          JOIN kategori k ON i.id_kategori = k.id_kategori
                          LEFT JOIN aspirasi a ON i.id_aspirasi = a.id_aspirasi
                ";

                $result = mysqli_query($conn, $query);

                while ($data = mysqli_fetch_array($result)) {
            ?>
            <tr>
                <td><?php echo $no++ ?></td>
                <td><?php echo $data['ket_kategori'] ?></td>
                <td><?php echo $data['lokasi'] ?></td>
                <td><?php echo $data['ket'] ?></td>
                <td><?php echo $data['status'] ?></td>
                <td><?php echo $data['feedback'] ?></td>
            </tr>
            <?php
                }
            ?>
        </tbody>
    </table>

        <!-- Footer -->
        <footer class="text-center my-5">
            <span class="text-muted">2026 &copy; Habsyi</span>
        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>