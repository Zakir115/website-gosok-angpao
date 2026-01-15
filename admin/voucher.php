<?php 
include 'header.php'; 

// Tambah Voucher Manual
if(isset($_POST['tambah_manual'])){
    $kode = strtoupper(trim($_POST['kode_manual']));
    if($kode != ""){
        $cek = mysqli_query($koneksi, "SELECT * FROM voucher WHERE kode='$kode'");
        if(mysqli_num_rows($cek) == 0){
            mysqli_query($koneksi, "INSERT INTO voucher (kode) VALUES ('$kode')");
            $pesan = "<div class='alert alert-success'>Kode $kode berhasil dibuat!</div>";
        } else {
            $pesan = "<div class='alert alert-danger'>Kode sudah ada!</div>";
        }
    }
}

// Generate Otomatis (Misal 5 biji)
if(isset($_POST['generate_auto'])){
    $jumlah = 5; // Generate 5 kode sekaligus
    for($i=0; $i<$jumlah; $i++){
        // Buat kode random 6 karakter hex
        $rand = strtoupper(bin2hex(random_bytes(3)));
        $kode = "V-" . $rand;
        mysqli_query($koneksi, "INSERT INTO voucher (kode) VALUES ('$kode')");
    }
    $pesan = "<div class='alert alert-success'>Berhasil generate 5 kode acak!</div>";
}
?>

<h3 class="mb-3">🎫 Data Kode Voucher</h3>
<?= isset($pesan) ? $pesan : '' ?>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">Buat Kode Manual</div>
            <div class="card-body">
                <form method="POST" class="d-flex gap-2">
                    <input type="text" name="kode_manual" class="form-control" placeholder="Contoh: PROMO1212" required>
                    <button type="submit" name="tambah_manual" class="btn btn-success">Buat</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-dark text-white">Generate Kode Acak</div>
            <div class="card-body">
                <p>Klik tombol untuk membuat 5 kode voucher acak otomatis.</p>
                <form method="POST">
                    <button type="submit" name="generate_auto" class="btn btn-warning w-100">⚡ Generate 5 Kode</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Daftar Voucher Terbaru</div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Status</th>
                    <th>Hadiah Didapat</th>
                    <th>Waktu Klaim</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Tampilkan 20 data terbaru saja
                $q = mysqli_query($koneksi, "SELECT * FROM voucher ORDER BY id DESC LIMIT 20");
                while($d = mysqli_fetch_assoc($q)):
                ?>
                <tr>
                    <td class="fw-bold text-primary"><?= $d['kode'] ?></td>
                    <td>
                        <?php if($d['status'] == 'sudah'): ?>
                            <span class="badge bg-secondary">Terpakai</span>
                        <?php else: ?>
                            <span class="badge bg-success">Tersedia</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $d['hadiah_didapat'] ?: '-' ?></td>
                    <td><?= $d['tanggal_klaim'] ?: '-' ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>