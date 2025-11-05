<?php
require_once 'config/database.php';
$conn = getConnection();

$page_title = "Dashboard - Sistem Nota Supply SPPG";

// Statistik
$total_nota = $conn->query("SELECT COUNT(*) as total FROM nota")->fetch_assoc()['total'];
$total_nota_gimbul = $conn->query("SELECT COUNT(*) as total FROM nota WHERE supplier_id = 1")->fetch_assoc()['total'];
$total_nota_rudi = $conn->query("SELECT COUNT(*) as total FROM nota WHERE supplier_id = 2")->fetch_assoc()['total'];
$total_retur = $conn->query("SELECT COUNT(*) as total FROM retur")->fetch_assoc()['total'];

// Total biaya
$total_biaya_semua = $conn->query("SELECT SUM(total_biaya) as total FROM nota")->fetch_assoc()['total'] ?? 0;
$total_biaya_gimbul = $conn->query("SELECT SUM(total_biaya) as total FROM nota WHERE supplier_id = 1")->fetch_assoc()['total'] ?? 0;
$total_biaya_rudi = $conn->query("SELECT SUM(total_biaya) as total FROM nota WHERE supplier_id = 2")->fetch_assoc()['total'] ?? 0;
$total_retur_biaya = $conn->query("SELECT SUM(total) as total FROM retur")->fetch_assoc()['total'] ?? 0;

// Nota hari ini
$today = date('Y-m-d');
$nota_hari_ini = $conn->query("SELECT COUNT(*) as total FROM nota WHERE tanggal_pengiriman = '$today'")->fetch_assoc()['total'];
$biaya_hari_ini = $conn->query("SELECT SUM(total_biaya) as total FROM nota WHERE tanggal_pengiriman = '$today'")->fetch_assoc()['total'] ?? 0;

// Nota terbaru
$nota_terbaru = $conn->query("SELECT n.*, s.nama as nama_supplier 
                              FROM nota n 
                              JOIN suppliers s ON n.supplier_id = s.id 
                              ORDER BY n.created_at DESC 
                              LIMIT 5");

// Retur belum dibayar
$retur_belum_bayar = $conn->query("SELECT r.*, s.nama as nama_supplier 
                                   FROM retur r 
                                   JOIN suppliers s ON r.supplier_id = s.id 
                                   WHERE r.status_bayar = 'Belum Dibayar' 
                                   ORDER BY r.tanggal DESC 
                                   LIMIT 5");

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="top-navbar">
    <h2><i class="fas fa-home"></i> Dashboard</h2>
</div>

<!-- Statistik Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #ff8c00, #ffa500);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">Total Nota</h6>
                        <h2 class="mb-0"><?php echo $total_nota; ?></h2>
                    </div>
                    <div>
                        <i class="fas fa-file-invoice fa-3x" style="opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #28a745, #5cb85c);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">Nota Hari Ini</h6>
                        <h2 class="mb-0"><?php echo $nota_hari_ini; ?></h2>
                    </div>
                    <div>
                        <i class="fas fa-calendar-day fa-3x" style="opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #17a2b8, #5bc0de);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">Total Retur</h6>
                        <h2 class="mb-0"><?php echo $total_retur; ?></h2>
                    </div>
                    <div>
                        <i class="fas fa-undo fa-3x" style="opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #6c757d, #adb5bd);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">Total Biaya</h6>
                        <h5 class="mb-0"><?php echo formatRupiah($total_biaya_semua); ?></h5>
                    </div>
                    <div>
                        <i class="fas fa-money-bill-wave fa-3x" style="opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Per Supplier -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-bar"></i> Statistik Gimbul Supplier
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h3 class="text-primary"><?php echo $total_nota_gimbul; ?></h3>
                        <p class="text-muted mb-0">Total Nota</p>
                    </div>
                    <div class="col-6">
                        <h5 class="text-success"><?php echo formatRupiah($total_biaya_gimbul); ?></h5>
                        <p class="text-muted mb-0">Total Biaya</p>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="laporan_gimbul.php" class="btn btn-primary btn-sm w-100">
                        <i class="fas fa-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(90deg, #28a745, #5cb85c);">
                <i class="fas fa-chart-bar"></i> Statistik Rudi Vegetables
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h3 class="text-success"><?php echo $total_nota_rudi; ?></h3>
                        <p class="text-muted mb-0">Total Nota</p>
                    </div>
                    <div class="col-6">
                        <h5 class="text-success"><?php echo formatRupiah($total_biaya_rudi); ?></h5>
                        <p class="text-muted mb-0">Total Biaya</p>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="laporan_rudi.php" class="btn btn-success btn-sm w-100">
                        <i class="fas fa-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Nota Terbaru & Retur Belum Dibayar -->
<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-clock"></i> Nota Terbaru</span>
                <a href="input_nota.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Nota
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Nota</th>
                                <th>Supplier</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if ($nota_terbaru->num_rows > 0):
                                while ($row = $nota_terbaru->fetch_assoc()): 
                            ?>
                                <tr>
                                    <td><span class="badge badge-orange"><?php echo $row['no_nota']; ?></span></td>
                                    <td><?php echo $row['nama_supplier']; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_pengiriman'])); ?></td>
                                    <td class="fw-bold text-success"><?php echo formatRupiah($row['total_biaya']); ?></td>
                                    <td>
                                        <a href="detail_nota.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="cetak_nota.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn btn-success btn-sm">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Belum ada nota</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-exclamation-triangle"></i> Retur Belum Dibayar</span>
                <a href="retur.php" class="btn btn-warning btn-sm">
                    <i class="fas fa-undo"></i> Kelola Retur
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Supplier</th>
                                <th>Barang</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if ($retur_belum_bayar->num_rows > 0):
                                while ($row = $retur_belum_bayar->fetch_assoc()): 
                            ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                                    <td><?php echo $row['nama_supplier']; ?></td>
                                    <td><?php echo $row['nama_barang']; ?></td>
                                    <td class="fw-bold text-danger"><?php echo formatRupiah($row['total']); ?></td>
                                </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Tidak ada retur belum dibayar</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Info Hari Ini -->
        <div class="card mt-3">
            <div class="card-header" style="background: linear-gradient(90deg, #17a2b8, #5bc0de);">
                <i class="fas fa-calendar-check"></i> Ringkasan Hari Ini
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Tanggal:</span>
                    <strong><?php echo formatTanggalIndo(date('Y-m-d')); ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Jumlah Nota:</span>
                    <strong class="text-primary"><?php echo $nota_hari_ini; ?> nota</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Total Biaya:</span>
                    <strong class="text-success"><?php echo formatRupiah($biaya_hari_ini); ?></strong>
                </div>
                <hr>
                <a href="detail_harian.php" class="btn btn-info btn-sm w-100">
                    <i class="fas fa-chart-line"></i> Lihat Detail Harian
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
