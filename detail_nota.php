<?php
require_once 'config/database.php';
$conn = getConnection();

$page_title = "Detail Nota";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$nota_id = $_GET['id'];

// Ambil data nota
$query_nota = $conn->query("SELECT n.*, s.nama as nama_supplier, s.no_rekening, s.alamat as alamat_supplier, s.no_telp as telp_supplier 
                            FROM nota n 
                            JOIN suppliers s ON n.supplier_id = s.id 
                            WHERE n.id = $nota_id");
$nota = $query_nota->fetch_assoc();

if (!$nota) {
    header("Location: index.php");
    exit;
}

// Ambil detail nota
$query_detail = $conn->query("SELECT * FROM nota_detail WHERE nota_id = $nota_id");

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="top-navbar">
    <h2><i class="fas fa-file-invoice"></i> Detail Nota - <?php echo $nota['no_nota']; ?></h2>
</div>

<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-info-circle"></i> Informasi Nota</span>
        <div>
            <a href="edit_nota.php?id=<?php echo $nota['id']; ?>" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="cetak_nota.php?id=<?php echo $nota['id']; ?>" target="_blank" class="btn btn-success btn-sm">
                <i class="fas fa-print"></i> Cetak
            </a>
            <a href="javascript:history.back()" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <td width="180"><strong>No. Nota</strong></td>
                        <td>: <span class="badge badge-orange"><?php echo $nota['no_nota']; ?></span></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Pengiriman</strong></td>
                        <td>: <?php echo formatTanggalIndo($nota['tanggal_pengiriman']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Supplier</strong></td>
                        <td>: <?php echo $nota['nama_supplier']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>No. Rekening</strong></td>
                        <td>: <?php echo $nota['no_rekening']; ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <td width="180"><strong>SPPG Tujuan</strong></td>
                        <td>: <?php echo $nota['sppg_tujuan']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Alamat Tujuan</strong></td>
                        <td>: <?php echo $nota['alamat_tujuan']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>No. Telp Tujuan</strong></td>
                        <td>: <?php echo $nota['no_telp_tujuan']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Dibuat Pada</strong></td>
                        <td>: <?php echo date('d/m/Y H:i', strtotime($nota['created_at'])); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-list"></i> Detail Barang
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="35%">Nama Barang</th>
                        <th width="15%">Jumlah</th>
                        <th width="10%">Satuan</th>
                        <th width="17%">Harga Satuan</th>
                        <th width="18%">Harga Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($detail = $query_detail->fetch_assoc()): 
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $no++; ?></td>
                        <td><?php echo $detail['nama_barang']; ?></td>
                        <td class="text-center"><?php echo number_format($detail['jumlah'], 2, ',', '.'); ?></td>
                        <td class="text-center"><?php echo $detail['satuan']; ?></td>
                        <td class="text-end"><?php echo formatRupiah($detail['harga_satuan']); ?></td>
                        <td class="text-end fw-bold text-success"><?php echo formatRupiah($detail['harga_total']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-end">TOTAL BIAYA:</th>
                        <th class="text-end text-success"><?php echo formatRupiah($nota['total_biaya']); ?></th>
                    </tr>
                    <tr>
                        <th colspan="6" class="text-end">
                            <em>Terbilang: <?php echo terbilang($nota['total_biaya']); ?> Rupiah</em>
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php if (!empty($nota['catatan'])): ?>
<div class="card">
    <div class="card-header">
        <i class="fas fa-sticky-note"></i> Catatan
    </div>
    <div class="card-body">
        <?php echo nl2br($nota['catatan']); ?>
    </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
