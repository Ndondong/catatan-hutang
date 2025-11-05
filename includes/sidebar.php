<div class="sidebar">
    <div class="logo">
        <i class="fas fa-file-invoice fa-3x text-white mb-2"></i>
        <h4>NOTA SUPPLY<br>SPPG</h4>
    </div>
    
    <nav class="nav flex-column mt-4">
        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" href="index.php">
            <i class="fas fa-home"></i> Dashboard
        </a>
        
        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'input_nota.php') ? 'active' : ''; ?>" href="input_nota.php">
            <i class="fas fa-plus-circle"></i> Input Nota
        </a>
        
        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'laporan_gimbul.php') ? 'active' : ''; ?>" href="laporan_gimbul.php">
            <i class="fas fa-file-alt"></i> Laporan Gimbul
        </a>
        
        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'laporan_rudi.php') ? 'active' : ''; ?>" href="laporan_rudi.php">
            <i class="fas fa-file-alt"></i> Laporan Rudi
        </a>
        
        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'retur.php') ? 'active' : ''; ?>" href="retur.php">
            <i class="fas fa-undo"></i> Retur Barang
        </a>
        
        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'data_barang.php') ? 'active' : ''; ?>" href="data_barang.php">
            <i class="fas fa-box"></i> Data Barang
        </a>
        
        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'detail_harian.php') ? 'active' : ''; ?>" href="detail_harian.php">
            <i class="fas fa-chart-line"></i> Detail Harian
        </a>
    </nav>
</div>

<div class="main-content">
