<?php
require_once 'config/database.php';
$conn = getConnection();

$page_title = "Edit Nota";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$nota_id = $_GET['id'];

// Ambil data nota
$query_nota = $conn->query("SELECT n.*, s.nama as nama_supplier FROM nota n JOIN suppliers s ON n.supplier_id = s.id WHERE n.id = $nota_id");
$nota = $query_nota->fetch_assoc();

if (!$nota) {
    header("Location: index.php");
    exit;
}

// Ambil detail nota
$query_detail = $conn->query("SELECT * FROM nota_detail WHERE nota_id = $nota_id");

// Ambil data suppliers
$suppliers = $conn->query("SELECT * FROM suppliers ORDER BY nama");

// Ambil data barang
$barang = $conn->query("SELECT * FROM barang ORDER BY nama_barang");

// Proses update nota
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_nota'])) {
    $supplier_id = $_POST['supplier_id'];
    $tanggal_pengiriman = $_POST['tanggal_pengiriman'];
    $sppg_tujuan = $_POST['sppg_tujuan'];
    $alamat_tujuan = $_POST['alamat_tujuan'];
    $no_telp_tujuan = $_POST['no_telp_tujuan'];
    $catatan = $_POST['catatan'];
    
    // Hitung total
    $total_biaya = 0;
    foreach ($_POST['barang_id'] as $key => $barang_id) {
        if (!empty($barang_id) && !empty($_POST['jumlah'][$key])) {
            $total_biaya += $_POST['harga_total'][$key];
        }
    }
    
    // Update nota
    $stmt = $conn->prepare("UPDATE nota SET supplier_id=?, tanggal_pengiriman=?, sppg_tujuan=?, alamat_tujuan=?, no_telp_tujuan=?, total_biaya=?, catatan=? WHERE id=?");
    $stmt->bind_param("issssdsi", $supplier_id, $tanggal_pengiriman, $sppg_tujuan, $alamat_tujuan, $no_telp_tujuan, $total_biaya, $catatan, $nota_id);
    
    if ($stmt->execute()) {
        // Hapus detail lama
        $conn->query("DELETE FROM nota_detail WHERE nota_id = $nota_id");
        
        // Insert detail baru
        $stmt_detail = $conn->prepare("INSERT INTO nota_detail (nota_id, barang_id, nama_barang, jumlah, satuan, harga_satuan, harga_total) VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        foreach ($_POST['barang_id'] as $key => $barang_id) {
            if (!empty($barang_id) && !empty($_POST['jumlah'][$key])) {
                $nama_barang = $_POST['nama_barang'][$key];
                $jumlah = $_POST['jumlah'][$key];
                $satuan = $_POST['satuan'][$key];
                $harga_satuan = $_POST['harga_satuan'][$key];
                $harga_total = $_POST['harga_total'][$key];
                
                $stmt_detail->bind_param("iisdsdd", $nota_id, $barang_id, $nama_barang, $jumlah, $satuan, $harga_satuan, $harga_total);
                $stmt_detail->execute();
            }
        }
        
        // Redirect ke laporan sesuai supplier
        if ($nota['nama_supplier'] == 'Gimbul Supplier') {
            header("Location: laporan_gimbul.php?success=update");
        } else {
            header("Location: laporan_rudi.php?success=update");
        }
        exit;
    } else {
        $error_message = "Gagal mengupdate nota: " . $conn->error;
    }
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="top-navbar">
    <h2><i class="fas fa-edit"></i> Edit Nota - <?php echo $nota['no_nota']; ?></h2>
</div>

