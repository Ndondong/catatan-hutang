<?php
require_once 'config/database.php';
$conn = getConnection();

$page_title = "Data Barang";

// Proses tambah barang
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_barang'])) {
    $nama_barang = $_POST['nama_barang'];
    $satuan = $_POST['satuan'];
    $harga_default = $_POST['harga_default'];
    
    $stmt = $conn->prepare("INSERT INTO barang (nama_barang, satuan, harga_default) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $nama_barang, $satuan, $harga_default);
    
    if ($stmt->execute()) {
        $success_message = "Barang berhasil ditambahkan!";
    } else {
        $error_message = "Gagal menambahkan barang: " . $conn->error;
    }
}

// Proses update barang
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_barang'])) {
    $id = $_POST['id'];
    $nama_barang = $_POST['nama_barang'];
    $satuan = $_POST['satuan'];
    $harga_default = $_POST['harga_default'];
    
    $stmt = $conn->prepare("UPDATE barang SET nama_barang=?, satuan=?, harga_default=? WHERE id=?");
    $stmt->bind_param("ssdi", $nama_barang, $satuan, $harga_default, $id);
    
    if ($stmt->execute()) {
        $success_message = "Barang berhasil diupdate!";
    } else {
        $error_message = "Gagal mengupdate barang: " . $conn->error;
    }
}

// Proses delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM barang WHERE id = $id");
    header("Location: data_barang.php?success=delete");
    exit;
}

// Ambil data barang
$result = $conn->query("SELECT * FROM barang ORDER BY nama_barang");

// Jika ada edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $edit_data = $conn->query("SELECT * FROM barang WHERE id = $edit_id")->fetch_assoc();
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="top-navbar">
    <h2><i class="fas fa-box"></i> Data Barang</h2>
</div>

<?php if (isset($success_message) || isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php 
        if (isset($success_message)) echo $success_message;
        if (isset($_GET['success']) && $_GET['success'] == 'delete') echo "Barang berhasil dihapus!";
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
                <i class="fas fa-<?php echo $edit_data ? 'edit' : 'plus-circle'; ?>"></i> 
                <?php echo $edit_data ? 'Edit Barang' : 'Tambah Barang'; ?>
            </div>
            <div class="card-body">
                <form method="POST">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="nama_barang" class="form-control" 
                               value="<?php echo $edit_data ? $edit_data['nama_barang'] : ''; ?>" 
                               placeholder="Contoh: Bawang Merah" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Satuan <span class="text-danger">*</span></label>
                        <input type="text" name="satuan" class="form-control" 
                               value="<?php echo $edit_data ? $edit_data['satuan'] : ''; ?>" 
                               placeholder="Contoh: Kg, Ikat, Pcs" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Harga Default <span class="text-danger">*</span></label>
                        <input type="number" name="harga_default" class="form-control" step="0.01" min="0"
                               value="<?php echo $edit_data ? $edit_data['harga_default'] : ''; ?>" 
                               placeholder="0.00" required>
                        <small class="text-muted">Harga ini bisa diubah saat input nota</small>
                    </div>
                    
                    <?php if ($edit_data): ?>
                        <button type="submit" name="update_barang" class="btn btn-primary w-100">
                            <i class="fas fa-save"></i> Update Barang
                        </button>
                        <a href="data_barang.php" class="btn btn-secondary w-100 mt-2">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    <?php else: ?>
                        <button type="submit" name="tambah_barang" class="btn btn-primary w-100">
                            <i class="fas fa-save"></i> Simpan Barang
                        </button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-list"></i> Daftar Barang
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Satuan</th>
                                <th>Harga Default</th>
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
                                    <td><?php echo $row['nama_barang']; ?></td>
                                    <td><span class="badge bg-info"><?php echo $row['satuan']; ?></span></td>
                                    <td class="fw-bold text-success"><?php echo formatRupiah($row['harga_default']); ?></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="?delete=<?php echo $row['id']; ?>" 
                                               class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Yakin ingin menghapus barang ini?')" 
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
                                    <td colspan="5" class="text-center text-muted">Belum ada data barang</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
