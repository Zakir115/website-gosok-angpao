<?php include 'header.php'; ?>

<div class="row">
    <div class="col-12 text-center mb-4">
        <h2>Selamat Datang, Admin!</h2>
        <p class="text-muted">Ini adalah panel kontrol untuk Website Gosok Angpao.</p>
    </div>
</div>

<!-- Statistik Ringkas -->
<div class="row text-center">
    <!-- Hitung Total Voucher -->
    <?php 
    $totalVoucher = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM voucher"));
    $voucherTerpakai = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM voucher WHERE status='sudah'"));
    $totalHadiah = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM hadiah"));
    ?>

    <div class="col-md-4 mb-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <h3><?= $totalVoucher ?></h3>
                <p>Total Kode Voucher</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <h3><?= $voucherTerpakai ?></h3>
                <p>Voucher Sudah Diklaim</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card bg-warning text-dark h-100">
            <div class="card-body">
                <h3><?= $totalHadiah ?></h3>
                <p>Jenis Hadiah</p>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-info mt-4">
    <strong>Tips:</strong> Gunakan menu di atas untuk mulai mengatur Hadiah atau membuat Voucher baru.
</div>

<!-- Penutup Body ada di footer (tapi kita tutup manual di sini biar simpel) -->
</div> <!-- Tutup Container -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>