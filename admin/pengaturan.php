<?php 
include 'header.php'; 

// Simpan Pengaturan
if(isset($_POST['simpan_pengaturan'])){
    $judul = $_POST['judul_web'];
    $bg = $_POST['warna_bg'];
    $btn = $_POST['warna_tombol'];
    $wa = $_POST['teks_whatsapp'];

    // Kita pakai ID=1 karena cuma ada 1 baris pengaturan
    $sql = "UPDATE pengaturan SET judul_web='$judul', warna_bg='$bg', warna_tombol='$btn', teks_whatsapp='$wa' WHERE id=1";
    if(mysqli_query($koneksi, $sql)){
        echo "<div class='alert alert-success'>Tampilan website berhasil diupdate!</div>";
    }
}

// Ambil data saat ini
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE id=1"));
?>

<h3 class="mb-3">⚙️ Pengaturan Tampilan Website</h3>

<form method="POST">
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header">Warna & Teks</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label>Judul Website</label>
                        <input type="text" name="judul_web" class="form-control" value="<?= $data['judul_web'] ?>">
                    </div>
                    <div class="mb-3">
                        <label>Warna Background</label>
                        <input type="color" name="warna_bg" class="form-control form-control-color" value="<?= $data['warna_bg'] ?>">
                    </div>
                    <div class="mb-3">
                        <label>Warna Tombol / Angpao</label>
                        <input type="color" name="warna_tombol" class="form-control form-control-color" value="<?= $data['warna_tombol'] ?>">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header">Pengaturan WhatsApp</div>
                <div class="card-body">
                    <label>Format Pesan WA Otomatis</label>
                    <textarea name="teks_whatsapp" rows="5" class="form-control"><?= $data['teks_whatsapp'] ?></textarea>
                    <small class="text-muted">
                        Gunakan kode <b>{hadiah}</b> untuk nama hadiah, dan <b>{kode}</b> untuk kode voucher.
                    </small>
                </div>
            </div>
        </div>
    </div>

    <button type="submit" name="simpan_pengaturan" class="btn btn-primary btn-lg w-100">SIMPAN PERUBAHAN</button>
</form>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>