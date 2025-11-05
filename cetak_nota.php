<?php
require_once 'config/database.php';
$conn = getConnection();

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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Nota - <?php echo $nota['no_nota']; ?></title>
    <style>
        @media print {
            .no-print {
                display: none;
            }
            @page {
                margin: 1cm;
            }
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12pt;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #ff8c00;
            padding-bottom: 20px;
        }
        
        .logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #ff8c00, #28a745);
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 36px;
            font-weight: bold;
        }
        
        .header h1 {
            margin: 10px 0;
            color: #ff8c00;
            font-size: 24pt;
        }
        
        .header h2 {
            margin: 5px 0;
            color: #28a745;
            font-size: 18pt;
        }
        
        .info-section {
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-left: 4px solid #ff8c00;
        }
        
        .info-row {
            display: flex;
            margin: 8px 0;
        }
        
        .info-label {
            width: 180px;
            font-weight: bold;
            color: #333;
        }
        
        .info-value {
            flex: 1;
            color: #555;
        }
        
        .supplier-info {
            background: #e8f5e9;
            border-left-color: #28a745;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        table th {
            background: #28a745;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }
        
        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        
        table tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .total-section {
            margin-top: 20px;
            padding: 15px;
            background: #fff3cd;
            border: 2px solid #ff8c00;
            border-radius: 5px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            font-size: 14pt;
        }
        
        .total-label {
            font-weight: bold;
            color: #333;
        }
        
        .total-value {
            font-weight: bold;
            color: #28a745;
            font-size: 16pt;
        }
        
        .terbilang {
            font-style: italic;
            color: #666;
            margin-top: 5px;
        }
        
        .catatan {
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-left: 4px solid #28a745;
        }
        
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
        }
        
        .signature-box {
            width: 45%;
            text-align: center;
        }
        
        .signature-line {
            margin-top: 80px;
            border-top: 2px solid #333;
            padding-top: 10px;
            font-weight: bold;
        }
        
        .btn-print {
            background: #ff8c00;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14pt;
            margin: 20px 0;
        }
        
        .btn-print:hover {
            background: #e67e00;
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center;">
        <button class="btn-print" onclick="window.print()">🖨️ Cetak Nota</button>
        <button class="btn-print" style="background: #6c757d;" onclick="window.close()">✖ Tutup</button>
    </div>
    
    <div class="header">
        <div class="logo">📋</div>
        <h1>NOTA SUPPLY BARANG</h1>
        <h2>SPPG</h2>
        <p style="margin: 5px 0; color: #666;">Sistem Pengelolaan Pengadaan Barang</p>
    </div>
    
    <div class="info-section">
        <div class="info-row">
            <div class="info-label">No. Nota</div>
            <div class="info-value">: <strong><?php echo $nota['no_nota']; ?></strong></div>
        </div>
        <div class="info-row">
            <div class="info-label">Ditujukan Kepada</div>
            <div class="info-value">: <strong><?php echo $nota['sppg_tujuan']; ?></strong></div>
        </div>
        <div class="info-row">
            <div class="info-label">Alamat</div>
            <div class="info-value">: <?php echo $nota['alamat_tujuan']; ?></div>
        </div>
        <div class="info-row">
            <div class="info-label">No. Telepon</div>
            <div class="info-value">: <?php echo $nota['no_telp_tujuan']; ?></div>
        </div>
        <div class="info-row">
            <div class="info-label">Tanggal Pengiriman</div>
            <div class="info-value">: <strong><?php echo formatTanggalIndo($nota['tanggal_pengiriman']); ?></strong></div>
        </div>
    </div>
    
    <div class="info-section supplier-info">
        <div class="info-row">
            <div class="info-label">Diserahkan Oleh</div>
            <div class="info-value">: <strong><?php echo $nota['nama_supplier']; ?></strong></div>
        </div>
        <div class="info-row">
            <div class="info-label">No. Rekening</div>
            <div class="info-value">: <strong><?php echo $nota['no_rekening']; ?></strong></div>
        </div>
        <div class="info-row">
            <div class="info-label">Alamat Supplier</div>
            <div class="info-value">: <?php echo $nota['alamat_supplier']; ?></div>
        </div>
        <div class="info-row">
            <div class="info-label">No. Telepon Supplier</div>
            <div class="info-value">: <?php echo $nota['telp_supplier']; ?></div>
        </div>
    </div>
    
    <h3 style="color: #ff8c00; border-bottom: 2px solid #28a745; padding-bottom: 10px;">Detail Barang</h3>
    
    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="35%">Nama Barang</th>
                <th width="15%" class="text-center">Jumlah</th>
                <th width="10%" class="text-center">Satuan</th>
                <th width="17%" class="text-right">Harga Satuan</th>
                <th width="18%" class="text-right">Harga Total</th>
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
                <td class="text-right"><?php echo formatRupiah($detail['harga_satuan']); ?></td>
                <td class="text-right"><strong><?php echo formatRupiah($detail['harga_total']); ?></strong></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    
    <div class="total-section">
        <div class="total-row">
            <div class="total-label">TOTAL BIAYA:</div>
            <div class="total-value"><?php echo formatRupiah($nota['total_biaya']); ?></div>
        </div>
        <div class="terbilang">
            <strong>Terbilang:</strong> <?php echo terbilang($nota['total_biaya']); ?> Rupiah
        </div>
    </div>
    
    <?php if (!empty($nota['catatan'])): ?>
    <div class="catatan">
        <strong>Catatan:</strong><br>
        <?php echo nl2br($nota['catatan']); ?>
    </div>
    <?php endif; ?>
    
    <div class="signature-section">
        <div class="signature-box">
            <p><strong>Diterima Oleh,</strong></p>
            <div class="signature-line">
                ( _________________ )
            </div>
        </div>
        <div class="signature-box">
            <p><strong>Diserahkan Oleh,</strong></p>
            <div class="signature-line">
                ( <?php echo $nota['nama_supplier']; ?> )
            </div>
        </div>
    </div>
    
    <div style="margin-top: 30px; text-align: center; color: #999; font-size: 10pt; border-top: 1px solid #ddd; padding-top: 15px;">
        <p>Dokumen ini dicetak pada: <?php echo date('d/m/Y H:i:s'); ?></p>
        <p>Sistem Nota Supply SPPG - © 2024</p>
    </div>
</body>
</html>
