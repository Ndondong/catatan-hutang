<?php
require_once 'config/database.php';
$conn = getConnection();

$page_title = "Retur Barang";

// Proses tambah retur
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_retur'])) {
    $tanggal = $_POST['tanggal'];
    $supplier_id = $_POST['supplier_id'];
    $nama_barang = $_POST['nama_barang'];
    $berat = $_POST['berat'];
    $harga = $_POST['harga'];
    $total = $berat * $harga;
    $status_bayar = $_POST['status_bayar'];
    $keterangan = $_POST['keterangan'];
    
    $stmt = $conn->prepare("INSERT INTO retur (tanggal, supplier_id, nama_barang, berat, harga, total, status_bayar, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sisddds s", $tanggal, $supplier_id, $nama_barang, $berat, $harga, $total, $status_bayar, $keterangan);
    
    if ($stmt->execute()) {
        $success_message = "Retur berhasil ditambahkan!";
    } else {
        $error_message = "Gagal menambahkan retur: " . $conn->error;
    }
}

// Proses delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM retur WHERE id = $id");
    header("Location: retur.php?success=delete");
    exit;
}

// Proses update status bayar
if (isset($_GET['update_status'])) {
    $id = $_GET['update_status'];
    $status = $_GET['status'];
    $conn->query("UPDATE retur SET status_bayar = '$status' WHERE id = $id");
    header("Location: retur.php?success=update");
    exit;
}

// Ambil data retur
$query = "SELECT r.*, s.nama as nama_supplier 
          FROM retur r 
          JOIN suppliers s ON r.supplier_id = s.id 
          ORDER BY r.tanggal DESC, r.created_at DESC";
$result = $conn->query($query);

// Ambil data suppliers
$suppliers = $conn->query("SELECT * FROM suppliers ORDER BY nama");

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="top-navbar">
    <h2><i class="fas fa-undo"></i> Retur Barang</h2>
</div>

<?php if (isset($success_message) || isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php 
        if (isset($success_message)) echo $success_message;
        if (isset($_GET['success'])) {
            if ($_GET['success'] == 'delete') echo "Retur berhasil dihapus!";
            if ($_GET['success'] == 'update') echo "Status pembayaran berhasil diupdate!";
        }
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($error_message)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $error_message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus-circle"></i> Tambah Retur Barang
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Supplier <span class="text-danger">*</span></label>
                        <select name="supplier_id" class="form-select" required>
                            <option value="">-- Pilih Supplier --</option>
                            <?php 
                            $suppliers->data_seek(0);
                            while ($row = $suppliers->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $row['id']; ?>"><?php echo $row['nama']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="nama_barang" class="form-control" placeholder="Nama barang yang diretur" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Berat (Kg) <span class="text-danger">*</span></label>
                        <input type="number" name="berat" id="berat" class="form-control" step="0.01" min="0" placeholder="0.00" onchange="hitungTotalRetur()" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Harga per Kg <span class="text-danger">*</span></label>
                        <input type="number" name="harga" id="harga" class="form-control" step="0.01" min="0" placeholder="0.00" onchange="hitungTotalRetur()" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Total</label>
                        <input type="text" id="totalRetur" class="form-control fw-bold" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status Pembayaran <span class="text-danger">*</span></label>
                        <select name="status_bayar" class="form-select" required>
                            <option value="Belum Dibayar">Belum Dibayar</option>
                            <option value="Sudah Dibayar">Sudah Dibayar</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan tambahan (opsional)"></textarea>
                    </div>
                    
                    <button type="submit" name="tambah_retur" class="btn btn-primary w-100">
                        <i class="fas fa-save"></i> Simpan Retur
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-list"></i> Daftar Retur Barang
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Supplier</th>
                                <th>Nama Barang</th>
                                <th>Berat</th>
                                <th>Harga</th>
                                <th>Total</th>
                                <th>Status</th>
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
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                                    <td><?php echo $row['nama_supplier']; ?></td>
                                    <td><?php echo $row['nama_barang']; ?></td>
                                    <td><?php echo number_format($row['berat'], 2, ',', '.'); ?> Kg</td>
                                    <td><?php echo formatRupiah($row['harga']); ?></td>
                                    <td class="fw-bold text-success"><?php echo formatRupiah($row['total']); ?></td>
                                    <td>
                                        <?php if ($row['status_bayar'] == 'Sudah Dibayar'): ?>
                                            <span class="badge bg-success">Sudah Dibayar</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Belum Dibayar</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="edit_retur.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if ($row['status_bayar'] == 'Belum Dibayar'): ?>
                                                <a href="?update_status=<?php echo $row['id']; ?>&status=Sudah Dibayar" 
                                                   class="btn btn-success btn-sm" 
                                                   onclick="return confirm('Tandai sebagai sudah dibayar?')" 
                                                   title="Tandai Sudah Dibayar">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="?update_status=<?php echo $row['id']; ?>&status=Belum Dibayar" 
                                                   class="btn btn-secondary btn-sm" 
                                                   onclick="return confirm('Tandai sebagai belum dibayar?')" 
                                                   title="Tandai Belum Dibayar">
                                                    <i class="fas fa-times"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="?delete=<?php echo $row['id']; ?>" 
                                               class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Yakin ingin menghapus retur ini?')" 
                                               title="Hapus">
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
                                    <td colspan="9" class="text-center text-muted">Belum ada data retur</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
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
</script>

<?php include 'includes/footer.php'; ?>
