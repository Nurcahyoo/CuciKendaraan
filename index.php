<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CUCI MOBIL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navigation Menu -->
    <?php include "layout/header.html";?>

    <!-- Hero Section -->
    <div class="bg-primary text-white py-5" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('/api/placeholder/1920/600');">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4 fw-bold mb-4">SELAMAT DATANG DI CUCI MOBIL KAMI</h1>
                    <p class="lead">Memberikan pelayanan terbaik untuk kendaraan kesayangan Anda</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Feature Cards -->
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="fas fa-tools fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Peralatan Modern</h5>
                        <p class="card-text">Menggunakan peralatan cuci mobil terkini untuk hasil maksimal</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="fas fa-user-tie fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Staff Profesional</h5>
                        <p class="card-text">Tim kami terlatih untuk memberikan pelayanan terbaik</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="fas fa-clock fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Pelayanan Cepat</h5>
                        <p class="card-text">Proses cuci mobil yang efisien tanpa mengurangi kualitas</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Welcome Message -->
    <div class="bg-light py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <h2 class="mb-4">Sistem Manajemen Cuci Mobil</h2>
                    <p class="lead">Gunakan menu navigasi di atas untuk mengakses fitur-fitur sistem:</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-users text-primary me-2"></i> Tambah Pelanggan</li>
                        <li><i class="fas fa-cash-register text-primary me-2"></i> Tambah Transaksi</li>
                        <li><i class="fas fa-file-alt text-primary me-2"></i> Laporan Transaksi</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>