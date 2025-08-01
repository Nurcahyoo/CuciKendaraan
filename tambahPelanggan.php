<?php
include "service/database.php";
// Fetch daftar layanan untuk dropdown
$layanan = $db->query("SELECT * FROM layanan");
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $jenisMobil = $_POST['jenisMobil'];
    $noHp = $_POST['noHP'];
    $sql = "INSERT INTO pelanggan (nama_Pelanggan, jenis_Mobil, no_HP) 
            VALUES ('$nama', '$jenisMobil', '$noHp')";
    if ($db->query($sql) === TRUE) {
        echo "<div class='alert alert-success' role='alert'>Pelanggan berhasil ditambahkan!</div>";
    } else {
        echo "<div class='alert alert-danger' role='alert'>Error: " . $db->error . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">
    <?php include "layout/header.html"?>
    
    <div class="container py-5">
        <!-- Page Header -->
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold text-primary mb-2">Tambah Pelanggan Baru</h1>
            <p class="lead text-muted">Silakan isi data pelanggan dengan lengkap</p>
        </div>

        <!-- Form Card with Shadow -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg rounded-3">
                    <div class="card-body p-5">
                        <!-- Icon at the top of the form -->
                        <div class="text-center mb-4">
                            <span class="bg-primary bg-opacity-10 p-3 rounded-circle">
                                <i class="fas fa-user-plus fa-2x text-primary"></i>
                            </span>
                        </div>

                        <form action="" method="POST">
                            <div class="mb-4">
                                <label for="nama" class="form-label fw-bold">
                                    <i class="fas fa-user text-primary me-2"></i>Nama Pelanggan
                                </label>
                                <input type="text" class="form-control form-control-lg border-0 bg-light" 
                                       name="nama" required placeholder="Masukkan nama pelanggan">
                            </div>

                            <div class="mb-4">
                                <label for="jenisMobil" class="form-label fw-bold">
                                    <i class="fas fa-car text-primary me-2"></i>Jenis Mobil
                                </label>
                                <input type="text" class="form-control form-control-lg border-0 bg-light" 
                                       name="jenisMobil" required placeholder="Masukkan jenis mobil">
                            </div>

                            <div class="mb-4">
                                <label for="noHP" class="form-label fw-bold">
                                    <i class="fas fa-phone text-primary me-2"></i>No. Handphone
                                </label>
                                <input type="text" class="form-control form-control-lg border-0 bg-light" 
                                       name="noHP" required placeholder="Masukkan nomor handphone">
                            </div>

                            <div class="d-grid gap-2 mt-5">
                                <button type="submit" name="tambah" class="btn btn-primary btn-lg py-3">
                                    <i class="fas fa-plus-circle me-2"></i>Tambah Pelanggan
                                </button>
                                <button type="reset" class="btn btn-light btn-lg py-3">
                                    <i class="fas fa-undo me-2"></i>Reset Form
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Informasi tambahan -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body p-4">
                        <h5 class="card-title">
                            <i class="fas fa-info-circle text-primary me-2"></i>
                            Informasi Penting
                        </h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Pastikan semua data diisi dengan benar
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Nomor handphone akan digunakan untuk konfirmasi layanan
                            </li>
                            <li>
                                <i class="fas fa-check text-success me-2"></i>
                                Data dapat diubah kemudian jika diperlukan
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>