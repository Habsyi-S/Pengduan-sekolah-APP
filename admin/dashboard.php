<?php
include '../koneksi.php';
session_start();
if ($_SESSION['status_login'] != true) {
    header('Location: ../auth/login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - APP</title>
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
            <a href="#" class="fw-bold navbar-brand">Dashboard Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="btn btn-danger" href="../auth/logout.php"><i class="bi bi-box-arrow-left px-2"></i>Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Tabel Admin -->
    <div class="container">
        <div class="judul admin text-center text-primary my-4 py-3">
            <h2 class="fw-bold">Selamat Datang, <?php echo $_SESSION['admin'] ?></h2>
            <p class="text-muted">Halaman dashboard admin ini digunakan untuk mengelola dan memperbarui data pengaduan sarana sekolah secara efektif, sehingga setiap laporan yang masuk dapat ditindaklanjuti dengan cepat, tepat, dan terorganisir.</p>
        </div>

        <table class="table table-hover text-center">
            <thead class="table-info">
                <tr>
                    <td>No</td>
                    <td>Pelapor</td>
                    <td>Kategori</td>
                    <td>Lokasi & Keterangan</td>
                    <td>Status</td>
                    <td>Feedback</td>
                    <td>Aksi</td>
                </tr>
            </thead>
            <tbody>
            <?php
                $no = 1;

                $query = "SELECT a.id_aspirasi, s.nis, s.kelas, k.ket_kategori, i.lokasi, i.ket, a.status, a.feedback
                            FROM input_aspirasi i
                            JOIN kategori k ON i.id_kategori = k.id_kategori
                            JOIN siswa s ON i.nis = s.nis
                            LEFT JOIN aspirasi a ON i.id_aspirasi = a.id_aspirasi
                ";

                $result = mysqli_query($conn, $query);

                while ($data = mysqli_fetch_array($result)) {
            ?>
                <tr>
                    <td><?php echo $no++ ?></td>
                    <td>NIS :<?php echo $data['nis'] ?> <br> Kelas :<?php echo $data['kelas'] ?></td>
                    <td><?php echo $data['ket_kategori'] ?></td>
                    <td>Lokasi :<?php echo $data['lokasi'] ?> <br> Ket :<?php echo $data['ket'] ?></td>
                    <td><?php echo $data['status'] ?></td>
                    <td><?php echo $data['feedback'] ?></td>
                    <td>
                        <!-- Button trigger modal -->
                        <button type="button" class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#Modalupdate<?php echo $data['id_aspirasi']; ?>">
                            <i class="bi bi-pencil-square px-2"></i>Update
                        </button>
                    </td>
                </tr>

                <!-- Modal -->
                <div class="modal fade" id="Modalupdate<?php echo $data['id_aspirasi']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Respon Pengaduan <?php echo $data['id_aspirasi']; ?></h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="../proses.php" method="post">
                                <div class="modal-body">
                                    <input type="hidden" name="id_aspirasi" value="<?php echo $data['id_aspirasi']; ?>">

                                    <div class="mb-3">
                                        <label for="" class="from-label mb-3">Detail Laporan :</label>
                                        <div class="p-2 bg-light border rounded">
                                            <small><strong>Isi :</strong> <?php echo $data['ket']; ?></small><br>
                                            <small><strong>Lokasi :</strong> <?php echo $data['lokasi']; ?> | <strong>Kategori :</strong> <?php echo $data['ket_kategori'] ?></small>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">Status :</label>
                                        <select name="status" id="" class="form-select">
                                            <option value="Menunggu" <?php echo ($data['status'] == 'Menunggu') ? 'selected' : '' ?>>Menunggu</option>
                                            <option value="Proses" <?php echo ($data['status'] == 'Proses') ? 'selected' : '' ?>>Proses</option>
                                            <option value="Selesai" <?php echo ($data['status'] == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="form-label">Feedback :</label>
                                        <textarea name="feedback" id="" rows="4" class="form-control"><?php echo $data['feedback']; ?></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary" name="update">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php
                }
            ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>    
</body>
</html>