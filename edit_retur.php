<?php
require_once 'config/database.php';
$conn = getConnection();

$page_title = "Edit Retur";

if (!isset($_GET['id'])) {
    header("Location: retur.php");
    exit;
}

$retur_id = $_GET['id'];

// Ambil data retur
$query = $conn->query("SELECT * FROM retur WHERE id = $retur_id");
$retur = $query->fetch_assoc();

if (!$retur) {
    header("Location: retur.php");
    exit;
}

// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_retur'])) {
    $tanggal = $_POST['tanggal'];
    $supplier_id = $_POST['supplier_id'];
    $nama_barang = $_POST['nama_barang'];
    $berat = $_POST['berat'];
    $harga = $_POST['harga'];
    $total = $berat * $harga;
    $status_bayar = $_POST['status_bayar'];
    $keterangan = $_POST['keterangan'];
    
    $stmt = $conn->prepare("UPDATE retur SET tanggal=?, supplier_id=?, nama_barang=?, berat=?, harga=?, total=?, status_bayar=?, keterangan=? WHERE id=?");
    $stmt->bind_param("sisdddssi", $tanggal, $supplier_id, $nama_barang, $berat, $harga, $total, $status_bayar, $keterangan, $retur_id);
    
    if ($stmt->execute()) {
        header("Location: retur.php?success=update");
        exit;
    } else {
        $error_message = "Gagal mengupdate retur: " . $conn->error;
    }
}

// Ambil data suppliers
$suppliers = $conn->query("SELECT * FROM suppliers ORDER BY nama");

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="top-navbar">
    <h2><i class="fas fa-edit"></i> Edit Retur Barang</h2>
</div>

<?php if (isset($error_message)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $error_message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit"></i> Form Edit Retur
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" value="<?php echo $retur['tanggal']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Supplier <span class="text-danger">*</span></label>
                        <select name="supplier_id" class="form-select" required>
                            <option value="">-- Pilih Supplier --</option>
                            <?php while ($row = $suppliers->fetch_assoc()): ?>
                                <option value="<?php echo $row['id']; ?>" <?php echo ($row['id'] == $retur['supplier_id']) ? 'selected' : ''; ?>>
                                    <?php echo $row['nama']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="nama_barang" class="form-control" value="<?php echo $retur['nama_barang']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Berat (Kg) <span class="text-danger">*</span></label>
                        <input type="number" name="berat" id="berat" class="form-control" step="0.01" min="0" value="<?php echo $retur['berat']; ?>" onchange="hitungTotalRetur()" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Harga per Kg <span class="text-danger">*</span></label>
                        <input type="number" name="harga" id="harga" class="form-control" step="0.01" min="0" value="<?php echo $retur['harga']; ?>" onchange="hitungTotalRetur()" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Total</label>
                        <input type="text" id="totalRetur" class="form-control fw-bold" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status Pembayaran <span class="text-danger">*</span></label>
                        <select name="status_bayar" class="form-select" required>
                            <option value="Belum Dibayar" <?php echo ($retur['status_bayar'] == 'Belum Dibayar') ? 'selected' : ''; ?>>Belum Dibayar</option>
                            <option value="Sudah Dibayar" <?php echo ($retur['status_bayar'] == 'Sudah Dibayar') ? 'selected' : ''; ?>>Sudah Dibayar</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3"><?php echo $retur['keterangan']; ?></textarea>
                    </div>
                    
                    <div class="text-end">
                        <a href="retur.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" name="update_retur" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Retur
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function hitungTotalRetur() {
    const berat = parseFloat(document.getElementById('berat').value) || 0;
    const harga = parseFloat(document.getElementById('harga').value) || 0;
    const total = berat * harga;
    
    document.getElementById('totalRetur').value = 'Rp ' + total.toLocaleString('id-ID');
}

// Hitung total saat halaman load
document.addEventListener('DOMContentLoaded', function() {
    hitungTotalRetur();
});
</script>

<?php include 'includes/footer.php'; ?>