<?php if (isset($error_message)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $error_message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <i class="fas fa-file-invoice"></i> Form Edit Nota
    </div>
    <div class="card-body">
        <form method="POST" id="formNota">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Supplier <span class="text-danger">*</span></label>
                    <select name="supplier_id" class="form-select" required>
                        <option value="">-- Pilih Supplier --</option>
                        <?php while ($row = $suppliers->fetch_assoc()): ?>
                            <option value="<?php echo $row['id']; ?>" <?php echo ($row['id'] == $nota['supplier_id']) ? 'selected' : ''; ?>>
                                <?php echo $row['nama']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Pengiriman <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_pengiriman" class="form-control" value="<?php echo $nota['tanggal_pengiriman']; ?>" required>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">SPPG Tujuan <span class="text-danger">*</span></label>
                    <input type="text" name="sppg_tujuan" class="form-control" value="<?php echo $nota['sppg_tujuan']; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Alamat Tujuan</label>
                    <input type="text" name="alamat_tujuan" class="form-control" value="<?php echo $nota['alamat_tujuan']; ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">No. Telp Tujuan</label>
                    <input type="text" name="no_telp_tujuan" class="form-control" value="<?php echo $nota['no_telp_tujuan']; ?>">
                </div>
            </div>
            
            <hr>
            
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5><i class="fas fa-list"></i> Detail Barang</h5>
                <button type="button" class="btn btn-success btn-sm" onclick="tambahBaris()">
                    <i class="fas fa-plus"></i> Tambah Barang
                </button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-bordered" id="tabelBarang">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Nama Barang</th>
                            <th width="15%">Jumlah</th>
                            <th width="10%">Satuan</th>
                            <th width="15%">Harga Satuan</th>
                            <th width="20%">Harga Total</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="bodyBarang">
                        <?php 
                        $no = 1;
                        while ($detail = $query_detail->fetch_assoc()): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                                <select name="barang_id[]" class="form-select barang-select" onchange="pilihBarang(this)" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php 
                                    $barang->data_seek(0);
                                    while ($row = $barang->fetch_assoc()): 
                                    ?>
                                        <option value="<?php echo $row['id']; ?>" 
                                                data-nama="<?php echo $row['nama_barang']; ?>"
                                                data-satuan="<?php echo $row['satuan']; ?>"
                                                data-harga="<?php echo $row['harga_default']; ?>"
                                                <?php echo ($row['id'] == $detail['barang_id']) ? 'selected' : ''; ?>>
                                            <?php echo $row['nama_barang']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                                <input type="hidden" name="nama_barang[]" class="nama-barang" value="<?php echo $detail['nama_barang']; ?>">
                            </td>
                            <td>
                                <input type="number" name="jumlah[]" class="form-control jumlah" step="0.01" min="0" value="<?php echo $detail['jumlah']; ?>" onchange="hitungTotal(this)" required>
                            </td>
                            <td>
                                <input type="text" name="satuan[]" class="form-control satuan" value="<?php echo $detail['satuan']; ?>" readonly>
                            </td>
                            <td>
                                <input type="number" name="harga_satuan[]" class="form-control harga-satuan" step="0.01" min="0" value="<?php echo $detail['harga_satuan']; ?>" onchange="hitungTotal(this)" required>
                            </td>
                            <td>
                                <input type="number" name="harga_total[]" class="form-control harga-total" value="<?php echo $detail['harga_total']; ?>" readonly>
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="5" class="text-end">TOTAL:</th>
                            <th>
                                <input type="text" id="grandTotal" class="form-control fw-bold" readonly>
                            </th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Catatan</label>
                <textarea name="catatan" class="form-control" rows="3"><?php echo $nota['catatan']; ?></textarea>
            </div>
            
            <div class="text-end">
                <a href="javascript:history.back()" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" name="update_nota" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Nota
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let nomorBaris = <?php echo $no; ?>;

function pilihBarang(select) {
    const row = select.closest('tr');
    const option = select.options[select.selectedIndex];
    
    if (option.value) {
        row.querySelector('.nama-barang').value = option.dataset.nama;
        row.querySelector('.satuan').value = option.dataset.satuan;
        row.querySelector('.harga-satuan').value = option.dataset.harga;
        
        const jumlah = row.querySelector('.jumlah').value;
        if (jumlah) {
            hitungTotal(row.querySelector('.jumlah'));
        }
    }
}

function hitungTotal(input) {
    const row = input.closest('tr');
    const jumlah = parseFloat(row.querySelector('.jumlah').value) || 0;
    const hargaSatuan = parseFloat(row.querySelector('.harga-satuan').value) || 0;
    const total = jumlah * hargaSatuan;
    
    row.querySelector('.harga-total').value = total;
    
    hitungGrandTotal();
}

function hitungGrandTotal() {
    let grandTotal = 0;
    document.querySelectorAll('.harga-total').forEach(function(input) {
        grandTotal += parseFloat(input.value) || 0;
    });
    
    document.getElementById('grandTotal').value = 'Rp ' + grandTotal.toLocaleString('id-ID');
}

function tambahBaris() {
    nomorBaris++;
    const tbody = document.getElementById('bodyBarang');
    const newRow = tbody.rows[0].cloneNode(true);
    
    newRow.cells[0].textContent = nomorBaris;
    newRow.querySelectorAll('input, select').forEach(function(input) {
        if (input.type !== 'hidden') {
            input.value = '';
        }
        if (input.tagName === 'SELECT') {
            input.selectedIndex = 0;
        }
    });
    
    tbody.appendChild(newRow);
}

function hapusBaris(button) {
    const tbody = document.getElementById('bodyBarang');
    if (tbody.rows.length > 1) {
        button.closest('tr').remove();
        
        Array.from(tbody.rows).forEach(function(row, index) {
            row.cells[0].textContent = index + 1;
        });
        
        nomorBaris = tbody.rows.length;
        hitungGrandTotal();
    } else {
        alert('Minimal harus ada 1 barang!');
    }
}

// Hitung grand total saat halaman load
document.addEventListener('DOMContentLoaded', function() {
    hitungGrandTotal();
});
</script>

<?php include 'includes/footer.php'; ?>
