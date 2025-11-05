<?php
require_once 'config/database.php';
$conn = getConnection();

$page_title = "Detail Harian";

// Filter tanggal
$tanggal_filter = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');

// Nota per hari
$query_nota = "SELECT n.*, s.nama as nama_supplier 
               FROM nota n 
               JOIN suppliers s ON n.supplier_id = s.id 
               WHERE n.tanggal_pengiriman = '$tanggal_filter'
               ORDER BY n.created_at DESC";
$nota_result = $conn->query($query_nota);

// Statistik per supplier
$gimbul_count = $conn->query("SELECT COUNT(*) as total FROM nota WHERE tanggal_pengiriman = '$tanggal_filter' AND supplier_id = 1")->fetch_assoc()['total'];
$gimbul_total = $conn->query("SELECT SUM(total_biaya) as total FROM nota WHERE tanggal_pengiriman = '$tanggal_filter' AND supplier_id = 1")->fetch_assoc()['total'] ?? 0;

$rudi_count = $conn->query("SELECT COUNT(*) as total FROM nota WHERE tanggal_pengiriman = '$tanggal_filter' AND supplier_id = 2")->fetch_assoc()['total'];
$rudi_total = $conn->query("SELECT SUM(total_biaya) as total FROM nota WHERE tanggal_pengiriman = '$tanggal_filter' AND supplier_id = 2")->fetch_assoc()['total'] ?? 0;

$total_hari = $gimbul_total + $rudi_total;
$total_nota = $gimbul_count + $rudi_count;

// Retur per hari
$query_retur = "SELECT r.*, s.nama as nama_supplier 
                FROM retur r 
                JOIN suppliers s ON r.supplier_id = s.id 
                WHERE r.tanggal = '$tanggal_filter'
                ORDER BY r.created_at DESC";
$retur_result = $conn->query($query_retur);

$total_retur = $conn->query("SELECT SUM(total) as total FROM retur WHERE tanggal = '$tanggal_filter'")->fetch_assoc()['total'] ?? 0;

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="top-navbar">
    <h2><i class="fas fa-chart-line"></i> Detail Harian</h2>
</div>

<!-- Filter Tanggal -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Pilih Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?php echo $tanggal_filter; ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="detail_harian.php" class="btn btn-secondary">
                    <i class="fas fa-redo"></i> Reset
                </a>
            </div>
            <div class="col-md-6 text-end">
                <h5 class="mb-0 text-muted">
                    <?php echo formatTanggalIndo($tanggal_filter); ?>
                </h5>
            </div>
        </form>
    </div>
</div>

<!-- Ringkasan Statistik -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #ff8c00, #ffa500);">
            <div class="card-body text-center">
                <h6>Total Nota</h6>
                <h2><?php echo $total_nota; ?></h2>
                <small>nota</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #28a745, #5cb85c);">
            <div class="card-body text-center">
                <h6>Total Biaya</h6>
                <h4><?php echo formatRupiah($total_hari); ?></h4>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #dc3545, #e74c3c);">
            <div class="card-body text-center">
                <h6>Total Retur</h6>
                <h4><?php echo formatRupiah($total_retur); ?></h4>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #17a2b8, #5bc0de);">
            <div class="card-body text-center">
                <h6>Nett</h6>
                <h4><?php echo formatRupiah($total_hari - $total_retur); ?></h4>
            </div>
        </div>
    </div>
</div>

<!-- Detail Per Supplier -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user"></i> Gimbul Supplier
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h3 class="text-primary"><?php echo $gimbul_count; ?></h3>
                        <p class="text-muted mb-0">Nota</p>
                    </div>
                    <div class="col-6">
                        <h5 class="text-success"><?php echo formatRupiah($gimbul_total); ?></h5>
                        <p class="text-muted mb-0">Total Biaya</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(90deg, #28a745, #5cb85c);">
                <i class="fas fa-user"></i> Rudi Vegetables
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h3 class="text-success"><?php echo $rudi_count; ?></h3>
                        <p class="text-muted mb-0">Nota</p>
                    </div>
                    <div class="col-6">
                        <h5 class="text-success"><?php echo formatRupiah($rudi_total); ?></h5>
                        <p class="text-muted mb-0">Total Biaya</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Nota -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-file-invoice"></i> Daftar Nota Tanggal <?php echo date('d/m/Y', strtotime($tanggal_filter)); ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Nota</th>
                        <th>Supplier</th>
                        <th>SPPG Tujuan</th>
                        <th>Total Biaya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if ($nota_result->num_rows > 0):
                        while ($row = $nota_result->fetch_assoc()): 
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><span class="badge badge-orange"><?php echo $row['no_nota']; ?></span></td>
                            <td><?php echo $row['nama_supplier']; ?></td>
                            <td><?php echo $row['sppg_tujuan']; ?></td>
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
                            <td colspan="6" class="text-center text-muted">Tidak ada nota pada tanggal ini</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Daftar Retur -->
<div class="card">
    <div class="card-header" style="background: linear-gradient(90deg, #dc3545, #e74c3c);">
        <i class="fas fa-undo"></i> Daftar Retur Tanggal <?php echo date('d/m/Y', strtotime($tanggal_filter)); ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Supplier</th>
                        <th>Nama Barang</th>
                        <th>Berat</th>
                        <th>Harga</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if ($retur_result->num_rows > 0):
                        while ($row = $retur_result->fetch_assoc()): 
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $row['nama_supplier']; ?></td>
                            <td><?php echo $row['nama_barang']; ?></td>
                            <td><?php echo number_format($row['berat'], 2, ',', '.'); ?> Kg</td>
                            <td><?php echo formatRupiah($row['harga']); ?></td>
                            <td class="fw-bold text-danger"><?php echo formatRupiah($row['total']); ?></td>
                            <td>
                                <?php if ($row['status_bayar'] == 'Sudah Dibayar'): ?>
                                    <span class="badge bg-success">Sudah Dibayar</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Belum Dibayar</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">Tidak ada retur pada tanggal ini</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
