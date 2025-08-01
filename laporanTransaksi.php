<?php
include "service/database.php";

// Ambil parameter filter
$pilihPelanggan = isset($_GET['id_pelanggan']) ? (int)$_GET['id_pelanggan'] : 0;
$search = isset($_GET['search']) ? $db->real_escape_string($_GET['search']) : '';
$dateFrom = isset($_GET['date_from']) ? $db->real_escape_string($_GET['date_from']) : '';
$dateTo = isset($_GET['date_to']) ? $db->real_escape_string($_GET['date_to']) : '';
$pilihLayanan = isset($_GET['layanan']) ? (int)$_GET['layanan'] : 0;
$hargaMin = isset($_GET['price_min']) ? (float)$_GET['price_min'] : 0;
$hargaMax = isset($_GET['price_max']) ? (float)$_GET['price_max'] : 0;
$jenisMobil = isset($_GET['jenis_mobil']) ? $db->real_escape_string($_GET['jenis_mobil']) : '';

// Ambil data untuk dropdown
$customers = $db->query("SELECT id_Pelanggan, nama_Pelanggan FROM pelanggan ORDER BY nama_Pelanggan");
$services = $db->query("SELECT id_Layanan, nama_layanan FROM layanan ORDER BY nama_layanan");
$carTypes = $db->query("SELECT DISTINCT jenis_mobil FROM pelanggan ORDER BY jenis_mobil");

// Bangun query dasar
$baseQuery = "
    SELECT 
        transaksi.id_Transaksi,
        pelanggan.nama_Pelanggan,
        pelanggan.no_HP,
        pelanggan.jenis_mobil,
        layanan.nama_layanan,
        layanan.harga,
        transaksi.tanggal_Transaksi
    FROM transaksi
    JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id_Pelanggan
    JOIN layanan ON transaksi.id_layanan = layanan.id_Layanan
    WHERE 1=1
";

// Tambahkan kondisi filter
$conditions = [];
if ($pilihPelanggan > 0) {
    $conditions[] = "transaksi.id_pelanggan = $pilihPelanggan";
}
if ($search) {
    $conditions[] = "pelanggan.nama_Pelanggan LIKE '%$search%'";
}
if ($dateFrom) {
    $conditions[] = "transaksi.tanggal_Transaksi >= '$dateFrom'";
}
if ($dateTo) {
    $conditions[] = "transaksi.tanggal_Transaksi <= '$dateTo'";
}
if ($pilihLayanan > 0) {
    $conditions[] = "transaksi.id_layanan = $pilihLayanan";
}
if ($hargaMin > 0) {
    $conditions[] = "layanan.harga >= $hargaMin";
}
if ($hargaMax > 0) {
    $conditions[] = "layanan.harga <= $hargaMax";
}
if ($jenisMobil) {
    $conditions[] = "pelanggan.jenis_mobil = '$jenisMobil'";
}

if (!empty($conditions)) {
    $baseQuery .= " AND " . implode(" AND ", $conditions);
}

$baseQuery .= " ORDER BY transaksi.id_Transaksi ASC";
$transaksi = $db->query($baseQuery);

// Hitung total pendapatan
$totalRevenue = 0;
$transactionCount = 0;
if ($transaksi->num_rows > 0) {
    $result = $transaksi->fetch_all(MYSQLI_ASSOC);
    foreach ($result as $row) {
        $totalRevenue += $row['harga'];
        $transactionCount++;
    }
    // Reset pointer
    $transaksi->data_seek(0);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            transition: box-shadow 0.3s ease-in-out;
        }
        .card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        .stats-card {
            border-left: 4px solid #198754;
        }
        .table th {
            background-color: #f8f9fa;
        }
        .filter-section {
            background-color: #f8f9fa;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <?php include "layout/header.html"; ?>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col">
                <h1 class="display-5 text-center mb-4">Laporan Transaksi</h1>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card stats-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Transaksi</h5>
                        <h2 class="card-text"><?= $transactionCount ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stats-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Pendapatan</h5>
                        <h2 class="card-text">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stats-card">
                    <div class="card-body">
                        <h5 class="card-title">Rata-rata per Transaksi</h5>
                        <h2 class="card-text">Rp <?= $transactionCount > 0 ? number_format($totalRevenue / $transactionCount, 0, ',', '.') : 0 ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Pelanggan</label>
                    <select name="id_pelanggan" class="form-select">
                        <option value="0">Semua Pelanggan</option>
                        <?php while ($customer = $customers->fetch_assoc()): ?>
                        <option value="<?= $customer['id_Pelanggan'] ?>" <?= $customer['id_Pelanggan'] == $pilihPelanggan ? 'selected' : '' ?>>
                            <?= htmlspecialchars($customer['nama_Pelanggan']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Layanan</label>
                    <select name="layanan" class="form-select">
                        <option value="0">Semua Layanan</option>
                        <?php while ($service = $services->fetch_assoc()): ?>
                        <option value="<?= $service['id_Layanan'] ?>" <?= $service['id_Layanan'] == $pilihLayanan ? 'selected' : '' ?>>
                            <?= htmlspecialchars($service['nama_layanan']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jenis Mobil</label>
                    <select name="jenis_mobil" class="form-select">
                        <option value="">Semua Jenis Mobil</option>
                        <?php while ($type = $carTypes->fetch_assoc()): ?>
                        <option value="<?= $type['jenis_mobil'] ?>" <?= $type['jenis_mobil'] == $jenisMobil ? 'selected' : '' ?>>
                            <?= htmlspecialchars($type['jenis_mobil']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Cari Nama</label>
                    <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($search) ?>" placeholder="Nama pelanggan...">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="date_from" class="form-control datepicker" value="<?= $dateFrom ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" name="date_to" class="form-control datepicker" value="<?= $dateTo ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Harga Minimum</label>
                    <input type="number" name="price_min" class="form-control" value="<?= $hargaMin ?>" placeholder="Rp">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Harga Maximum</label>
                    <input type="number" name="price_max" class="form-control" value="<?= $hargaMax ?>" placeholder="Rp">
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-filter"></i> Terapkan Filter
                    </button>
                    <a href="?" class="btn btn-outline-secondary">Reset Filter</a>
                </div>
            </form>
        </div>

        <!-- Table Section -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>No. HP</th>
                                <th>Jenis Mobil</th>
                                <th>Layanan</th>
                                <th>Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($transaksi->num_rows > 0): ?>
                                <?php while ($row = $transaksi->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id_Transaksi'] ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tanggal_Transaksi'])) ?></td>
                                    <td><?= htmlspecialchars($row['nama_Pelanggan']) ?></td>
                                    <td><?= htmlspecialchars($row['no_HP']) ?></td>
                                    <td><?= htmlspecialchars($row['jenis_mobil']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_layanan']) ?></td>
                                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">Tidak ada transaksi ditemukan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr(".datepicker", {
                dateFormat: "Y-m-d"
            });
        });
    </script>
</body>
</html>