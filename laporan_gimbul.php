<?php
require_once 'config/database.php';
$conn = getConnection();

$page_title = "Laporan Nota Gimbul Supplier";

// Proses delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM nota WHERE id = $id");
    header("Location: laporan_gimbul.php?success=delete");
    exit;
}

// Ambil data nota Gimbul (supplier_id = 1)
$query = "SELECT n.*, s.nama as nama_supplier, s.no_rekening 
          FROM nota n 
          JOIN suppliers s ON n.supplier_id = s.id 
          WHERE s.nama = 'Gimbul Supplier'
          ORDER BY n.tanggal_pengiriman DESC, n.created_at DESC";
$result = $conn->query($query);

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="top-navbar">
    <h2><i class="fas fa-file-alt"></i> Laporan Nota Gimbul Supplier</h2>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php 
        if ($_GET['success'] == 'delete') echo "Nota berhasil dihapus!";
        if ($_GET['success'] == 'update') echo "Nota berhasil diupdate!";
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-list"></i> Daftar Nota Gimbul Supplier</span>
        <a href="input_nota.php" class="btn btn-light btn-sm">
            <i class="fas fa-plus"></i> Tambah Nota Baru
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Nota</th>
                        <th>Tanggal</th>
                        <th>SPPG Tujuan</th>
                        <th>Total Biaya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if ($result->num_rows > 0):
                        while ($row = $result->fetch_assoc()): 
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><span class="badge badge-orange"><?php echo $row['no_nota']; ?></span></td>
                            <td><?php echo formatTanggalIndo($row['tanggal_pengiriman']); ?></td>
                            <td><?php echo $row['sppg_tujuan']; ?></td>
                            <td class="fw-bold text-success"><?php echo formatRupiah($row['total_biaya']); ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="detail_nota.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="edit_nota.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="cetak_nota.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn btn-success btn-sm" title="Cetak">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Yakin ingin menghapus nota ini?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data nota</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
