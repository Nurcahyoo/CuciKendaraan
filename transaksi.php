<?php
include "service/database.php";

// Fetch daftar pelanggan dan layanan
$pelanggan = $db->query("SELECT * FROM pelanggan");
$layanan = $db->query("SELECT * FROM layanan");

// Variabel untuk menyimpan data struk
$struk = null;

if (isset($_POST['tambah'])) {
    $idPelanggan = $_POST['idPelanggan'];
    $idLayanan = $_POST['idLayanan'];

    // Query INSERT ke tabel transaksi
    $sql = "INSERT INTO transaksi (id_Pelanggan, id_Layanan) 
            VALUES ('$idPelanggan', '$idLayanan')";

    if ($db->query($sql) === TRUE) {
        // Ambil ID Transaksi terbaru
        $transaksiId = $db->insert_id;

        // Query untuk mendapatkan detail transaksi
        $strukQuery = "
            SELECT t.id_transaksi, t.tanggal_transaksi, 
                   p.nama_Pelanggan, p.jenis_Mobil, p.no_HP, 
                   l.nama_layanan, l.harga
            FROM transaksi t
            JOIN pelanggan p ON t.id_Pelanggan = p.id_Pelanggan
            JOIN layanan l ON t.id_Layanan = l.id_layanan
            WHERE t.id_transaksi = $transaksiId";

        $struk = $db->query($strukQuery)->fetch_assoc();
    } else {
        echo "Error: " . $db->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .bg-custom-gradient {
            background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
        }
        .form-select:focus, .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        .card {
            border: none;
            border-radius: 15px;
        }
        .card-header {
            border-radius: 15px 15px 0 0 !important;
        }
        .table th {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body class="bg-light">
    <?php include "layout/header.html"; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <h1 class="display-5 fw-bold text-primary">
                        <i class="fas fa-cash-register me-2"></i>Tambah Transaksi
                    </h1>
                    <p class="text-muted">Silakan isi form di bawah ini untuk menambah transaksi baru</p>
                </div>

                <?php if ($struk): ?>
                    <div class="card shadow-lg">
                        <div class="card-header bg-custom-gradient p-4">
                            <h2 class="text-white text-center mb-0">
                                <i class="fas fa-receipt me-2"></i>Struk Transaksi
                            </h2>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <tr>
                                        <th class="w-40"><i class="fas fa-hashtag me-2"></i>ID Transaksi</th>
                                        <td><?= $struk['id_transaksi'] ?></td>
                                    </tr>
                                    <tr>
                                        <th><i class="fas fa-calendar me-2"></i>Tanggal</th>
                                        <td><?= $struk['tanggal_transaksi'] ?></td>
                                    </tr>
                                    <tr>
                                        <th><i class="fas fa-user me-2"></i>Nama Pelanggan</th>
                                        <td><?= $struk['nama_Pelanggan'] ?></td>
                                    </tr>
                                    <tr>
                                        <th><i class="fas fa-car me-2"></i>Jenis Mobil</th>
                                        <td><?= $struk['jenis_Mobil'] ?></td>
                                    </tr>
                                    <tr>
                                        <th><i class="fas fa-phone me-2"></i>No. Handphone</th>
                                        <td><?= $struk['no_HP'] ?></td>
                                    </tr>
                                    <tr>
                                        <th><i class="fas fa-concierge-bell me-2"></i>Layanan</th>
                                        <td><?= $struk['nama_layanan'] ?></td>
                                    </tr>
                                    <tr>
                                        <th><i class="fas fa-money-bill-wave me-2"></i>Harga</th>
                                        <td class="fw-bold text-success">Rp <?= number_format($struk['harga'], 2) ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="text-center mt-4">
                                <a href="transaksi.php" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Transaksi Baru
                                </a>
                                <button onclick="window.print()" class="btn btn-success ms-2">
                                    <i class="fas fa-print me-2"></i>Cetak Struk
                                </button>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card shadow-lg">
                        <div class="card-body p-4">
                            <form action="transaksi.php" method="POST">
                                <div class="mb-4">
                                    <label for="idPelanggan" class="form-label fw-bold">
                                        <i class="fas fa-user me-2"></i>Pelanggan
                                    </label>
                                    <select name="idPelanggan" id="idPelanggan" class="form-select form-select-lg" required>
                                        <option value="">-- Pilih Pelanggan --</option>
                                        <?php while ($row = $pelanggan->fetch_assoc()): ?>
                                            <option value="<?= $row['id_Pelanggan'] ?>">
                                                <?= $row['nama_Pelanggan'] ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label for="idLayanan" class="form-label fw-bold">
                                        <i class="fas fa-concierge-bell me-2"></i>Layanan
                                    </label>
                                    <select name="idLayanan" id="idLayanan" class="form-select form-select-lg" required>
                                        <option value="">-- Pilih Layanan --</option>
                                        <?php while ($row = $layanan->fetch_assoc()): ?>
                                            <option value="<?= $row['id_layanan'] ?>">
                                                <?= $row['nama_layanan'] ?> - Rp <?= number_format($row['harga'], 2) ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="text-center">
                                    <button type="submit" name="tambah" class="btn btn-primary btn-lg px-5">
                                        <i class="fas fa-plus-circle me-2"></i>Tambah Transaksi
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>