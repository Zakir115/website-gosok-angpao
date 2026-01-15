<?php 
include 'header.php'; 

// Proses Update Hadiah
if(isset($_POST['update_hadiah'])){
    $id = $_POST['id'];
    $stok = $_POST['stok'];
    $prob = $_POST['probabilitas'];
    $nama = $_POST['nama_hadiah'];

    mysqli_query($koneksi, "UPDATE hadiah SET stok='$stok', probabilitas='$prob', nama_hadiah='$nama' WHERE id='$id'");
    echo "<div class='alert alert-success'>Data berhasil disimpan!</div>";
}
?>

<h3 class="mb-3">🎁 Manajemen Hadiah</h3>
<div class="alert alert-warning">
    <strong>Penting:</strong> Probabilitas adalah "bobot" undian. <br>
    Semakin besar angkanya, semakin sering hadiah itu keluar. <br>
    Contoh: Zonk (70), HP (1). Maka Zonk 70x lebih sering muncul dibanding HP.
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Nama Hadiah</th>
                    <th>Stok Tersedia</th>
                    <th>Probabilitas (Bobot)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($koneksi, "SELECT * FROM hadiah");
                while($row = mysqli_fetch_assoc($query)):
                ?>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <tr>
                        <td>
                            <input type="text" name="nama_hadiah" class="form-control" value="<?= $row['nama_hadiah'] ?>">
                            <small class="text-muted"><?= $row['keterangan'] ?></small>
                        </td>
                        <td width="150">
                            <input type="number" name="stok" class="form-control" value="<?= $row['stok'] ?>">
                        </td>
                        <td width="150">
                            <input type="number" name="probabilitas" class="form-control" value="<?= $row['probabilitas'] ?>">
                        </td>
                        <td width="100">
                            <button type="submit" name="update_hadiah" class="btn btn-primary btn-sm w-100">Simpan</button>
                        </td>
                    </tr>
                </form>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>